<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDraftRequest;
use App\Http\Requests\UpdateDraftRequest;
use App\Http\Requests\ExemptionRequest;
use App\Models\EnrollmentDraft;
use App\Models\Program;
use App\Services\EnrollmentDraftService;
use App\Services\EnrollmentStrategyService;
use App\Services\DuplicateDetectionService;
use Illuminate\Http\JsonResponse;

class EnrollmentStrategyController extends Controller
{
    private EnrollmentDraftService $draftService;
    private EnrollmentStrategyService $strategyService;
    private DuplicateDetectionService $duplicateService;

    public function __construct(
        EnrollmentDraftService $draftService,
        EnrollmentStrategyService $strategyService,
        DuplicateDetectionService $duplicateService,
    ) {
        $this->draftService     = $draftService;
        $this->strategyService  = $strategyService;
        $this->duplicateService = $duplicateService;
    }

    // =========================================================================
    // STRATEGIES — List available strategies for a program
    // =========================================================================

    /**
     * GET /{program}/workspace/strategies
     */
    public function strategies(Program $program): JsonResponse
    {
        $strategies = $this->strategyService->getAvailableStrategies($program);

        // Check if user has an active draft
        $activeDraft = $this->draftService->getActiveDraft($program->id, auth()->id());

        return response()->json([
            'strategies'   => $strategies,
            'active_draft' => $activeDraft ? [
                'id'                  => $activeDraft->id,
                'enrollment_strategy' => $activeDraft->enrollment_strategy,
                'strategy_label'      => $activeDraft->strategy_label,
                'status'              => $activeDraft->status,
                'filters'             => $activeDraft->filters,
                'exemption_count'     => $activeDraft->exemption_count,
                'summary_data'        => $activeDraft->summary_data,
                'created_at'          => $activeDraft->created_at->toDateTimeString(),
            ] : null,
            'program_mode' => $program->assistance_mode,
        ]);
    }

    // =========================================================================
    // DRAFT CRUD
    // =========================================================================

    /**
     * POST /{program}/workspace/draft
     *
     * Create a new draft or resume existing one.
     */
    public function createDraft(CreateDraftRequest $request, Program $program): JsonResponse
    {
        $draft = $this->draftService->createOrResumeDraft(
            $program,
            auth()->user(),
            $request->validated('strategy'),
        );

        // If resuming an existing draft with a different strategy, update it
        if ($draft->enrollment_strategy !== $request->validated('strategy')) {
            $draft = $this->draftService->updateStrategy($draft, $request->validated('strategy'));
        }

        return response()->json([
            'success' => true,
            'draft'   => $this->formatDraft($draft),
        ]);
    }

    /**
     * PUT /{program}/workspace/draft/{draft}
     *
     * Update strategy and/or filters.
     */
    public function updateDraft(UpdateDraftRequest $request, Program $program, EnrollmentDraft $draft): JsonResponse
    {
        // Ownership check
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if (!$draft->is_editable) {
            return response()->json(['success' => false, 'message' => 'This draft is no longer editable.'], 422);
        }

        if ($request->has('strategy')) {
            $draft = $this->draftService->updateStrategy($draft, $request->validated('strategy'));
        }

        if ($request->has('filters')) {
            $draft = $this->draftService->updateFilters($draft, $request->validated('filters'));
        }

        return response()->json([
            'success' => true,
            'draft'   => $this->formatDraft($draft),
        ]);
    }

    // =========================================================================
    // EXEMPTIONS
    // =========================================================================

    /**
     * POST /{program}/workspace/draft/{draft}/exempt
     */
    public function addExemption(ExemptionRequest $request, Program $program, EnrollmentDraft $draft): JsonResponse
    {
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if (!$draft->uses_exemptions) {
            return response()->json(['success' => false, 'message' => 'Current strategy does not support exemptions.'], 422);
        }

        $draft = $this->draftService->addExemption(
            $draft,
            $request->validated('family_id'),
            $request->validated('member_id'),
            $request->validated('reason'),
        );

        return response()->json([
            'success' => true,
            'draft'   => $this->formatDraft($draft),
        ]);
    }

    /**
     * DELETE /{program}/workspace/draft/{draft}/exempt
     */
    public function removeExemption(ExemptionRequest $request, Program $program, EnrollmentDraft $draft): JsonResponse
    {
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $draft = $this->draftService->removeExemption(
            $draft,
            $request->validated('family_id'),
            $request->validated('member_id'),
        );

        return response()->json([
            'success' => true,
            'draft'   => $this->formatDraft($draft),
        ]);
    }

    // =========================================================================
    // PREVIEW — Run duplicate detection
    // =========================================================================

    /**
     * GET /{program}/workspace/draft/{draft}/preview
     */
    public function previewDraft(Program $program, EnrollmentDraft $draft): JsonResponse
    {
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        // Recalculate summary
        $draft = $this->draftService->recalculateSummary($draft);

        // Run duplicate detection
        $validation = $this->duplicateService->validateDraft($draft);

        // Update draft status to reviewing
        $draft->update(['status' => EnrollmentDraft::STATUS_REVIEWING]);

        return response()->json([
            'success'    => true,
            'draft'      => $this->formatDraft($draft),
            'validation' => $validation,
            'program'    => [
                'name'             => $program->name,
                'assistance_mode'  => $program->assistance_mode,
            ],
        ]);
    }

    // =========================================================================
    // COMMIT — Final enrollment
    // =========================================================================

    /**
     * POST /{program}/workspace/draft/{draft}/commit
     */
    public function commitDraft(Program $program, EnrollmentDraft $draft): JsonResponse
    {
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if (!in_array($draft->status, [EnrollmentDraft::STATUS_DRAFT, EnrollmentDraft::STATUS_REVIEWING])) {
            return response()->json(['success' => false, 'message' => 'This draft cannot be committed.'], 422);
        }

        $result = $this->draftService->commitDraft($draft);

        return response()->json($result);
    }

    // =========================================================================
    // CANCEL
    // =========================================================================

    /**
     * DELETE /{program}/workspace/draft/{draft}
     */
    public function cancelDraft(Program $program, EnrollmentDraft $draft): JsonResponse
    {
        if ($draft->user_id !== auth()->id() || $draft->program_id !== $program->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $this->draftService->cancelDraft($draft);

        return response()->json(['success' => true, 'message' => 'Draft cancelled.']);
    }

    // =========================================================================
    // HELPER — Format draft for JSON response
    // =========================================================================

    private function formatDraft(EnrollmentDraft $draft): array
    {
        return [
            'id'                  => $draft->id,
            'enrollment_strategy' => $draft->enrollment_strategy,
            'strategy_label'      => $draft->strategy_label,
            'eligibility_type'    => $draft->eligibility_type,
            'status'              => $draft->status,
            'status_label'        => $draft->status_label,
            'filters'             => $draft->filters,
            'exemption_data'      => $draft->exemption_data,
            'exemption_count'     => $draft->exemption_count,
            'summary_data'        => $draft->summary_data,
            'selection_data'      => $draft->selection_data,
            'uses_exemptions'     => $draft->uses_exemptions,
            'is_editable'         => $draft->is_editable,
            'created_at'          => $draft->created_at->toDateTimeString(),
            'expires_at'          => $draft->expires_at?->toDateTimeString(),
        ];
    }
}
