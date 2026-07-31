<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\ProgramActivityLog;
use App\Services\BeneficiarySearchService;
use Illuminate\Http\Request;

class ProgramBeneficiaryController extends Controller
{
    private BeneficiarySearchService $searchService;

    public function __construct(BeneficiarySearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    // =========================================================================
    // SEARCH FACED REGISTRY (AJAX)
    // =========================================================================

    /**
     * Search the FACED registry for potential beneficiaries.
     * Returns JSON for AJAX-driven beneficiary selector UI.
     */
    public function search(Request $request, Program $program)
    {
        $query = $request->query('q', '');

        $results = $this->searchService->search(
            query: $query,
            mode: $program->assistance_mode,
            excludeProgramId: $program->id,
            perPage: 15
        );

        return response()->json([
            'data'       => $results->items(),
            'total'      => $results->total(),
            'current_page' => $results->currentPage(),
            'last_page'  => $results->lastPage(),
            'program_mode' => $program->assistance_mode,
        ]);
    }

    // =========================================================================
    // ADD BENEFICIARIES
    // =========================================================================

    /**
     * Add one or more beneficiaries to a program.
     * Accepts: { family_ids: [1, 2, 3] } for household mode
     *          { entries: [{family_id: 1, member_id: null}, ...] } for individual mode
     */
    public function store(Request $request, Program $program)
    {
        $added = 0;
        $skipped = 0;

        if ($program->is_household_mode) {
            // Household mode: receive array of family_ids
            $request->validate([
                'family_ids'   => 'required|array|min:1',
                'family_ids.*' => 'integer|exists:faced,family_id',
            ]);

            foreach ($request->family_ids as $familyId) {
                // Skip if already enrolled
                $exists = ProgramBeneficiary::where('program_id', $program->id)
                    ->where('family_id', $familyId)
                    ->whereNull('member_id')
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                ProgramBeneficiary::create([
                    'program_id'   => $program->id,
                    'family_id'    => $familyId,
                    'member_id'    => null,
                    'claim_status' => ProgramBeneficiary::STATUS_PENDING,
                ]);
                $added++;
            }
        } else {
            // Individual mode: receive array of entries with family_id + optional member_id
            $request->validate([
                'entries'              => 'required|array|min:1',
                'entries.*.family_id'  => 'required|integer|exists:faced,family_id',
                'entries.*.member_id'  => 'nullable|integer|exists:faced_members,member_id',
            ]);

            foreach ($request->entries as $entry) {
                $familyId = $entry['family_id'];
                $memberId = $entry['member_id'] ?? null;

                // Skip duplicates
                $exists = ProgramBeneficiary::where('program_id', $program->id)
                    ->where('family_id', $familyId)
                    ->where('member_id', $memberId)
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
        }

        // Log the bulk addition
        if ($added > 0) {
            ProgramActivityLog::record(
                $program->id,
                ProgramActivityLog::ACTION_BENEFICIARY_ADDED,
                "{$added} beneficiar" . ($added === 1 ? 'y' : 'ies') . " added."
            );
        }

        return redirect()
            ->route('programs.show', $program)
            ->with('success', "{$added} beneficiar" . ($added === 1 ? 'y' : 'ies') . " added." .
                ($skipped > 0 ? " {$skipped} duplicate(s) skipped." : ''));
    }

    // =========================================================================
    // PROCESS CLAIM
    // =========================================================================

    /**
     * Mark a beneficiary's claim status (received, cancelled, etc.)
     */
    public function processClaim(Request $request, Program $program, ProgramBeneficiary $beneficiary)
    {
        // Ensure the beneficiary belongs to this program
        if ($beneficiary->program_id !== $program->id) {
            abort(404);
        }

        $request->validate([
            'claim_status'    => 'required|in:' . implode(',', ProgramBeneficiary::validStatuses()),
            'amount_received' => 'nullable|numeric|min:0',
            'remarks'         => 'nullable|string|max:1000',
            'proof'           => 'nullable|image|max:5120',
        ]);

        $data = [
            'claim_status' => $request->claim_status,
            'remarks'      => $request->remarks,
        ];

        // If marking as received, record the claim details
        if ($request->claim_status === ProgramBeneficiary::STATUS_RECEIVED) {
            // Prevent double-claiming (unless admin override)
            if ($beneficiary->claim_status === ProgramBeneficiary::STATUS_RECEIVED && !auth()->user()->isAdmin()) {
                return redirect()->back()->with('error', 'This beneficiary has already received their claim. Admin override required.');
            }

            $data['claimed_at'] = now();
            $data['claimed_by'] = auth()->id();
            $data['amount_received'] = $request->amount_received;

            // Handle proof of receipt upload
            if ($request->hasFile('proof')) {
                $data['proof_path'] = $request->file('proof')->store('programs/proofs', 'public');
            }
        }

        $beneficiary->update($data);

        // Log the claim processing
        ProgramActivityLog::record(
            $program->id,
            ProgramActivityLog::ACTION_CLAIM_PROCESSED,
            "Claim for Family #{$beneficiary->family_id} set to \"{$request->claim_status}\"."
        );

        return redirect()->back()->with('success', 'Claim status updated successfully.');
    }

    // =========================================================================
    // REMOVE BENEFICIARY
    // =========================================================================

    /**
     * Remove a beneficiary from a program.
     */
    public function destroy(Program $program, ProgramBeneficiary $beneficiary)
    {
        if ($beneficiary->program_id !== $program->id) {
            abort(404);
        }

        $familyId = $beneficiary->family_id;
        $beneficiary->delete();

        ProgramActivityLog::record(
            $program->id,
            ProgramActivityLog::ACTION_BENEFICIARY_REMOVED,
            "Family #{$familyId} removed from program."
        );

        return redirect()->back()->with('success', 'Beneficiary removed from program.');
    }

    // =========================================================================
    // EXPORT
    // =========================================================================

    /**
     * Export beneficiary list as CSV.
     */
    public function export(Program $program)
    {
        $beneficiaries = $program->beneficiaries()
            ->with(['family:family_id,last_name,first_name,middle_name,barangay,purok,contact_primary', 'member', 'processor:id,name'])
            ->get();

        $filename = 'beneficiaries_' . $program->slug . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($beneficiaries) {
            $out = fopen('php://output', 'w');

            // CSV Header
            fputcsv($out, [
                'Family ID', 'Recipient Name', 'Role', 'Barangay', 'Purok',
                'Contact', 'Claim Status', 'Claimed At', 'Amount', 'Processed By', 'Remarks'
            ]);

            foreach ($beneficiaries as $b) {
                fputcsv($out, [
                    $b->family_id,
                    $b->recipient_name,
                    $b->is_head_of_family ? 'Head of Family' : 'Member',
                    $b->family->barangay ?? '—',
                    $b->family->purok ?? '—',
                    $b->family->contact_primary ?? '—',
                    $b->status_label,
                    $b->claimed_at ? $b->claimed_at->format('M d, Y h:i A') : '—',
                    $b->amount_received ? number_format($b->amount_received, 2) : '—',
                    $b->processor->name ?? '—',
                    $b->remarks ?? '—',
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
