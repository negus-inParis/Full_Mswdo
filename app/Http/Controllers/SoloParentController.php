<?php

namespace App\Http\Controllers;

use App\Models\SoloParent;
use Illuminate\Http\Request;

class SoloParentController extends Controller
{
    public function index(Request $request)
    {
        $query = SoloParent::active();
        
        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function($q) use ($s) {
                $q->where('last_name', 'like', $s)
                  ->orWhere('first_name', 'like', $s)
                  ->orWhere('case_number', 'like', $s);
            });
        }
        
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        if ($request->filled('spd_status')) { $query->where('spd_status', $request->spd_status); }
        
        if ($request->filled('sort')) {
            if ($request->sort == 'dob_asc') $query->orderBy('birthdate', 'asc');
            elseif ($request->sort == 'dob_desc') $query->orderBy('birthdate', 'desc');
            elseif ($request->sort == 'name') $query->orderBy('last_name', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $records = $query->paginate(15);
        return view('solo_parent.index', compact('records'));
    }

    public function create() { return view('solo_parent.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_issuance' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The date of issuance must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'family.*.birth_date' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birth date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token', 'family', 'contact_numbers', 'emergency_contact_numbers']);
        
        // Fix monthly_income blank value
        if (isset($data['monthly_income'])) {
            $income = $data['monthly_income'];
            if ($income !== null && $income !== '') {
                $income = str_replace(',', '', $income);
            } else {
                $income = null;
            }
            $data['monthly_income'] = $income;
        }

        // Handle JSON arrays
        $data['contact_numbers'] = array_filter($request->contact_numbers ?? []);
        $data['emergency_contact_numbers'] = array_filter($request->emergency_contact_numbers ?? []);
        
        // Calculate age and parse birthdate if provided
        if (!empty($data['birthdate'])) {
            $data['birthdate'] = \Carbon\Carbon::parse($data['birthdate'])->format('Y-m-d');
            $data['age'] = (int) \Carbon\Carbon::parse($data['birthdate'])->age;
        }
        
        if (!empty($data['date_issuance'])) {
            $data['date_issuance'] = \Carbon\Carbon::parse($data['date_issuance'])->format('Y-m-d');
        }

        // Map region/province from UI
        if (!empty($request->region_name)) $data['region'] = $request->region_name;
        if (!empty($request->province_name)) $data['province'] = $request->province_name;
        if (!empty($request->municipality_name)) $data['municipality'] = $request->municipality_name;
        
        $soloParent = SoloParent::create($data);

        if ($request->has('family')) {
            foreach ($request->family as $f) {
                if (!empty($f['first_name']) || !empty($f['last_name'])) {
                    if (!empty($f['birth_date'])) {
                        $f['birth_date'] = \Carbon\Carbon::parse($f['birth_date'])->format('Y-m-d');
                    }
                    $soloParent->familyCompositions()->create($f);
                }
            }
        }

        return redirect()->route('solo-parent.index')->with('success', 'Solo parent registration successful.');
    }

    public function show($id) { 
        return view('solo_parent.show', ['record' => SoloParent::active()->with('familyCompositions')->findOrFail($id)]); 
    }
    
    public function edit($id) { 
        return view('solo_parent.edit', ['record' => SoloParent::active()->with('familyCompositions')->findOrFail($id)]); 
    }

    public function update(Request $request, $id)
    {
        $record = SoloParent::active()->findOrFail($id);
        
        $request->validate([
            'birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_issuance' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The date of issuance must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'family.*.birth_date' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $parts = explode('-', $value);
                        if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            return;
                        }
                    }
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birth date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);
        
        $data = $request->except(['_token', '_method', 'family', 'contact_numbers', 'emergency_contact_numbers']);
        
        // Fix monthly_income blank value
        if (isset($data['monthly_income'])) {
            $income = $data['monthly_income'];
            if ($income !== null && $income !== '') {
                $income = str_replace(',', '', $income);
            } else {
                $income = null;
            }
            $data['monthly_income'] = $income;
        }

        $data['contact_numbers'] = array_filter($request->contact_numbers ?? []);
        $data['emergency_contact_numbers'] = array_filter($request->emergency_contact_numbers ?? []);
        
        if (!empty($data['birthdate'])) {
            $data['birthdate'] = \Carbon\Carbon::parse($data['birthdate'])->format('Y-m-d');
            $data['age'] = (int) \Carbon\Carbon::parse($data['birthdate'])->age;
        }
        
        if (!empty($data['date_issuance'])) {
            $data['date_issuance'] = \Carbon\Carbon::parse($data['date_issuance'])->format('Y-m-d');
        }

        if (!empty($request->region_name)) $data['region'] = $request->region_name;
        if (!empty($request->province_name)) $data['province'] = $request->province_name;
        if (!empty($request->municipality_name)) $data['municipality'] = $request->municipality_name;

        $record->update($data);

        // Sync family
        $record->familyCompositions()->delete();
        if ($request->has('family')) {
            foreach ($request->family as $f) {
                if (!empty($f['first_name']) || !empty($f['last_name'])) {
                    if (!empty($f['birth_date'])) {
                        $f['birth_date'] = \Carbon\Carbon::parse($f['birth_date'])->format('Y-m-d');
                    }
                    $record->familyCompositions()->create($f);
                }
            }
        }

        return redirect()->route('solo-parent.show', $id)->with('success', 'Solo parent record updated.');
    }

    public function destroy($id)
    {
        SoloParent::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('solo-parent.index')->with('success', 'Record deleted.');
    }
}
