<?php

namespace App\Http\Controllers;

use App\Models\Eccd;
use Illuminate\Http\Request;

class EccdController extends Controller
{
    public function index(Request $request)
    {
        $query = Eccd::active();
        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('child_last_name', 'like', $s)->orWhere('child_first_name', 'like', $s));
        }
        if ($request->filled('barangay')) { $query->where('child_barangay', $request->barangay); }
        
        $sort = $request->sort;
        if ($sort === 'age_asc') {
            $query->orderBy('child_age', 'asc');
        } elseif ($sort === 'age_desc') {
            $query->orderBy('child_age', 'desc');
        } elseif ($sort === 'reg_yes') {
            $query->orderBy('is_registered', 'desc');
        } elseif ($sort === 'reg_no') {
            $query->orderBy('is_registered', 'asc');
        } else {
            $query->orderBy('child_last_name', 'asc')->orderBy('child_first_name', 'asc');
        }
        
        $records = $query->paginate(15);
        return view('eccd.index', compact('records'));
    }

    public function create() { return view('eccd.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'child_birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The child birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token']);
        
        // Handle array fields
        $arrayFields = [
            'mother_contact_home', 'mother_contact_work',
            'father_contact_home', 'father_contact_work',
            'child_has_items', 'physical_deformity', 'problems_with'
        ];
        foreach ($arrayFields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = implode(', ', array_filter($data[$field]));
            }
        }
        
        if (!empty($data['child_birthdate'])) { 
            // convert MM/DD/YYYY to YYYY-MM-DD
            $parts = explode('/', $data['child_birthdate']);
            if (count($parts) === 3) {
                $data['child_birthdate'] = "{$parts[2]}-{$parts[0]}-{$parts[1]}";
            }
            $data['child_age'] = (int) \Carbon\Carbon::parse($data['child_birthdate'])->age; 
        }
        
        Eccd::create($data);
        return redirect()->route('eccd.index')->with('success', 'ECCD record created.');
    }

    public function show($id) { return view('eccd.show', ['record' => Eccd::active()->findOrFail($id)]); }
    public function edit($id) { return view('eccd.edit', ['record' => Eccd::active()->findOrFail($id)]); }

    public function update(Request $request, $id)
    {
        $record = Eccd::active()->findOrFail($id);

        $request->validate([
            'child_birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The child birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token', '_method']);

        // Handle array fields
        $arrayFields = [
            'mother_contact_home', 'mother_contact_work',
            'father_contact_home', 'father_contact_work',
            'child_has_items', 'physical_deformity', 'problems_with'
        ];
        foreach ($arrayFields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = implode(', ', array_filter($data[$field]));
            }
        }

        // Convert date format if needed
        if (!empty($data['child_birthdate'])) {
            $parts = explode('/', $data['child_birthdate']);
            if (count($parts) === 3) {
                $data['child_birthdate'] = "{$parts[2]}-{$parts[0]}-{$parts[1]}";
            }
            $data['child_age'] = (int) \Carbon\Carbon::parse($data['child_birthdate'])->age;
        }

        $record->update($data);
        return redirect()->route('eccd.show', $id)->with('success', 'Record updated.');
    }

    public function destroy($id)
    {
        Eccd::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('eccd.index')->with('success', 'Record deleted.');
    }
}
