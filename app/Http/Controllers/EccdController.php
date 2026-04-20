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
        $records = $query->orderBy('child_last_name')->paginate(15);
        return view('eccd.index', compact('records'));
    }

    public function create() { return view('eccd.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'child_last_name' => 'required|string', 'child_first_name' => 'required|string',
            'child_middle_name' => 'nullable|string', 'child_birthdate' => 'nullable|date',
            'child_sex' => 'nullable|string', 'child_barangay' => 'nullable|string',
            'child_address' => 'nullable|string', 'mother_name' => 'nullable|string',
            'father_name' => 'nullable|string', 'guardian_name' => 'nullable|string',
            'guardian_contact' => 'nullable|string', 'center_name' => 'nullable|string',
            'nutritional_status' => 'nullable|string', 'health_condition' => 'nullable|string',
            'family_id' => 'nullable|integer', 'remarks' => 'nullable|string',
        ]);
        if (!empty($data['child_birthdate'])) { $data['child_age'] = now()->diffInYears($data['child_birthdate']); }
        Eccd::create($data);
        return redirect()->route('eccd.index')->with('success', 'ECCD record created.');
    }

    public function show($id) { return view('eccd.show', ['record' => Eccd::active()->findOrFail($id)]); }
    public function edit($id) { return view('eccd.edit', ['record' => Eccd::active()->findOrFail($id)]); }

    public function update(Request $request, $id)
    {
        $record = Eccd::active()->findOrFail($id);
        $data = $request->validate([
            'child_last_name' => 'required|string', 'child_first_name' => 'required|string',
            'child_middle_name' => 'nullable|string', 'child_birthdate' => 'nullable|date',
            'child_sex' => 'nullable|string', 'child_barangay' => 'nullable|string',
            'mother_name' => 'nullable|string', 'father_name' => 'nullable|string',
            'center_name' => 'nullable|string', 'nutritional_status' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
        $record->update($data);
        return redirect()->route('eccd.show', $id)->with('success', 'Record updated.');
    }

    public function destroy($id)
    {
        Eccd::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('eccd.index')->with('success', 'Record deleted.');
    }
}
