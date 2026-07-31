<?php

namespace App\Services;

use App\Models\EnrollmentDraft;
use App\Models\EnrollmentAuditLog;
use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\ProgramActivityLog;
use Illuminate\Support\Facades\DB;

class EnrollmentStrategyService
{
    // =========================================================================
    // STRATEGY METADATA
    // =========================================================================

    /**
     * Get available strategies for a program, with display metadata.
     */
    public function getAvailableStrategies(Program $program): array
    {
        $mode = $program->assistance_mode;
        $isHousehold = $mode === Program::MODE_HOUSEHOLD;

        return [
            [
                'key'         => EnrollmentDraft::STRATEGY_MANUAL,
                'label'       => 'Manual Selection',
                'description' => $isHousehold
                    ? 'Select Heads of Family individually'
                    : 'Select individual citizens one by one',
                'icon'        => 'fa-hand-pointer',
                'color'       => '#3b82f6',
                'supports_exemptions' => false,
            ],
            [
                'key'         => EnrollmentDraft::STRATEGY_ENROLL_ALL,
                'label'       => 'Enroll All Registry',
                'description' => $isHousehold
                    ? 'Enroll all Heads of Family in the registry'
                    : 'Enroll every individual citizen and household member',
                'icon'        => 'fa-users',
                'color'       => '#10b981',
                'supports_exemptions' => false,
            ],
            [
                'key'         => EnrollmentDraft::STRATEGY_ENROLL_FILTERED,
                'label'       => 'Enroll All Matching Filters',
                'description' => $isHousehold
                    ? 'Enroll Heads of Family matching active filters'
                    : 'Enroll citizens matching active filters',
                'icon'        => 'fa-filter',
                'color'       => '#8b5cf6',
                'supports_exemptions' => false,
            ],
            [
                'key'         => EnrollmentDraft::STRATEGY_ALL_EXCEPT,
                'label'       => 'Enroll All Except Exemptions',
                'description' => $isHousehold
                    ? 'Enroll all Heads of Family, then exempt specific ones'
                    : 'Enroll all citizens, then exempt specific individuals',
                'icon'        => 'fa-user-minus',
                'color'       => '#f59e0b',
                'supports_exemptions' => true,
            ],
            [
                'key'         => EnrollmentDraft::STRATEGY_FILTERED_EXCEPT,
                'label'       => 'Enroll Filtered Except Exemptions',
                'description' => $isHousehold
                    ? 'Enroll filtered Heads of Family, then exempt specific ones'
                    : 'Enroll filtered citizens, then exempt specific individuals',
                'icon'        => 'fa-user-shield',
                'color'       => '#ef4444',
                'supports_exemptions' => true,
            ],
        ];
    }

    // =========================================================================
    // SCOPE RESOLUTION
    // =========================================================================

    /**
     * Resolve the enrollment scope — how many records the strategy targets.
     *
     * Returns:
     *   [ 'total_matching' => int, 'description' => string, 'barangay_count' => int ]
     */
    public function resolveScope(EnrollmentDraft $draft): array
    {
        $query = $this->buildSelectionQuery($draft);
        $total = $query->count();

        $barangayCount = (clone $query)
            ->distinct()
            ->count('barangay');

        $description = $this->describeScopeQuery($draft);

        return [
            'total_matching' => $total,
            'barangay_count' => $barangayCount,
            'description'    => $description,
        ];
    }

    /**
     * Build the Eloquent query for records targeted by the draft's strategy.
     *
     * Returns a query builder for Faced (household mode) or
     * a union approach for individual mode.
     */
    public function buildSelectionQuery(EnrollmentDraft $draft)
    {
        $filters = $draft->filters ?? [];
        $strategy = $draft->enrollment_strategy;
        $programId = $draft->program_id;
        $isHousehold = $draft->eligibility_type === Program::MODE_HOUSEHOLD;

        // Base query — always active FACED records
        $query = Faced::active()
            ->select(['family_id', 'last_name', 'first_name', 'middle_name', 'barangay']);

        // Apply filters (barangay, search)
        $query = $this->applyFilters($query, $filters);

        // For enroll_all and enroll_all_except, no additional filtering
        // For enroll_filtered and enroll_filtered_except, filters are already applied above

        // Exclude already enrolled in this program
        if ($isHousehold) {
            $query->whereDoesntHave('programBeneficiaries', function ($sub) use ($programId) {
                $sub->where('program_id', $programId);
            });
        }

        return $query;
    }

