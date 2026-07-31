<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\ProgramBeneficiary;
use App\Models\ProgramActivityLog;
use App\Services\BeneficiarySearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BeneficiaryWorkspaceController extends Controller
{
    private BeneficiarySearchService $searchService;

    public function __construct(BeneficiarySearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    // =========================================================================
    // WORKSPACE PAGE
    // =========================================================================

    /**
     * Render the full-page Beneficiary Selection Workspace.
     */
    public function index(Program $program)
    {
        $program->loadCount('beneficiaries');

        // Get already-enrolled family IDs for this program
        $enrolledFamilyIds = $program->beneficiaries()
            ->pluck('family_id')
            ->unique()
            ->values()
            ->toArray();

        // For individual mode, also get enrolled member IDs
        $enrolledMemberIds = [];
        if ($program->is_individual_mode) {
            $enrolledMemberIds = $program->beneficiaries()
                ->whereNotNull('member_id')
                ->pluck('member_id')
                ->toArray();

            // Also track family_ids where head is enrolled (member_id IS NULL)
            $enrolledHeadFamilyIds = $program->beneficiaries()
                ->whereNull('member_id')
                ->pluck('family_id')
                ->toArray();
        }

        return view('programs.workspace', [
            'program'            => $program,
            'enrolledFamilyIds'  => $enrolledFamilyIds,
            'enrolledMemberIds'  => $enrolledMemberIds ?? [],
            'enrolledHeadFamilyIds' => $enrolledHeadFamilyIds ?? [],
        ]);
    }

    // =========================================================================
    // BARANGAY LIST (JSON)
    // =========================================================================

    /**
     * Return all distinct barangays with household counts.
     */
    public function barangays(Program $program)
    {
        $barangays = Faced::active()
            ->select('barangay')
            ->selectRaw('COUNT(*) as family_count')
            ->whereNotNull('barangay')
            ->where('barangay', '!=', '')
            ->groupBy('barangay')
            ->orderBy('barangay')
            ->get()
            ->map(fn($b) => [
                'name'         => $b->barangay,
                'family_count' => $b->family_count,
            ]);

        return response()->json(['data' => $barangays]);
    }

    // =========================================================================
    // SEARCH (JSON — paginated)
    // =========================================================================

    /**
     * Search the FACED registry with advanced filters.
     * Returns paginated results for the workspace data grid.
     */
    public function search(Request $request, Program $program)
    {
        $results = $this->searchService->workspaceSearch(
            query:            (string) $request->input('q', ''),
            mode:             $program->assistance_mode,
            programId:        $program->id,
            barangay:         $request->input('barangay'),
            perPage:          (int) $request->input('per_page', 25),
            page:             (int) $request->input('page', 1),
            sortBy:           $request->input('sort', 'last_name'),
            sortDir:          $request->input('dir', 'asc'),
        );

        return response()->json([
            'data'         => $results->items(),
            'total'        => $results->total(),
            'current_page' => $results->currentPage(),
            'last_page'    => $results->lastPage(),
            'per_page'     => $results->perPage(),
            'program_mode' => $program->assistance_mode,
        ]);
    }

    // =========================================================================
    // FAMILY MEMBERS (JSON — for household expansion)
    // =========================================================================

    /**
     * Return members of a specific family for household investigation.
     */
    public function familyMembers(Program $program, Faced $family)
    {
        $members = $family->members()
            ->select([
                'member_id', 'family_id',
                'last_name', 'first_name', 'middle_name', 'suffix',
                'relationship', 'birthdate', 'age', 'sex', 'civil_status',
                'education', 'occupation',
            ])
            ->orderByRaw("CASE WHEN relationship = 'Spouse' THEN 1 ELSE 2 END")
            ->orderBy('age', 'desc')
            ->get()
            ->map(function ($m) {
                return [
                    'member_id'    => $m->member_id,
                    'family_id'    => $m->family_id,
                    'full_name'    => trim("{$m->last_name}, {$m->first_name}" . ($m->middle_name ? " {$m->middle_name}" : '')),
                    'relationship' => $m->relationship ?? '—',
                    'age'          => $m->age,
                    'sex'          => $m->sex,
                    'civil_status' => $m->civil_status,
                ];
            });

        // Head of family data
        $head = [
            'family_id'  => $family->family_id,
            'full_name'  => $family->full_name,
            'role'       => 'Head of Family',
            'age'        => $family->age,
            'sex'        => $family->sex,
            'barangay'   => $family->barangay,
        ];

        return response()->json([
            'head'    => $head,
            'members' => $members,
        ]);
    }

    // =========================================================================
    // BULK ENROLL — Single Transaction
    // =========================================================================

    /**
     * Commit a batch of selected beneficiaries in a single transaction.
     *
     * Accepts:
     *   Household mode: { selections: [{ family_id: 1 }, { family_id: 2 }, ...] }
     *   Individual mode: { selections: [{ family_id: 1, member_id: null }, { family_id: 1, member_id: 5 }, ...] }
     */
    public function bulkEnroll(Request $request, Program $program)
    {
        $request->validate([
            'selections'              => 'required|array|min:1|max:5000',
            'selections.*.family_id'  => 'required|integer|exists:faced,family_id',
            'selections.*.member_id'  => 'nullable|integer|exists:faced_members,member_id',
        ]);

        $selections = collect($request->selections);
        $added   = 0;
        $skipped = 0;
        $errors  = [];

        DB::beginTransaction();

        try {
            foreach ($selections as $index => $sel) {
                $familyId = $sel['family_id'];
                $memberId = $sel['member_id'] ?? null;

                // Household mode: member_id must be null
                if ($program->is_household_mode && $memberId !== null) {
                    $errors[] = "Row {$index}: Household mode requires Head of Family only.";
                    continue;
                }

                // Individual mode: validate member belongs to family
                if ($memberId !== null) {
                    $memberExists = FacedMember::where('member_id', $memberId)
                        ->where('family_id', $familyId)
                        ->exists();

                    if (!$memberExists) {
                        $errors[] = "Row {$index}: Member #{$memberId} does not belong to Family #{$familyId}.";
                        continue;
                    }
                }

                // Duplicate check
                $exists = ProgramBeneficiary::where('program_id', $program->id)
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
                    $skipped++;
                    continue;
                }

                ProgramBeneficiary::create([
                    'program_id'   => $program->id,
                    'family_id'    => $familyId,
                    'member_id'    => $memberId,
                    'claim_status' => ProgramBeneficiary::STATUS_PENDING,
                ]);
                $added++;
            }

            if (count($errors) > 0 && $added === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'No beneficiaries were added due to validation errors.',
                    'errors'  => $errors,
                ], 422);
            }

            DB::commit();

            // Log the activity
            if ($added > 0) {
                ProgramActivityLog::record(
                    $program->id,
                    ProgramActivityLog::ACTION_BENEFICIARY_ADDED,
                    "{$added} beneficiar" . ($added === 1 ? 'y' : 'ies') . " enrolled via workspace."
                );
            }

            return response()->json([
                'success' => true,
                'added'   => $added,
                'skipped' => $skipped,
                'errors'  => $errors,
                'message' => "{$added} beneficiar" . ($added === 1 ? 'y' : 'ies') . " enrolled." .
                    ($skipped > 0 ? " {$skipped} duplicate(s) skipped." : ''),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while enrolling beneficiaries.',
                'errors'  => [$e->getMessage()],
            ], 500);
        }
    }
}
