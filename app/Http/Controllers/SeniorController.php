<?php

namespace App\Http\Controllers;

use App\Models\Senior;
use Illuminate\Http\Request;

/**
 * SeniorController
 *
 * Manages OSCA (Office of Senior Citizens Affairs) records.
 *
 * Features:
 *   - CRUD for senior citizen registration (OSCA Form No. 1)
 *   - Application modal: New Application or Update Application (with search)
 *   - Trash system: deceased records auto-trash, 30-day countdown, admin restore
 *   - AJAX search API for the update application modal
 */
class SeniorController extends Controller
{
    // =========================================================================
    // INDEX — Main registry listing (active records only)
    // =========================================================================

    public function index(Request $request)
    {
        $query = Senior::active();

        // Sorting
        $sort = $request->query('sort', 'recent');
        match ($sort) {
            'age_asc'  => $query->orderBy('age', 'asc'),
            'age_desc' => $query->orderBy('age', 'desc'),
            'name'     => $query->orderBy('last_name', 'asc'),
            default    => $query->orderBy('date_of_registration', 'desc')
                               ->orderBy('created_at', 'desc'),
        };

        // Filters
        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q
                ->where('last_name', 'like', $s)
                ->orWhere('first_name', 'like', $s)
                ->orWhere('osca_id', 'like', $s)
            );
        }
        if ($request->filled('barangay')) {
            $query->where('barangay', $request->barangay);
        }

        $records = $query->paginate(15);

        // Trash count for the badge on the trash button
        $trashCount = Senior::trashed()->count();

        return view('senior.index', compact('records', 'trashCount'));
    }

    // =========================================================================
    // TRASH — Deceased records awaiting permanent deletion
    // =========================================================================

    public function trash()
    {
        $records = Senior::trashed()
            ->orderBy('trashed_at', 'desc')
            ->paginate(15);

        return view('senior.trash', compact('records'));
    }

    public function trashShow($id)
    {
        $record = Senior::trashed()
            ->with(['familyCompositions', 'organizations'])
            ->findOrFail($id);

        return view('senior.trash_show', compact('record'));
    }

    // =========================================================================
    // SEARCH API — AJAX endpoint for the Update Application modal
    // =========================================================================

    public function searchApi(Request $request)
    {
        $query = Senior::active();

        if ($request->filled('q')) {
            $s = '%' . $request->q . '%';
            $query->where(fn($q) => $q
                ->where('last_name', 'like', $s)
                ->orWhere('first_name', 'like', $s)
                ->orWhere('osca_id', 'like', $s)
            );
        }

        $records = $query->orderBy('last_name')->limit(10)->get();

        return response()->json($records);
    }

    // =========================================================================
    // CREATE & STORE — New registration
    // =========================================================================

    public function create(Request $request)
    {
        // If update application with renew_id, load existing record
        $renewRecord = null;
        if ($request->filled('renew_id')) {
            $renewRecord = Senior::with(['familyCompositions', 'organizations'])
                ->findOrFail($request->renew_id);
        }

        return view('senior.create', compact('renewRecord'));
    }

    public function store(Request $request)
    {
        // Convert MM/DD/YYYY date inputs to Y-m-d before validation
        $this->convertDateInputs($request);

        $data = $request->validate($this->getValidationRules());
        $data['status'] = 'ALIVE';
        $data['last_renewal_date'] = $data['date_of_registration'] ?? now();

        $senior = Senior::create($data);

        // Auto-generate OSCA ID if left empty
        if (empty($senior->osca_id)) {
            $year = \Carbon\Carbon::parse($senior->date_of_registration ?? now())->format('Y');
            $senior->update([
                'osca_id' => 'OSCA-' . $year . '-' . str_pad($senior->senior_id, 5, '0', STR_PAD_LEFT)
            ]);
        }

        $this->syncDynamicData($senior, $request);

        return redirect()->route('senior.index')
            ->with('success', 'Senior citizen record created successfully.');
    }

    // =========================================================================
    // SHOW & EDIT
    // =========================================================================

    public function show($id)
    {
        $record = Senior::active()
            ->with(['familyCompositions', 'organizations'])
            ->findOrFail($id);

        return view('senior.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Senior::active()
            ->with(['familyCompositions', 'organizations'])
            ->findOrFail($id);

        return view('senior.edit', compact('record'));
    }

    // =========================================================================
    // UPDATE — Edits an existing record, auto-trashes if DECEASED
    // =========================================================================

    public function update(Request $request, $id)
    {
        $record = Senior::active()->findOrFail($id);

        // Convert MM/DD/YYYY date inputs to Y-m-d before validation
        $this->convertDateInputs($request);

        $data = $request->validate($this->getValidationRules());

        // TRASH SYSTEM: If status changed to DECEASED, auto-set trashed_at
        $previousStatus = $record->status;
        $newStatus = $data['status'] ?? $previousStatus;

        if ($newStatus === 'DECEASED' && $previousStatus !== 'DECEASED') {
            $data['trashed_at'] = now();
        } elseif ($newStatus !== 'DECEASED' && $previousStatus === 'DECEASED') {
            // Restored from deceased — clear trash
            $data['trashed_at'] = null;
        }

        $record->update($data);
        $this->syncDynamicData($record, $request);

        return redirect()->route('senior.index')
            ->with('success', 'Record updated successfully.');
    }

    // =========================================================================
    // RESTORE — Admin restores a trashed (deceased) record
    // =========================================================================

    public function restore($id)
    {
        $record = Senior::trashed()->findOrFail($id);

        $record->update([
            'status'     => 'ALIVE',
            'trashed_at' => null,
        ]);

        return redirect()->route('senior.trash')
            ->with('success', "{$record->full_name} has been restored.");
    }

    // =========================================================================
    // RENEW
    // =========================================================================

    public function renew($id)
    {
        $record = Senior::active()->findOrFail($id);
        $record->update(['last_renewal_date' => now()]);

        return redirect()->back()
            ->with('success', 'Record successfully renewed.');
    }

    // =========================================================================
    // DESTROY — Hard delete (from trash page only)
    // =========================================================================

    public function destroy($id)
    {
        $record = Senior::findOrFail($id);
        $record->update(['is_deleted' => true, 'trashed_at' => null]);

        return redirect()->route('senior.trash')
            ->with('success', 'Record permanently deleted.');
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    private function getValidationRules(): array
    {
        return [
            'date_of_registration'  => 'required|date',
            'last_name'             => 'required|string',
            'first_name'            => 'required|string',
            'middle_name'           => 'nullable|string',
            'address'               => 'required|string',
            'age'                   => 'required|integer',
            'sex'                   => 'required|string',
            'height'                => 'nullable|string',
            'birthdate'             => 'required|date',
            'citizenship'           => 'required|string',
            'place_of_birth'        => 'required|string',
            'civil_status'          => 'required|string',
            'weight'                => 'nullable|string',
            'educational_attainment'=> 'nullable|string',
            'skills'                => 'nullable|string',
            'occupation'            => 'nullable|string',
            'annual_income'         => 'nullable|string',
            'tin'                   => 'nullable|string',
            'spouse_name'           => 'nullable|string',
            'spouse_occupation'     => 'nullable|string',
            'spouse_address'        => 'nullable|string',
            'barangay'              => 'required|string',
            'contact'               => 'nullable|string',
            'pension_type'          => 'nullable|string',
            'pension_amount'        => 'nullable|numeric',
            'status'                => 'nullable|string|in:ALIVE,DECEASED,MISSING',
            // Dynamic Arrays
            'family'                => 'nullable|array',
            'family.*.name'         => 'nullable|string',
            'family.*.age'          => 'nullable|integer',
            'family.*.sex'          => 'nullable|string',
            'family.*.status'       => 'nullable|string',
            'family.*.relationship' => 'nullable|string',
            'family.*.education'    => 'nullable|string',
            'orgs'                  => 'nullable|array',
            'orgs.*.name'           => 'nullable|string',
            'orgs.*.position'       => 'nullable|string',
            'orgs.*.period'         => 'nullable|string',
        ];
    }

    /**
     * Convert MM/DD/YYYY date strings from the form to Y-m-d for validation.
     */
    private function convertDateInputs(Request $request): void
    {
        foreach (['date_of_registration', 'birthdate'] as $field) {
            if ($request->filled($field)) {
                $val = $request->input($field);
                // Only convert if it looks like MM/DD/YYYY
                if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $val, $m)) {
                    $request->merge([$field => "{$m[3]}-{$m[1]}-{$m[2]}"]);
                }
            }
        }

        // Clean pension_amount
        if ($request->has('pension_amount')) {
            $val = $request->pension_amount;
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $request->merge(['pension_amount' => $val]);
        }
    }

    private function syncDynamicData($senior, $request): void
    {
        // Sync Family Composition
        $senior->familyCompositions()->delete();
        if ($request->has('family') && is_array($request->family)) {
            foreach ($request->family as $f) {
                if (! empty($f['name'])) {
                    $senior->familyCompositions()->create($f);
                }
            }
        }

        // Sync Organizations
        $senior->organizations()->delete();
        if ($request->has('orgs') && is_array($request->orgs)) {
            foreach ($request->orgs as $o) {
                if (! empty($o['name'])) {
                    $senior->organizations()->create($o);
                }
            }
        }
    }
}
