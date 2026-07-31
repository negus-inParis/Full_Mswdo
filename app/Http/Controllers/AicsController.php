<?php

namespace App\Http\Controllers;

use App\Models\Aics;
use Illuminate\Http\Request;

class AicsController extends Controller
{
    public function index(Request $request)
    {
        // Get the latest aics_id per unique person (by name + birthdate)
        $latestIds = Aics::active()
            ->selectRaw('MAX(aics_id) as latest_id')
            ->groupBy('client_last_name', 'client_first_name', 'birthdate')
            ->pluck('latest_id');

        $query = Aics::active()->whereIn('aics_id', $latestIds);

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('client_last_name', 'like', $s)->orWhere('client_first_name', 'like', $s);
            });
        }
        if ($request->filled('status')) { $query->where('status', $request->status); }
        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        if ($request->filled('assistance_type')) { $query->where('assistance_type', $request->assistance_type); }

        if ($request->filled('amount_sort')) {
            $query->orderBy('amount', $request->amount_sort);
        } else {
            $query->orderBy('date', 'desc');
        }

        $records = $query->paginate(15);

        // ── SINGLE GROUP BY replaces N+1 loop ──────────────────────────────────
        // Old code: 1 COUNT query per row on this page (e.g. 15 queries for 15 rows).
        // New code: 1 query total, regardless of page size or dataset size.
        $appCounts = Aics::active()
            ->selectRaw('client_last_name, client_first_name, birthdate, COUNT(*) as total')
            ->groupBy('client_last_name', 'client_first_name', 'birthdate')
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->client_last_name . '|' . $row->client_first_name . '|' . $row->birthdate => $row->total
            ]);

        return view('aics.index', compact('records', 'appCounts'));
    }

    public function logbook(Request $request)
    {
        $query = Aics::active()->whereIn('status', ['Approved', 'Released']);
        
        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('client_last_name', 'like', $s)->orWhere('client_first_name', 'like', $s);
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date_granted', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('barangay')) { $query->where('barangay', $request->barangay); }
        if ($request->filled('assistance_type')) { $query->where('assistance_type', $request->assistance_type); }

        if ($request->filled('amount_sort')) {
            $query->orderBy('amount', $request->amount_sort);
        } else {
            $query->orderBy('date_granted', 'desc');
        }

        $records = $query->paginate(20);
        $totalGranted = Aics::active()->whereIn('status', ['Approved', 'Released'])->sum('amount');
        
        return view('aics.logbook', compact('records', 'totalGranted'));
    }

    public function create() { return view('aics.create'); }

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
            'beneficiary_dob' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The beneficiary date of birth must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date' => [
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
                        $fail('The intake date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_granted' => [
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
                        $fail('The date granted must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'family.*.birth_date' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birth date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);

        $data = $request->except(['_token', 'family']);
        
        // Clean decimal values
        if (isset($data['estimated_monthly_income'])) {
            $val = $data['estimated_monthly_income'];
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $data['estimated_monthly_income'] = $val;
        }
        if (isset($data['amount_requested'])) {
            $val = $data['amount_requested'];
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $data['amount_requested'] = $val;
        }
        
        // 3-Month Rule Logic for Cash Assistance
        if (isset($data['assistance_type']) && $data['assistance_type'] === 'Financial' && isset($data['mode_of_financial_assistance']) && $data['mode_of_financial_assistance'] === 'Cash') {
            $latestGranted = Aics::where('client_last_name', $data['client_last_name'] ?? '')
                ->where('client_first_name', $data['client_first_name'] ?? '')
                ->where('birthdate', $data['birthdate'] ?? '')
                ->where('assistance_type', 'Financial')
                ->where('mode_of_financial_assistance', 'Cash')
                ->whereIn('status', ['Approved', 'Released'])
                ->orderByDesc('date_granted')
                ->first();

            if ($latestGranted && $latestGranted->date_granted) {
                $eligibleDate = \Carbon\Carbon::parse($latestGranted->date_granted)->addMonths(3);
                if (now()->lessThan($eligibleDate)) {
                    return back()->withInput()->with('error', "This citizen received cash assistance within the last 3 months (Granted on {$latestGranted->date_granted->format('M d, Y')}). They are only eligible again after {$eligibleDate->format('M d, Y')}.");
                }
            }
        }
        
        if (!empty($data['birthdate'])) { 
            $data['age'] = (int)\Carbon\Carbon::parse($data['birthdate'])->age; 
        }

        // Default some fields that might be missing
        $data['status'] = 'Pending';
        $data['intake_reference_no'] = 'AICS-'.now()->format('YmdHis').'-'.rand(1000, 9999);

        // Map PSGC location names
        if (!empty($data['region_name'])) $data['region'] = $data['region_name'];
        if (!empty($data['province_name'])) $data['province'] = $data['province_name'];
        if (!empty($data['municipality_name'])) $data['municipality'] = $data['municipality_name'];
        if (!empty($data['barangay_name'])) $data['barangay'] = $data['barangay_name'];

        // Map Civil Status
        if (!empty($data['civil_status']) && $data['civil_status'] === 'Other' && !empty($data['civil_status_specify'])) {
            $data['civil_status'] = $data['civil_status_specify'];
        }

        // Map UI 'amount_requested' to DB 'amount'
        if (isset($data['amount_requested'])) {
            $data['amount'] = $data['amount_requested'];
        }

        $aics = Aics::create($data);

        // Save Family Composition
        if ($request->has('family')) {
            foreach ($request->family as $f) {
                if (!empty($f['first_name']) || !empty($f['last_name'])) {
                    if (isset($f['monthly_income'])) {
                        $f['monthly_income'] = ($f['monthly_income'] !== null && $f['monthly_income'] !== '') ? str_replace(',', '', $f['monthly_income']) : null;
                    }
                    if (!empty($f['birth_date'])) {
                        $f['birth_date'] = \Carbon\Carbon::parse($f['birth_date'])->format('Y-m-d');
                    }
                    $aics->familyCompositions()->create($f);
                }
            }
        }

        return redirect()->route('aics.index')->with('success', 'AICS Intake successfully submitted.');
    }

    public function createExisting($id)
    {
        $record = Aics::active()->with('familyCompositions')->findOrFail($id);

        // 3-month eligibility check
        $isEligible = true;
        $eligibleDate = null;
        $daysRemaining = 0;
        $latestGranted = null;

        $latestGranted = Aics::active()
            ->where('client_last_name', $record->client_last_name)
            ->where('client_first_name', $record->client_first_name)
            ->where('birthdate', $record->birthdate)
            ->whereIn('status', ['Approved', 'Released'])
            ->whereNotNull('date_granted')
            ->orderByDesc('date_granted')
            ->first();

        if ($latestGranted && $latestGranted->date_granted) {
            $lastDate = \Carbon\Carbon::parse($latestGranted->date_granted);
            $eligibleDate = $lastDate->copy()->addMonths(3);

            if (now()->lessThan($eligibleDate)) {
                $isEligible = false;
                $daysRemaining = (int) now()->diffInDays($eligibleDate);
            }
        }

        return view('aics.create-existing', compact(
            'record', 'isEligible', 'eligibleDate', 'daysRemaining', 'latestGranted'
        ));
    }

    public function storeExisting(Request $request, $id)
    {
        $existing = Aics::active()->with('familyCompositions')->findOrFail($id);
        
        // Clean values in request
        if ($request->has('estimated_monthly_income')) {
            $val = $request->estimated_monthly_income;
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $request->merge(['estimated_monthly_income' => $val]);
        }
        if ($request->has('amount_requested')) {
            $val = $request->amount_requested;
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $request->merge(['amount_requested' => $val]);
        }

        // 3-Month Rule Logic for Cash Assistance
        if ($request->assistance_type === 'Financial' && $request->mode_of_financial_assistance === 'Cash') {
            $latestGranted = Aics::active()
                ->where('client_last_name', $existing->client_last_name)
                ->where('client_first_name', $existing->client_first_name)
                ->where('birthdate', $existing->birthdate)
                ->where('assistance_type', 'Financial')
                ->where('mode_of_financial_assistance', 'Cash')
                ->whereIn('status', ['Approved', 'Released'])
                ->orderByDesc('date_granted')
                ->first();

            if ($latestGranted && $latestGranted->date_granted) {
                $eligibleDate = \Carbon\Carbon::parse($latestGranted->date_granted)->addMonths(3);
                if (now()->lessThan($eligibleDate) && !$request->filled('override_justification')) {
                    return back()->withInput()->with('error', "This citizen received cash assistance within the last 3 months (Granted on {$latestGranted->date_granted->format('M d, Y')}). They are only eligible again after {$eligibleDate->format('M d, Y')}.");
                }
            }
        }

        // Clone the record
        $newRecord = $existing->replicate();

        $newRecord->date = now();
        $newRecord->status = 'Pending';
        $newRecord->intake_reference_no = 'AICS-'.now()->format('YmdHis').'-'.rand(1000, 9999);
        $newRecord->date_granted = null;

        // If user unlocked and edited demographics, apply those changes
        if ($request->has('unlock_edit') && $request->unlock_edit == '1') {
            $newRecord->client_last_name = $request->client_last_name;
            $newRecord->client_first_name = $request->client_first_name;
            $newRecord->client_middle_name = $request->client_middle_name;
            $newRecord->client_suffix = $request->client_suffix;
            $newRecord->sex = $request->sex;
            $newRecord->birthdate = $request->birthdate;
            $newRecord->civil_status = $request->civil_status;
            $newRecord->contact = $request->contact;
            $newRecord->occupation = $request->occupation;
            $newRecord->estimated_monthly_income = $request->estimated_monthly_income;
            $newRecord->religion = $request->religion;
            $newRecord->nationality = $request->nationality;
            $newRecord->educational_attainment = $request->educational_attainment;
            $newRecord->philhealth_no = $request->philhealth_no;
            $newRecord->mode_of_admission = $request->mode_of_admission;
            $newRecord->referring_party = $request->referring_party;

            // Address
            if ($request->filled('region_name')) $newRecord->region = $request->region_name;
            if ($request->filled('province_name')) $newRecord->province = $request->province_name;
            if ($request->filled('municipality_name')) $newRecord->municipality = $request->municipality_name;
            if ($request->filled('barangay_name')) $newRecord->barangay = $request->barangay_name;
            $newRecord->address = $request->address;
            
            // Retroactively update all old AICS applications for this citizen
            Aics::where('client_last_name', $existing->client_last_name)
                ->where('client_first_name', $existing->client_first_name)
                ->where('birthdate', $existing->birthdate)
                ->update([
                    'client_last_name' => $request->client_last_name,
                    'client_first_name' => $request->client_first_name,
                    'client_middle_name' => $request->client_middle_name,
                    'client_suffix' => $request->client_suffix,
                    'sex' => $request->sex,
                    'birthdate' => $request->birthdate,
                    'civil_status' => $request->civil_status,
                    'contact' => $request->contact,
                    'occupation' => $request->occupation,
                    'estimated_monthly_income' => $request->estimated_monthly_income,
                    'religion' => $request->religion,
                    'nationality' => $request->nationality,
                    'educational_attainment' => $request->educational_attainment,
                    'philhealth_no' => $request->philhealth_no,
                    'mode_of_admission' => $request->mode_of_admission,
                    'referring_party' => $request->referring_party,
                    'region' => $request->filled('region_name') ? $request->region_name : $newRecord->region,
                    'province' => $request->filled('province_name') ? $request->province_name : $newRecord->province,
                    'municipality' => $request->filled('municipality_name') ? $request->municipality_name : $newRecord->municipality,
                    'barangay' => $request->filled('barangay_name') ? $request->barangay_name : $newRecord->barangay,
                    'address' => $request->address,
                ]);
        }

        // Apply new assessment data (always editable)
        $newRecord->problem_presented = $request->problem_presented;
        $newRecord->social_worker_assessment = $request->social_worker_assessment;
        if ($request->filled('override_justification')) {
            $newRecord->social_worker_assessment .= "\n\n[ADMIN OVERRIDE JUSTIFICATION - 3-Month Rule]:\n" . $request->override_justification;
        }
        $newRecord->client_category = $request->client_category;
        $newRecord->client_sub_category = $request->client_sub_category;

        $newRecord->assistance_type = $request->assistance_type;
        $newRecord->assistance_type_specify = $request->assistance_type_specify;
        $newRecord->amount = $request->amount_requested;
        $newRecord->mode_of_financial_assistance = $request->mode_of_financial_assistance;
        $newRecord->source_of_assistance = $request->source_of_assistance;
        $newRecord->source_of_assistance_specify = $request->source_of_assistance_specify;
        $newRecord->interviewed_by = $request->interviewed_by;
        $newRecord->reviewed_approved_by = $request->reviewed_approved_by;

        if (!empty($newRecord->birthdate)) {
            $newRecord->age = (int)\Carbon\Carbon::parse($newRecord->birthdate)->age;
        }

        $newRecord->save();

        // Clone family composition (or use edited versions if unlocked)
        if ($request->has('unlock_edit') && $request->unlock_edit == '1' && $request->has('family')) {
            foreach ($request->family as $f) {
                if (!empty($f['first_name']) || !empty($f['last_name'])) {
                    if (isset($f['monthly_income'])) {
                        $f['monthly_income'] = ($f['monthly_income'] !== null && $f['monthly_income'] !== '') ? str_replace(',', '', $f['monthly_income']) : null;
                    }
                    if (!empty($f['birth_date'])) {
                        $f['birth_date'] = \Carbon\Carbon::parse($f['birth_date'])->format('Y-m-d');
                    }
                    $newRecord->familyCompositions()->create($f);
                }
            }
        } else {
            foreach ($existing->familyCompositions as $fc) {
                $newFc = $fc->replicate();
                $newFc->aics_id = $newRecord->aics_id;
                $newFc->save();
            }
        }

        return redirect()->route('aics.show', $newRecord->aics_id)->with('success', 'New AICS Application created successfully.');
    }

    public function show($id)
    {
        $record = Aics::active()->with('familyCompositions')->findOrFail($id);
        
        // Fetch history of applications for this client
        $history = Aics::active()
            ->where('client_last_name', $record->client_last_name)
            ->where('client_first_name', $record->client_first_name)
            ->where('birthdate', $record->birthdate)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('aics.show', compact('record', 'history'));
    }

    public function process($id)
    {
        $record = Aics::active()->findOrFail($id);
        return view('aics.process', compact('record'));
    }

    public function viewForm($id)
    {
        $record = Aics::active()->with('familyCompositions')->findOrFail($id);
        return view('aics.view-form', compact('record'));
    }

    public function updateStatus(Request $request, $id)
    {
        $record = Aics::active()->findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:Pending,Under Review,Approved,Released,Rejected,Cancelled',
            'amount' => 'nullable|numeric|min:0.01',
        ]);

        if (in_array($validated['status'], ['Approved', 'Released'])) {
            $record->date_granted = now()->toDateString();
            $record->amount = $validated['amount'] ?? $record->amount;
        }

        $record->status = $validated['status'];
        $record->save();

        return redirect()->route('aics.show', $record->aics_id)->with('success', "AICS Application status updated to {$validated['status']}.");
    }

    public function edit($id)
    {
        $record = Aics::active()->findOrFail($id);
        return view('aics.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $record = Aics::active()->findOrFail($id);
        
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
            'beneficiary_dob' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The beneficiary date of birth must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date' => [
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
                        $fail('The intake date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'date_granted' => [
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
                        $fail('The date granted must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'family.*.birth_date' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birth date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
        ]);
        
        $data = $request->except(['_token', '_method', 'family']);
        
        // Clean decimal values
        if (isset($data['estimated_monthly_income'])) {
            $val = $data['estimated_monthly_income'];
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $data['estimated_monthly_income'] = $val;
        }
        if (isset($data['amount_requested'])) {
            $val = $data['amount_requested'];
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $data['amount_requested'] = $val;
        }
        
        if (!empty($data['birthdate'])) { 
            $data['age'] = (int)\Carbon\Carbon::parse($data['birthdate'])->age; 
        }

        // Map PSGC location names
        if (!empty($data['region_name'])) $data['region'] = $data['region_name'];
        if (!empty($data['province_name'])) $data['province'] = $data['province_name'];
        if (!empty($data['municipality_name'])) $data['municipality'] = $data['municipality_name'];
        if (!empty($data['barangay_name'])) $data['barangay'] = $data['barangay_name'];

        // Map Civil Status
        if (!empty($data['civil_status']) && $data['civil_status'] === 'Other' && !empty($data['civil_status_specify'])) {
            $data['civil_status'] = $data['civil_status_specify'];
        }

        if (isset($data['amount_requested'])) {
            $data['amount'] = $data['amount_requested'];
        }

        $record->update($data);

        // Update Family Composition
        if ($request->has('family')) {
            $record->familyCompositions()->delete();
            foreach ($request->family as $f) {
                if (!empty($f['first_name']) || !empty($f['last_name'])) {
                    if (isset($f['monthly_income'])) {
                        $f['monthly_income'] = ($f['monthly_income'] !== null && $f['monthly_income'] !== '') ? str_replace(',', '', $f['monthly_income']) : null;
                    }
                    if (!empty($f['birth_date'])) {
                        $f['birth_date'] = \Carbon\Carbon::parse($f['birth_date'])->format('Y-m-d');
                    }
                    $record->familyCompositions()->create($f);
                }
            }
        }

        return redirect()->route('aics.show', $record->aics_id)->with('success', 'AICS Intake successfully updated.');
    }

    public function destroy($id)
    {
        Aics::active()->findOrFail($id)->update(['is_deleted' => true]);
        return redirect()->route('aics.index')->with('success', 'AICS record deleted.');
    }

    public function fixAmount(Request $request, $id)
    {
        // Admin-only: correct released amount from logbook
        if (strtolower(auth()->user()->role) !== 'admin') {
            return back()->with('error', 'Only admins can correct released amounts.');
        }

        $record = Aics::active()->findOrFail($id);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $record->amount = $validated['amount'];
        $record->save();

        return redirect()->route('aics.logbook')->with('success', "Released amount for {$record->client_full_name} corrected to ₱" . number_format($validated['amount'], 2) . ".");
    }
}
