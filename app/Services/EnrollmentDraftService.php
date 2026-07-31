<?php

namespace App\Services;

use App\Models\EnrollmentDraft;
use App\Models\EnrollmentAuditLog;
use App\Models\Program;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnrollmentDraftService
{
    private EnrollmentStrategyService $strategyService;

    public function __construct(EnrollmentStrategyService $strategyService)
    {
        $this->strategyService = $strategyService;
    }

    // =========================================================================
    // DRAFT LIFECYCLE
    // =========================================================================

    /**
     * Create a new enrollment draft or return an existing active one.
     *
     * Each user can only have one active draft per program.
     */
    public function createOrResumeDraft(Program $program, User $user, string $strategy = 'manual'): EnrollmentDraft
    {
        // Check for existing active draft
        $existing = EnrollmentDraft::where('program_id', $program->id)
            ->where('user_id', $user->id)
            ->active()
            ->first();

        if ($existing) {
            return $existing;
        }

        $draft = EnrollmentDraft::create([
            'program_id'          => $program->id,
            'user_id'             => $user->id,
            'enrollment_strategy' => $strategy,
            'eligibility_type'    => $program->assistance_mode,
            'status'              => EnrollmentDraft::STATUS_DRAFT,
            'filters'             => [],
            'selection_data'      => [],
            'exemption_data'      => [],
            'summary_data'        => [],
            'expires_at'          => now()->addHours(24),
        ]);

        EnrollmentAuditLog::record($program->id, EnrollmentAuditLog::ACTION_DRAFT_CREATED, [
            'enrollment_session_id' => $draft->id,
            'new_value' => ['strategy' => $strategy, 'mode' => $program->assistance_mode],
        ]);

        return $draft;
    }

    /**
     * Load draft with ownership validation.
     */
    public function loadDraft(int $draftId, User $user): ?EnrollmentDraft
    {
        return EnrollmentDraft::where('id', $draftId)
            ->where('user_id', $user->id)
            ->active()
            ->first();
    }

    /**
     * Get the active draft for a user/program combo, if any.
     */
    public function getActiveDraft(int $programId, int $userId): ?EnrollmentDraft
    {
        return EnrollmentDraft::where('program_id', $programId)
            ->where('user_id', $userId)
            ->active()
            ->first();
    }

    // =========================================================================
    // STRATEGY & FILTERS
    // =========================================================================

    /**
     * Update the enrollment strategy for a draft.
     */
    public function updateStrategy(EnrollmentDraft $draft, string $strategy): EnrollmentDraft
    {
        $oldStrategy = $draft->enrollment_strategy;

        $draft->update([
            'enrollment_strategy' => $strategy,
            'exemption_data'      => [], // Clear exemptions when strategy changes
        ]);

        if ($oldStrategy !== $strategy) {
            EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_STRATEGY_CHANGED, [
                'enrollment_session_id' => $draft->id,
                'old_value' => ['strategy' => $oldStrategy],
                'new_value' => ['strategy' => $strategy],
            ]);
        }

        return $this->recalculateSummary($draft);
    }

    /**
     * Update the active filters for a draft.
     */
    public function updateFilters(EnrollmentDraft $draft, array $filters): EnrollmentDraft
    {
        $draft->update(['filters' => $filters]);

        EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_FILTERS_APPLIED, [
            'enrollment_session_id' => $draft->id,
            'new_value' => $filters,
        ]);

        return $this->recalculateSummary($draft);
    }

    // =========================================================================
    // EXEMPTIONS
    // =========================================================================

    /**
     * Add an exemption to the draft.
     */
    public function addExemption(EnrollmentDraft $draft, int $familyId, ?int $memberId = null, ?string $reason = null): EnrollmentDraft
    {
        $exemptions = $draft->exemption_data ?? [];

        // Check if already exempted
        $key = $memberId ? "m_{$memberId}" : "f_{$familyId}";
        foreach ($exemptions as $ex) {
            $exKey = ($ex['member_id'] ?? null) ? "m_{$ex['member_id']}" : "f_{$ex['family_id']}";
            if ($exKey === $key) {
                return $draft; // Already exempted, no-op
            }
        }

        $exemptions[] = [
            'family_id' => $familyId,
            'member_id' => $memberId,
            'reason'    => $reason,
        ];

        $draft->update(['exemption_data' => $exemptions]);

        EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_EXEMPTION_ADDED, [
            'enrollment_session_id' => $draft->id,
            'household_id' => $familyId,
            'entity_type'  => $memberId ? 'member' : 'family',
            'entity_id'    => $memberId ?? $familyId,
            'reason'       => $reason,
        ]);

        return $this->recalculateSummary($draft);
    }

    /**
     * Remove an exemption from the draft.
     */
    public function removeExemption(EnrollmentDraft $draft, int $familyId, ?int $memberId = null): EnrollmentDraft
    {
        $exemptions = $draft->exemption_data ?? [];

        $key = $memberId ? "m_{$memberId}" : "f_{$familyId}";
        $exemptions = array_values(array_filter($exemptions, function ($ex) use ($key) {
            $exKey = ($ex['member_id'] ?? null) ? "m_{$ex['member_id']}" : "f_{$ex['family_id']}";
            return $exKey !== $key;
        }));

        $draft->update(['exemption_data' => $exemptions]);

        EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_EXEMPTION_REMOVED, [
            'enrollment_session_id' => $draft->id,
            'household_id' => $familyId,
            'entity_type'  => $memberId ? 'member' : 'family',
            'entity_id'    => $memberId ?? $familyId,
        ]);

        return $this->recalculateSummary($draft);
    }

    /**
     * Clear all exemptions from the draft.
     */
    public function clearExemptions(EnrollmentDraft $draft): EnrollmentDraft
    {
        $count = $draft->exemption_count;

        $draft->update(['exemption_data' => []]);

        EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_EXEMPTIONS_CLEARED, [
            'enrollment_session_id' => $draft->id,
            'metadata' => ['cleared_count' => $count],
        ]);

        return $this->recalculateSummary($draft);
    }

    // =========================================================================
    // SUMMARY CALCULATION
    // =========================================================================

    /**
     * Recalculate the summary data for a draft based on its strategy and filters.
     */
    public function recalculateSummary(EnrollmentDraft $draft): EnrollmentDraft
    {
        $scope = $this->strategyService->resolveScope($draft);

        $totalMatching = $scope['total_matching'];
        $exemptionCount = $draft->exemption_count;
        $totalSelected = max(0, $totalMatching - $exemptionCount);

        $draft->update([
            'summary_data' => [
                'total_matching' => $totalMatching,
                'total_selected' => $totalSelected,
                'total_exempted' => $exemptionCount,
                'scope_query'    => $scope['description'],
            ],
            'selection_data' => [
                'strategy_scope' => $scope['description'],
                'matching_count' => $totalMatching,
                'barangay_count' => $scope['barangay_count'] ?? 0,
            ],
        ]);

        return $draft->fresh();
    }

    // =========================================================================
    // COMMIT / CANCEL
    // =========================================================================

    /**
     * Commit the draft — execute enrollment in a single transaction.
     *
     * Returns [ 'success' => bool, 'added' => int, 'skipped' => int, 'errors' => array ]
     */
    public function commitDraft(EnrollmentDraft $draft): array
    {
        return $this->strategyService->executeEnrollment($draft);
    }

    /**
     * Cancel a draft.
     */
    public function cancelDraft(EnrollmentDraft $draft): EnrollmentDraft
    {
        $draft->update(['status' => EnrollmentDraft::STATUS_CANCELLED]);

        EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_DRAFT_CANCELLED, [
            'enrollment_session_id' => $draft->id,
            'metadata' => ['summary' => $draft->summary_data],
        ]);

        return $draft;
    }

    // =========================================================================
    // CLEANUP
    // =========================================================================

    /**
     * Expire stale drafts. Called by scheduled artisan command.
     */
    public function expireStale(): int
    {
        $expired = EnrollmentDraft::expired()->get();
        $count = 0;

        foreach ($expired as $draft) {
            $draft->update(['status' => EnrollmentDraft::STATUS_EXPIRED]);
            $count++;
        }

        return $count;
    }
}
