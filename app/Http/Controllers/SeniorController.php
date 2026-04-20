<?php

namespace App\Http\Controllers;

use App\Models\Senior;
use Illuminate\Http\Request;

class SeniorController extends Controller
{
    public function index(Request $request)
    {
        $query = Senior::active();

        // Check if there's a specific sort
        $sort = $request->query('sort', 'recent');
        if ($sort === 'age_asc') {
            $query->orderBy('age', 'asc');
        } elseif ($sort === 'age_desc') {
            $query->orderBy('age', 'desc');
        } elseif ($sort === 'name') {
            $query->orderBy('last_name', 'asc');
        } else {
            // Default: recent registered
            $query->orderBy('date_of_registration', 'desc')->orderBy('created_at', 'desc');
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('last_name', 'like', $s)->orWhere('first_name', 'like', $s));
        }
        if ($request->filled('status')) { $query->where('status', $request->status); }
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }

        $records = $query->paginate(15);
        
        $globalRenewalDate = \Illuminate\Support\Facades\File::exists(storage_path('app/senior_renewal_date.txt')) 
            ? \Carbon\Carbon::parse(\Illuminate\Support\Facades\File::get(storage_path('app/senior_renewal_date.txt')))
            : now()->addYear();

        $barangays = Senior::select('barangay')->distinct()->whereNotNull('barangay')->orderBy('barangay')->pluck('barangay');

        return view('senior.index', compact('records', 'globalRenewalDate', 'barangays'));
    }

    public function searchApi(Request $request)
    {
        $query = Senior::active();
        if ($request->filled('q')) {
            $s = '%' . $request->q . '%';
            $query->where(fn($q) => $q->where('last_name', 'like', $s)->orWhere('first_name', 'like', $s));
        }
        $records = $query->orderBy('last_name')->limit(10)->get();
        return response()->json($records);
    }

    public function create() { return view('senior.create'); }

    private function getValidationRules()
    {
        return [
            // OSCA Identifying Information
            'date_of_registration' => 'required|date',
            'last_name' => 'required|string',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'address' => 'required|string',
            'age' => 'required|integer',
            'sex' => 'required|string',
            'height' => 'nullable|string',
            'birthdate' => 'required|date',
            'citizenship' => 'required|string',
            'place_of_birth' => 'required|string',
            'civil_status' => 'required|string',
            'weight' => 'nullable|string',
            'educational_attainment' => 'nullable|string',
            'skills' => 'nullable|string',
            'occupation' => 'nullable|string',
            'annual_income' => 'nullable|string',
            'tin' => 'nullable|string',
            'spouse_name' => 'nullable|string',
            'spouse_occupation' => 'nullable|string',
            'spouse_address' => 'nullable|string',
            'barangay' => 'required|string',
            'contact' => 'nullable|string',
            'pension_type' => 'nullable|string',
            'pension_amount' => 'nullable|numeric',
            
            // Edit specific status
            'status' => 'nullable|string|in:ALIVE,DECEASED,MISSING',
            
            // Dynamic Arrays
            'family' => 'nullable|array',
            'family.*.name' => 'nullable|string',
            'family.*.age' => 'nullable|integer',
            'family.*.sex' => 'nullable|string',
            'family.*.status' => 'nullable|string',
            'family.*.relationship' => 'nullable|string',
            'family.*.education' => 'nullable|string',
            
            'orgs' => 'nullable|array',
            'orgs.*.name' => 'nullable|string',
            'orgs.*.position' => 'nullable|string',
            'orgs.*.period' => 'nullable|string',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->getValidationRules());
        $data['status'] = 'ALIVE'; // Default status for registration
        $data['last_renewal_date'] = $data['date_of_registration'] ?? now();

        $senior = Senior::create($data);

        // Auto-generate OSCA ID if left empty
        if (empty($senior->osca_id)) {
            $year = \Carbon\Carbon::parse($senior->date_of_registration ?? now())->format('Y');
            $senior->update(['osca_id' => 'OSCA-' . $year . '-' . str_pad($senior->senior_id, 5, '0', STR_PAD_LEFT)]);
        }

        $this->syncDynamicData($senior, $request);

        return redirect()->route('senior.index')->with('success', 'Senior citizen record created.');
    }

    public function show($id) { 
        $record = Senior::active()->with(['familyCompositions', 'organizations'])->findOrFail($id);
        return view('senior.show', compact('record'));
    }

    public function edit($id) { 
        $record = Senior::active()->with(['familyCompositions', 'organizations'])->findOrFail($id);
        return view('senior.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $record = Senior::active()->findOrFail($id);
        $data = $request->validate($this->getValidationRules());
        
        $record->update($data);
        $this->syncDynamicData($record, $request);

        return redirect()->route('senior.index')->with('success', 'Record updated successfully.');
    }

    public function renew($id)
    {
        $record = Senior::active()->findOrFail($id);
        $record->update(['last_renewal_date' => now()]);
        return redirect()->back()->with('success', 'Record successfully renewed for this year.');
    }

    public function overrideGlobalDate(Request $request)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate(['next_update_date' => 'required|date']);
        
        \Illuminate\Support\Facades\File::put(storage_path('app/senior_renewal_date.txt'), $request->next_update_date);

        return redirect()->back()->with('success', 'Global renewal update date overridden successfully.');
    }

    private function syncDynamicData($senior, $request)
    {
        // Sync Family Composition
        $senior->familyCompositions()->delete();
        if ($request->has('family') && is_array($request->family)) {
            foreach ($request->family as $f) {
                if (!empty($f['name'])) {
                    $senior->familyCompositions()->create($f);
                }
            }
        }

        // Sync Organizations
        $senior->organizations()->delete();
        if ($request->has('orgs') && is_array($request->orgs)) {
            foreach ($request->orgs as $o) {
                if (!empty($o['name'])) {
                    $senior->organizations()->create($o);
                }
            }
        }
    }

    public function destroy($id)
    {
        Senior::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('senior.index')->with('success', 'Record deleted.');
    }
}
