<?php

namespace App\Http\Controllers;

use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\FacedAssistance;
use Illuminate\Http\Request;

class FacedController extends Controller
{
    public function index(Request $request)
    {
        $query = Faced::active()->withCount('members');

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('last_name', 'like', $s)
                  ->orWhere('first_name', 'like', $s)
                  ->orWhere('middle_name', 'like', $s);
            });
        }
        if ($request->filled('barangay')) {
            $query->where('barangay', $request->barangay);
        }

        $families = $query->orderBy('last_name')->paginate(15);
        return view('faced.index', compact('families'));
    }

    public function create()
    {
        return view('faced.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:20',
            'birthdate' => 'nullable|date',
            'sex' => 'nullable|string',
            'civil_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'education' => 'nullable|string',
            'occupation' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'contact_primary' => 'nullable|string',
            'contact_secondary' => 'nullable|string',
            'barangay' => 'nullable|string',
            'purok' => 'nullable|string',
            'address' => 'nullable|string',
            'id_type' => 'nullable|string',
            'id_number' => 'nullable|string',
            'philhealth_no' => 'nullable|string',
            'fourps_no' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if (!empty($data['birthdate'])) {
            $data['age'] = now()->diffInYears($data['birthdate']);
        }

        $family = Faced::create($data);
        return redirect()->route('faced.show', $family->family_id)->with('success', 'Family record created successfully.');
    }

    public function show($id)
    {
        $family = Faced::active()->with(['members', 'assistance', 'aics', 'seniors', 'soloParents', 'eccd', 'pwd'])->findOrFail($id);
        return view('faced.show', compact('family'));
    }

    public function edit($id)
    {
        $family = Faced::active()->findOrFail($id);
        return view('faced.edit', compact('family'));
    }

    public function update(Request $request, $id)
    {
        $family = Faced::active()->findOrFail($id);
        $data = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:20',
            'birthdate' => 'nullable|date',
            'sex' => 'nullable|string',
            'civil_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'education' => 'nullable|string',
            'occupation' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'contact_primary' => 'nullable|string',
            'contact_secondary' => 'nullable|string',
            'barangay' => 'nullable|string',
            'purok' => 'nullable|string',
            'address' => 'nullable|string',
            'id_type' => 'nullable|string',
            'id_number' => 'nullable|string',
            'philhealth_no' => 'nullable|string',
            'fourps_no' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if (!empty($data['birthdate'])) {
            $data['age'] = now()->diffInYears($data['birthdate']);
        }

        $family->update($data);
        return redirect()->route('faced.show', $id)->with('success', 'Family record updated.');
    }

    public function destroy($id)
    {
        $family = Faced::active()->findOrFail($id);
        $family->update(['is_deleted' => true]);
        return redirect()->route('faced.index')->with('success', 'Family record deleted.');
    }
}
