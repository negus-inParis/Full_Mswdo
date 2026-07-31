<?php

namespace App\Http\Controllers;

use App\Models\Pwd;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PwdController extends Controller
{
    public function index(Request $request)
    {
        $query = Pwd::active();

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('last_name', 'like', $s)->orWhere('first_name', 'like', $s)->orWhere('pwd_id_no', 'like', $s));
        }
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        if ($request->filled('disability')) { $query->where('disability_type', 'like', '%' . $request->disability . '%'); }

        $sort = $request->sort;
        if ($sort === 'name') {
            $query->orderBy('last_name')->orderBy('first_name');
        } elseif ($sort === 'age_asc') {
            $query->orderBy('age', 'asc');
        } elseif ($sort === 'age_desc') {
            $query->orderBy('age', 'desc');
        } elseif ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('last_name')->orderBy('first_name');
        }

        // AJAX response for renewal search modal
        if ($request->ajax == '1') {
            return response()->json(
                $query->limit(20)->get(['pwd_id', 'pwd_id_no', 'first_name', 'last_name', 'middle_name', 'age', 'barangay', 'disability_type'])
            );
        }

        $records = $query->paginate(15);
        return view('pwd.index', compact('records'));
    }

    public function create(Request $request)
    {
        $renewRecord = null;
        if ($request->filled('renew_id')) {
            $renewRecord = Pwd::active()->find($request->renew_id);
        }
        return view('pwd.create', compact('renewRecord'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_applied' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The date applied must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token']);

        // Handle array fields (checkboxes stored as comma-separated)
        $arrayFields = ['disability_type', 'cause_disability_details', 'cause_disability_category'];
        foreach ($arrayFields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = implode(', ', array_filter($data[$field]));
            }
        }

        // Merge congenital + acquired specify into one field
        $specifyParts = array_filter([
            $data['cause_congenital_specify'] ?? null,
            $data['cause_acquired_specify'] ?? null,
        ]);
        $data['cause_disability_specify'] = implode('; ', $specifyParts) ?: null;
        unset($data['cause_congenital_specify'], $data['cause_acquired_specify']);

        // Strip non-fillable temporary fields
        unset($data['processing_officer_first'], $data['processing_officer_middle']);
        unset($data['approving_officer_first'], $data['approving_officer_middle']);
        unset($data['encoder_first'], $data['encoder_middle']);

        // Convert date formats MM/DD/YYYY -> YYYY-MM-DD
        foreach (['birthdate', 'date_applied'] as $dateField) {
            if (!empty($data[$dateField])) {
                $parts = explode('/', $data[$dateField]);
                if (count($parts) === 3) {
                    $data[$dateField] = "{$parts[2]}-{$parts[0]}-{$parts[1]}";
                }
            }
        }

        // Calculate age
        if (!empty($data['birthdate'])) {
            $data['age'] = (int) Carbon::parse($data['birthdate'])->age;
        }

        Pwd::create($data);
        return redirect()->route('pwd.index')->with('success', 'PWD record created successfully.');
    }

    public function show($id) { return view('pwd.show', ['record' => Pwd::active()->findOrFail($id)]); }
    public function edit($id) { return view('pwd.edit', ['record' => Pwd::active()->findOrFail($id)]); }

    public function update(Request $request, $id)
    {
        $record = Pwd::active()->findOrFail($id);
        
        $request->validate([
            'birthdate' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_applied' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The date applied must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token', '_method']);

        $arrayFields = ['disability_type', 'cause_disability_details', 'cause_disability_category'];
        foreach ($arrayFields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = implode(', ', array_filter($data[$field]));
            }
        }

        // Merge congenital + acquired specify into one field
        $specifyParts = array_filter([
            $data['cause_congenital_specify'] ?? null,
            $data['cause_acquired_specify'] ?? null,
        ]);
        $data['cause_disability_specify'] = implode('; ', $specifyParts) ?: null;
        unset($data['cause_congenital_specify'], $data['cause_acquired_specify']);

        // Strip non-fillable temporary fields
        unset($data['processing_officer_first'], $data['processing_officer_middle']);
        unset($data['approving_officer_first'], $data['approving_officer_middle']);
        unset($data['encoder_first'], $data['encoder_middle']);

        foreach (['birthdate', 'date_applied'] as $dateField) {
            if (!empty($data[$dateField])) {
                $parts = explode('/', $data[$dateField]);
                if (count($parts) === 3) {
                    $data[$dateField] = "{$parts[2]}-{$parts[0]}-{$parts[1]}";
                }
            }
        }

        if (!empty($data['birthdate'])) {
            $data['age'] = (int) Carbon::parse($data['birthdate'])->age;
        }

        $record->update($data);
        return redirect()->route('pwd.show', $id)->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        Pwd::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('pwd.index')->with('success', 'Record deleted.');
    }
}
