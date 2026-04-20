<?php

namespace App\Http\Controllers;

use App\Models\Pwd;
use Illuminate\Http\Request;

class PwdController extends Controller
{
    public function index(Request $request)
    {
        $query = Pwd::active();
        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('last_name', 'like', $s)->orWhere('first_name', 'like', $s));
        }
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        $records = $query->orderBy('last_name')->paginate(15);
        return view('pwd.index', compact('records'));
    }

    public function create() { return view('pwd.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'last_name' => 'required|string', 'first_name' => 'required|string',
            'middle_name' => 'nullable|string', 'birthdate' => 'nullable|date',
            'sex' => 'nullable|string', 'civil_status' => 'nullable|string',
            'contact' => 'nullable|string', 'barangay' => 'nullable|string',
            'address' => 'nullable|string', 'pwd_id_no' => 'nullable|string',
            'disability_type' => 'nullable|string', 'cause_of_disability' => 'nullable|string',
            'occupation' => 'nullable|string', 'education' => 'nullable|string',
            'employment_status' => 'nullable|string', 'organization' => 'nullable|string',
            'philhealth_no' => 'nullable|string', 'status' => 'nullable|string',
            'application_type' => 'nullable|string', 'family_id' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);
        if (!empty($data['birthdate'])) { $data['age'] = now()->diffInYears($data['birthdate']); }
        Pwd::create($data);
        return redirect()->route('pwd.index')->with('success', 'PWD record created.');
    }

    public function show($id) { return view('pwd.show', ['record' => Pwd::active()->findOrFail($id)]); }
    public function edit($id) { return view('pwd.edit', ['record' => Pwd::active()->findOrFail($id)]); }

    public function update(Request $request, $id)
    {
        $record = Pwd::active()->findOrFail($id);
        $data = $request->validate([
            'last_name' => 'required|string', 'first_name' => 'required|string',
            'middle_name' => 'nullable|string', 'birthdate' => 'nullable|date',
            'sex' => 'nullable|string', 'barangay' => 'nullable|string',
            'disability_type' => 'nullable|string', 'cause_of_disability' => 'nullable|string',
            'status' => 'nullable|string', 'application_type' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
        $record->update($data);
        return redirect()->route('pwd.show', $id)->with('success', 'Record updated.');
    }

    public function destroy($id)
    {
        Pwd::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('pwd.index')->with('success', 'Record deleted.');
    }
}
