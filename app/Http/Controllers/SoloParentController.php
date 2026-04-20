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
            $query->where(fn($q) => $q->where('last_name', 'like', $s)->orWhere('first_name', 'like', $s));
        }
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        $records = $query->orderBy('last_name')->paginate(15);
        return view('solo_parent.index', compact('records'));
    }

    public function create() { return view('solo_parent.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'last_name' => 'required|string', 'first_name' => 'required|string',
            'middle_name' => 'nullable|string', 'suffix' => 'nullable|string',
            'birthdate' => 'nullable|date', 'sex' => 'nullable|string', 'civil_status' => 'nullable|string',
            'contact' => 'nullable|string', 'barangay' => 'nullable|string', 'address' => 'nullable|string',
            'occupation' => 'nullable|string', 'monthly_income' => 'nullable|numeric',
            'number_of_children' => 'nullable|integer', 'classification' => 'nullable|string',
            'category' => 'nullable|string', 'needs' => 'nullable|string',
            'family_id' => 'nullable|integer', 'remarks' => 'nullable|string',
        ]);
        if (!empty($data['birthdate'])) { $data['age'] = now()->diffInYears($data['birthdate']); }
        SoloParent::create($data);
        return redirect()->route('solo-parent.index')->with('success', 'Solo parent record created.');
    }

    public function show($id) { return view('solo_parent.show', ['record' => SoloParent::active()->findOrFail($id)]); }
    public function edit($id) { return view('solo_parent.edit', ['record' => SoloParent::active()->findOrFail($id)]); }

    public function update(Request $request, $id)
    {
        $record = SoloParent::active()->findOrFail($id);
        $data = $request->validate([
            'last_name' => 'required|string', 'first_name' => 'required|string',
            'middle_name' => 'nullable|string', 'suffix' => 'nullable|string',
            'birthdate' => 'nullable|date', 'sex' => 'nullable|string', 'civil_status' => 'nullable|string',
            'contact' => 'nullable|string', 'barangay' => 'nullable|string', 'address' => 'nullable|string',
            'occupation' => 'nullable|string', 'monthly_income' => 'nullable|numeric',
            'number_of_children' => 'nullable|integer', 'classification' => 'nullable|string',
            'category' => 'nullable|string', 'needs' => 'nullable|string',
            'family_id' => 'nullable|integer', 'remarks' => 'nullable|string',
        ]);
        $record->update($data);
        return redirect()->route('solo-parent.show', $id)->with('success', 'Record updated.');
    }

    public function destroy($id)
    {
        SoloParent::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('solo-parent.index')->with('success', 'Record deleted.');
    }
}