    /**
     * Apply filter criteria to a query.
     */
    private function applyFilters($query, array $filters)
    {
        if (!empty($filters['barangay'])) {
            $query->where('barangay', $filters['barangay']);
        }

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($sub) use ($term) {
                $sub->where('last_name', 'like', "%{$term}%")
                    ->orWhere('first_name', 'like', "%{$term}%")
                    ->orWhere('middle_name', 'like', "%{$term}%")
                    ->orWhereRaw("CONCAT(last_name, ', ', first_name) LIKE ?", ["%{$term}%"]);

                if (is_numeric($term)) {
                    $sub->orWhere('family_id', $term);
                }
            });
        }

        if (!empty($filters['sex'])) {
            $query->where('sex', $filters['sex']);
        }

        if (!empty($filters['is_4ps'])) {
            $query->where('is_4ps_beneficiary', true);
        }

        if (!empty($filters['is_ip'])) {
            $query->where('is_ip', true);
        }

        if (!empty($filters['age_min'])) {
            $query->where('age', '>=', (int) $filters['age_min']);
        }

        if (!empty($filters['age_max'])) {
            $query->where('age', '<=', (int) $filters['age_max']);
        }

        return $query;
    }

    /**
     * Generate a human-readable description of the scope.
     */
    private function describeScopeQuery(EnrollmentDraft $draft): string
    {
        $parts = [];
        $isHousehold = $draft->eligibility_type === Program::MODE_HOUSEHOLD;

        $parts[] = match ($draft->enrollment_strategy) {
            EnrollmentDraft::STRATEGY_MANUAL          => 'Manually selected',
            EnrollmentDraft::STRATEGY_ENROLL_ALL      => $isHousehold ? 'All Heads of Family' : 'All citizens',
            EnrollmentDraft::STRATEGY_ENROLL_FILTERED  => $isHousehold ? 'Filtered Heads of Family' : 'Filtered citizens',
            EnrollmentDraft::STRATEGY_ALL_EXCEPT       => $isHousehold ? 'All Heads of Family (with exemptions)' : 'All citizens (with exemptions)',
            EnrollmentDraft::STRATEGY_FILTERED_EXCEPT  => $isHousehold ? 'Filtered Heads (with exemptions)' : 'Filtered citizens (with exemptions)',
            default => 'Unknown strategy',
        };

        $filters = $draft->filters ?? [];
        if (!empty($filters['barangay'])) {
            $parts[] = "in {$filters['barangay']}";
        }
        if (!empty($filters['search'])) {
            $parts[] = "matching \"{$filters['search']}\"";
        }

        return implode(' ', $parts);
    }

    // =========================================================================
    // ENROLLMENT EXECUTION
    // =========================================================================

    /**
     * Execute the enrollment from a committed draft.
     *
     * @return array { success: bool, added: int, skipped: int, errors: string[] }
     */
    public function executeEnrollment(EnrollmentDraft $draft): array
    {
        $program = Program::findOrFail($draft->program_id);
        $isHousehold = $draft->eligibility_type === Program::MODE_HOUSEHOLD;
        $exemptions = $draft->exemption_data ?? [];
        $strategy = $draft->enrollment_strategy;

        // Manual strategy uses the existing BeneficiaryWorkspaceController flow
        if ($strategy === EnrollmentDraft::STRATEGY_MANUAL) {
            return ['success' => false, 'added' => 0, 'skipped' => 0, 'errors' => ['Manual strategy uses the existing workspace flow.']];
        }

        // Build exemption lookup
        $exemptedFamilies = [];
        $exemptedMembers  = [];
        foreach ($exemptions as $ex) {
            if (!empty($ex['member_id'])) {
                $exemptedMembers[$ex['member_id']] = true;
            } else {
                $exemptedFamilies[$ex['family_id']] = true;
            }
        }

        $added   = 0;
        $skipped = 0;
        $errors  = [];

        DB::beginTransaction();

        try {
            // Get matching records
            $query = $this->buildSelectionQuery($draft);
            $families = $query->get();

            foreach ($families as $family) {
                // Check exemption
                if (isset($exemptedFamilies[$family->family_id])) {
                    continue;
                }

                if ($isHousehold) {
                    // Household mode: enroll Head of Family only
                    $result = $this->enrollSingle($program->id, $family->family_id, null);
                    if ($result === 'added') $added++;
                    elseif ($result === 'skipped') $skipped++;
                    else $errors[] = $result;
                } else {
                    // Individual mode: enroll Head + all members
                    // Enroll head (if not exempted)
                    if (!isset($exemptedFamilies[$family->family_id])) {
                        $result = $this->enrollSingle($program->id, $family->family_id, null);
                        if ($result === 'added') $added++;
                        elseif ($result === 'skipped') $skipped++;
                    }

                    // Enroll members (if not exempted)
                    $members = FacedMember::where('family_id', $family->family_id)->get();
                    foreach ($members as $member) {
                        if (isset($exemptedMembers[$member->member_id])) {
                            continue;
                        }
                        $result = $this->enrollSingle($program->id, $family->family_id, $member->member_id);
                        if ($result === 'added') $added++;
                        elseif ($result === 'skipped') $skipped++;
                        else $errors[] = $result;
                    }
                }
            }

            if ($added === 0 && count($errors) > 0) {
                DB::rollBack();

                EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_ENROLLMENT_ROLLED_BACK, [
                    'enrollment_session_id' => $draft->id,
                    'metadata' => ['errors' => $errors],
                ]);

                return ['success' => false, 'added' => 0, 'skipped' => $skipped, 'errors' => $errors];
            }

            DB::commit();

            // Mark draft as confirmed
            $draft->update(['status' => EnrollmentDraft::STATUS_CONFIRMED]);

            // Log the activity (program-level)
            if ($added > 0) {
                ProgramActivityLog::record(
                    $program->id,
                    ProgramActivityLog::ACTION_BENEFICIARY_ADDED,
                    "{$added} beneficiar" . ($added === 1 ? 'y' : 'ies') .
                    " enrolled via strategy: {$draft->strategy_label}."
                );
            }

            // Enrollment audit log
            EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_ENROLLMENT_CONFIRMED, [
                'enrollment_session_id' => $draft->id,
                'metadata' => [
                    'strategy'      => $draft->enrollment_strategy,
                    'added'         => $added,
                    'skipped'       => $skipped,
                    'exempted'      => count($exemptions),
                    'total_matched' => $families->count(),
                ],
            ]);

            return ['success' => true, 'added' => $added, 'skipped' => $skipped, 'errors' => $errors];

        } catch (\Throwable $e) {
            DB::rollBack();

            EnrollmentAuditLog::record($draft->program_id, EnrollmentAuditLog::ACTION_ENROLLMENT_ROLLED_BACK, [
                'enrollment_session_id' => $draft->id,
                'metadata' => ['error' => $e->getMessage()],
            ]);

            return ['success' => false, 'added' => 0, 'skipped' => 0, 'errors' => [$e->getMessage()]];
        }
    }

    /**
     * Enroll a single beneficiary record.
     *
     * @return string 'added' | 'skipped' | error message
     */
    private function enrollSingle(int $programId, int $familyId, ?int $memberId): string
    {
        // Duplicate check
        $exists = ProgramBeneficiary::where('program_id', $programId)
            ->where('family_id', $familyId)
            ->where(function ($q) use ($memberId) {
                if ($memberId === null) {
                    $q->whereNull('member_id');
                } else {
                    $q->where('member_id', $memberId);
                }
            })
            ->exists();

        if ($exists) {
            return 'skipped';
        }

        ProgramBeneficiary::create([
            'program_id'   => $programId,
            'family_id'    => $familyId,
            'member_id'    => $memberId,
            'claim_status' => ProgramBeneficiary::STATUS_PENDING,
        ]);

        return 'added';
    }
}
