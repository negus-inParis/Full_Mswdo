<?php

namespace App\Http\Controllers;

use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\FacedAssistance;
use Illuminate\Http\Request;
use App\Models\EvacuationSite;
use Illuminate\Support\Facades\DB;

class FacedController extends Controller
{
    public function index(Request $request)
    {
        $query = Faced::active()
            ->withCount(['members', 'aics', 'seniors', 'soloParents', 'eccd', 'pwd']);

        // Robust, optimized, index-friendly search
        if ($request->filled('search')) {
            $search = trim($request->search);
            $terms = array_filter(explode(' ', $search));
            if (count($terms) > 0) {
                $query->where(function ($q) use ($terms) {
                    foreach ($terms as $term) {
                        $q->where(function ($sub) use ($term) {
                            $termEscaped = $term . '%';
                            $sub->where('last_name', 'like', $termEscaped)
                                ->orWhere('first_name', 'like', $termEscaped)
                                ->orWhere('middle_name', 'like', $termEscaped);
                            
                            if (is_numeric($term)) {
                                $sub->orWhere('family_id', $term)
                                    ->orWhere('family_id', 'like', $termEscaped);
                            }
                        });
                    }
                });
            }
        }

        if ($request->filled('barangay')) {
            $query->where('barangay', $request->barangay);
        }

        // Apply Sorting
        $sort = $request->input('sort', 'id_asc');
        switch ($sort) {
            case 'id_desc':
                $query->orderBy('family_id', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('last_name', 'asc')->orderBy('first_name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('last_name', 'desc')->orderBy('first_name', 'desc');
                break;
            case 'barangay_asc':
                $query->orderBy('barangay', 'asc')->orderBy('last_name', 'asc');
                break;
            case 'barangay_desc':
                $query->orderBy('barangay', 'desc')->orderBy('last_name', 'asc');
                break;
            case 'members_asc':
                $query->orderBy('members_count', 'asc')->orderBy('family_id', 'asc');
                break;
            case 'members_desc':
                $query->orderBy('members_count', 'desc')->orderBy('family_id', 'asc');
                break;
            case 'income_asc':
                $query->orderBy('monthly_income', 'asc')->orderBy('family_id', 'asc');
                break;
            case 'income_desc':
                $query->orderBy('monthly_income', 'desc')->orderBy('family_id', 'asc');
                break;
            case 'id_asc':
            default:
                $query->orderBy('family_id', 'asc');
                break;
        }

        $families = $query->paginate(15);

        // Build a fast program-count lookup for each family on this page
        $programCounts = [];
        foreach ($families as $f) {
            $programCounts[$f->family_id] = [
                'aics'   => $f->aics_count,
                'senior' => $f->seniors_count,
                'solo'   => $f->solo_parents_count,
                'eccd'   => $f->eccd_count,
                'pwd'    => $f->pwd_count,
            ];
        }

        // Map data for Map Mode toggle
        $barangayCounts = Faced::active()
            ->select('barangay', DB::raw('COUNT(*) as total'))
            ->whereNotNull('barangay')
            ->groupBy('barangay')
            ->pluck('total', 'barangay')
            ->toArray();
        $evacuationSites = EvacuationSite::orderBy('name')->get();
        $totalFamilies  = Faced::active()->count();
        $totalBarangays = count($barangayCounts);
        $totalEvacSites = $evacuationSites->count();
        $activeEvacSites = $evacuationSites->where('status', 'Active')->count();

        return view('faced.index', compact(
            'families',
            'programCounts',
            'barangayCounts',
            'evacuationSites',
            'totalFamilies',
            'totalBarangays',
            'totalEvacSites',
            'activeEvacSites'
        ));
    }

    public function create()
    {
        return view('faced.create');
    }

    public function store(Request $request)
    {
        if ($request->has('monthly_income')) {
            $val = $request->monthly_income;
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $request->merge([
                'monthly_income' => $val
            ]);
        }
        $data = $request->validate([
            // Location
            'region'                => 'required|string|max:255',
            'region_code'           => 'nullable|string|max:20',
            'province'              => 'required|string|max:255',
            'province_code'         => 'nullable|string|max:20',
            'district'              => 'required|string|max:255',
            'city_municipality'     => 'required|string|max:255',
            'city_municipality_code'=> 'nullable|string|max:20',
            'barangay'              => 'required|string|max:255',
            'barangay_code'         => 'nullable|string|max:20',
            'evacuation_center'     => 'required|string|max:255',
            // Head of Family (7-20)
            'last_name'             => 'required|string|max:255',
            'first_name'            => 'required|string|max:255',
            'middle_name'           => 'nullable|string|max:255',
            'name_extension'        => 'nullable|string|max:20',
            'birthdate'             => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The Head of Family birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'age'                   => 'nullable|integer',
            'birthplace'            => 'nullable|string|max:255',
            'sex'                   => 'required|string|in:Male,Female',
            'civil_status'          => 'required|string|max:50',
            'mothers_maiden_name'   => 'nullable|string|max:255',
            'religion'              => 'nullable|string|max:255',
            'occupation'            => 'nullable|string|max:255',
            'monthly_income'        => 'nullable|numeric',
            'id_card_type'          => 'nullable|string|max:255',
            'id_card_number'        => 'nullable|string|max:255',
            // Contact (21-22)
            'contact_primary'       => 'nullable|string|max:255',
            'contact_secondary'     => 'nullable|string|max:255',
            // #23 Permanent Address
            'perm_house_block_lot'  => 'nullable|string|max:255',
            'perm_street'           => 'nullable|string|max:255',
            'perm_subdivision'      => 'nullable|string|max:255',
            'perm_barangay'         => 'nullable|string|max:255',
            'perm_city_municipality'=> 'nullable|string|max:255',
            'perm_province'         => 'nullable|string|max:255',
            'perm_zipcode'          => 'nullable|string|max:10',
            // #24 Others
            'is_4ps_beneficiary'    => 'nullable',
            'is_ip'                 => 'nullable',
            'ip_ethnicity'          => 'nullable|string|max:255',
            // #26 Vulnerable Family Members
            'vuln_older_persons'    => 'nullable|integer|min:0',
            'vuln_pregnant_women'   => 'nullable|integer|min:0',
            'vuln_lactating_women'  => 'nullable|integer|min:0',
            'vuln_pwds_medical'     => 'nullable|integer|min:0',
            // #27 House Ownership
            'house_ownership'       => 'nullable|string|in:Owner,Renter,Sharer',
            // #28 Shelter Damage
            'shelter_damage'        => 'nullable|string|in:Partially Damaged,Totally Damaged',
            // Meta
            'remarks'               => 'nullable|string',
            'members'                       => 'nullable|array',
            'members.*.birthdate'           => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'assistance'                    => 'nullable|array',
            'assistance.*.date'             => [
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
                        $fail('The assistance date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'assistance.*.receiving_member' => 'nullable|string|max:255',
            'assistance.*.disaster_name'    => 'nullable|string|max:255',
            'assistance.*.description'      => 'nullable|string|max:255',
            'assistance.*.unit'             => 'nullable|string|max:100',
            'assistance.*.quantity'         => 'nullable|integer',
            'assistance.*.cost'             => 'nullable|string',
            'assistance.*.provider'         => 'nullable|string|max:255',
        ]);

        // Cast checkbox values
        $data['is_4ps_beneficiary'] = $request->has('is_4ps_beneficiary');
        $data['is_ip'] = $request->has('is_ip');
        if (!$data['is_ip']) $data['ip_ethnicity'] = null;

        // Convert MM/DD/YYYY birthdate to a proper date for storage
        if (!empty($data['birthdate'])) {
            $parts = explode('/', $data['birthdate']);
            if (count($parts) === 3 && strlen($parts[2]) === 4) {
                $data['birthdate'] = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
                if (empty($data['age'])) {
                    $data['age'] = (int)\Carbon\Carbon::parse($data['birthdate'])->age;
                }
            }
        }

        $family = Faced::create($data);

        // Save family members from repeater
        if (is_array($request->input('members'))) {
            foreach ($request->input('members') as $m) {
                if (empty($m['first_name']) && empty($m['last_name'])) continue;

                $memberBirthdate = null;
                $memberAge = null;
                if (!empty($m['birthdate'])) {
                    $mp = explode('/', $m['birthdate']);
                    if (count($mp) === 3 && strlen($mp[2]) === 4) {
                        $memberBirthdate = $mp[2] . '-' . $mp[0] . '-' . $mp[1];
                        $memberAge = (int)\Carbon\Carbon::parse($memberBirthdate)->age;
                    }
                }

                $memberData = [
                    'family_id'      => $family->family_id,
                    'last_name'      => $m['last_name'] ?? '',
                    'first_name'     => $m['first_name'] ?? '',
                    'middle_name'    => $m['middle_name'] ?? null,
                    'suffix'         => $m['suffix'] ?? null,
                    'relationship'   => $m['relationship'] ?? null,
                    'birthdate'      => $memberBirthdate,
                    'age'            => $memberAge !== null ? (int)$memberAge : ((isset($m['age']) && $m['age'] !== '') ? (int)$m['age'] : null),
                    'sex'            => $m['sex'] ?? null,
                    'civil_status'   => $m['civil_status'] ?? null,
                    'education'      => $m['education'] ?? null,
                    'occupation'     => $m['occupation'] ?? null,
                    'monthly_income' => (isset($m['monthly_income']) && $m['monthly_income'] !== '') ? (float)str_replace(',', '', $m['monthly_income']) : null,
                    'remarks'        => $m['remarks'] ?? null,
                ];
                FacedMember::create($memberData);
            }
        }

        // Save assistance records from repeater
        if (is_array($request->input('assistance'))) {
            foreach ($request->input('assistance') as $ast) {
                if (empty($ast['date']) && empty($ast['receiving_member']) && empty($ast['description'])) continue;

                $astDate = null;
                if (!empty($ast['date'])) {
                    $ap = explode('/', $ast['date']);
                    if (count($ap) === 3 && strlen($ap[2]) === 4) {
                        $astDate = $ap[2] . '-' . $ap[0] . '-' . $ap[1];
                    }
                }

                FacedAssistance::create([
                    'family_id'        => $family->family_id,
                    'date'             => $astDate,
                    'receiving_member' => $ast['receiving_member'] ?? null,
                    'disaster_name'    => $ast['disaster_name'] ?? null,
                    'description'      => $ast['description'] ?? null,
                    'unit'             => $ast['unit'] ?? null,
                    'quantity'         => isset($ast['quantity']) && $ast['quantity'] !== '' ? (int)$ast['quantity'] : null,
                    'cost'             => isset($ast['cost']) && $ast['cost'] !== '' ? (float)str_replace(',', '', $ast['cost']) : null,
                    'provider'         => $ast['provider'] ?? null,
                    'source'           => $ast['provider'] ?? null,
                ]);
            }
        }

        return redirect()->route('faced.show', $family->family_id)->with('success', 'Family card created successfully.');
    }

    public function show($id)
    {
        $family = Faced::active()->with(['members', 'assistance', 'aics', 'seniors', 'soloParents', 'eccd', 'pwd', 'programBeneficiaries.program', 'programBeneficiaries.member'])->findOrFail($id);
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
        if ($request->has('monthly_income')) {
            $val = $request->monthly_income;
            if ($val !== null && $val !== '') {
                $val = str_replace(',', '', $val);
            } else {
                $val = null;
            }
            $request->merge([
                'monthly_income' => $val
            ]);
        }
        $data = $request->validate([
            // Location (1-6)
            'region'                => 'required|string|max:255',
            'region_code'           => 'nullable|string|max:20',
            'province'              => 'required|string|max:255',
            'province_code'         => 'nullable|string|max:20',
            'district'              => 'required|string|max:255',
            'city_municipality'     => 'required|string|max:255',
            'city_municipality_code'=> 'nullable|string|max:20',
            'barangay'              => 'required|string|max:255',
            'barangay_code'         => 'nullable|string|max:20',
            'evacuation_center'     => 'required|string|max:255',
            // Head of Family (7-20)
            'last_name'             => 'required|string|max:255',
            'first_name'            => 'required|string|max:255',
            'middle_name'           => 'nullable|string|max:255',
            'name_extension'        => 'nullable|string|max:20',
            'birthdate'             => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The Head of Family birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'age'                   => 'nullable|integer',
            'birthplace'            => 'nullable|string|max:255',
            'sex'                   => 'required|string|in:Male,Female',
            'civil_status'          => 'required|string|max:50',
            'mothers_maiden_name'   => 'nullable|string|max:255',
            'religion'              => 'nullable|string|max:255',
            'occupation'            => 'nullable|string|max:255',
            'monthly_income'        => 'nullable|numeric',
            'id_card_type'          => 'nullable|string|max:255',
            'id_card_number'        => 'nullable|string|max:255',
            // Contact (21-22)
            'contact_primary'       => 'nullable|string|max:255',
            'contact_secondary'     => 'nullable|string|max:255',
            // #23 Permanent Address
            'perm_house_block_lot'  => 'nullable|string|max:255',
            'perm_street'           => 'nullable|string|max:255',
            'perm_subdivision'      => 'nullable|string|max:255',
            'perm_barangay'         => 'nullable|string|max:255',
            'perm_city_municipality'=> 'nullable|string|max:255',
            'perm_province'         => 'nullable|string|max:255',
            'perm_zipcode'          => 'nullable|string|max:10',
            // #24 Others
            'is_4ps_beneficiary'    => 'nullable',
            'is_ip'                 => 'nullable',
            'ip_ethnicity'          => 'nullable|string|max:255',
            // #26 Vulnerable Family Members
            'vuln_older_persons'    => 'nullable|integer|min:0',
            'vuln_pregnant_women'   => 'nullable|integer|min:0',
            'vuln_lactating_women'  => 'nullable|integer|min:0',
            'vuln_pwds_medical'     => 'nullable|integer|min:0',
            // #27 House Ownership
            'house_ownership'       => 'nullable|string|in:Owner,Renter,Sharer',
            // #28 Shelter Damage
            'shelter_damage'        => 'nullable|string|in:Partially Damaged,Totally Damaged',
            // Meta
            'remarks'               => 'nullable|string',
            'members'                       => 'nullable|array',
            'members.*.birthdate'           => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 3 || strlen($parts[2]) !== 4 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
                        $fail('The family member birthdate must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'assistance'                    => 'nullable|array',
            'assistance.*.date'             => [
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
                        $fail('The assistance date must be a valid date in MM/DD/YYYY format.');
                    }
                }
            ],
            'assistance.*.receiving_member' => 'nullable|string|max:255',
            'assistance.*.disaster_name'    => 'nullable|string|max:255',
            'assistance.*.description'      => 'nullable|string|max:255',
            'assistance.*.unit'             => 'nullable|string|max:100',
            'assistance.*.quantity'         => 'nullable|integer',
            'assistance.*.cost'             => 'nullable|string',
            'assistance.*.provider'         => 'nullable|string|max:255',
        ]);

        // Cast checkbox values
        $data['is_4ps_beneficiary'] = $request->has('is_4ps_beneficiary');
        $data['is_ip'] = $request->has('is_ip');
        if (!$data['is_ip']) $data['ip_ethnicity'] = null;

        // Convert MM/DD/YYYY birthdate to a proper date for storage
        if (!empty($data['birthdate'])) {
            $parts = explode('/', $data['birthdate']);
            if (count($parts) === 3 && strlen($parts[2]) === 4) {
                $data['birthdate'] = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
                if (empty($data['age'])) {
                    $data['age'] = (int)\Carbon\Carbon::parse($data['birthdate'])->age;
                }
            }
        }

        $family->update($data);

        // Sync family members
        $family->members()->delete();
        if (is_array($request->input('members'))) {
            foreach ($request->input('members') as $m) {
                if (empty($m['first_name']) && empty($m['last_name'])) continue;

                $memberBirthdate = null;
                $memberAge = null;
                if (!empty($m['birthdate'])) {
                    $mp = explode('/', $m['birthdate']);
                    if (count($mp) === 3 && strlen($mp[2]) === 4) {
                        $memberBirthdate = $mp[2] . '-' . $mp[0] . '-' . $mp[1];
                        $memberAge = (int)\Carbon\Carbon::parse($memberBirthdate)->age;
                    }
                }

                $memberData = [
                    'family_id'      => $family->family_id,
                    'last_name'      => $m['last_name'] ?? '',
                    'first_name'     => $m['first_name'] ?? '',
                    'middle_name'    => $m['middle_name'] ?? null,
                    'suffix'         => $m['suffix'] ?? null,
                    'relationship'   => $m['relationship'] ?? null,
                    'birthdate'      => $memberBirthdate,
                    'age'            => $memberAge !== null ? (int)$memberAge : ((isset($m['age']) && $m['age'] !== '') ? (int)$m['age'] : null),
                    'sex'            => $m['sex'] ?? null,
                    'civil_status'   => $m['civil_status'] ?? null,
                    'education'      => $m['education'] ?? null,
                    'occupation'     => $m['occupation'] ?? null,
                    'monthly_income' => (isset($m['monthly_income']) && $m['monthly_income'] !== '') ? (float)str_replace(',', '', $m['monthly_income']) : null,
                    'remarks'        => $m['remarks'] ?? null,
                ];
                FacedMember::create($memberData);
            }
        }

        // Sync assistance records
        $family->assistance()->delete();
        if (is_array($request->input('assistance'))) {
            foreach ($request->input('assistance') as $ast) {
                if (empty($ast['date']) && empty($ast['receiving_member']) && empty($ast['description'])) continue;

                $astDate = null;
                if (!empty($ast['date'])) {
                    $ap = explode('/', $ast['date']);
                    if (count($ap) === 3 && strlen($ap[2]) === 4) {
                        $astDate = $ap[2] . '-' . $ap[0] . '-' . $ap[1];
                    } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $ast['date'])) {
                        $astDate = $ast['date'];
                    }
                }

                FacedAssistance::create([
                    'family_id'        => $family->family_id,
                    'date'             => $astDate,
                    'receiving_member' => $ast['receiving_member'] ?? null,
                    'disaster_name'    => $ast['disaster_name'] ?? null,
                    'description'      => $ast['description'] ?? null,
                    'unit'             => $ast['unit'] ?? null,
                    'quantity'         => isset($ast['quantity']) && $ast['quantity'] !== '' ? (int)$ast['quantity'] : null,
                    'cost'             => isset($ast['cost']) && $ast['cost'] !== '' ? (float)str_replace(',', '', $ast['cost']) : null,
                    'provider'         => $ast['provider'] ?? null,
                    'source'           => $ast['provider'] ?? null,
                ]);
            }
        }

        return redirect()->route('faced.show', $id)->with('success', 'Family record updated.');
    }

    public function destroy($id)
    {
        $family = Faced::active()->findOrFail($id);
        $family->update(['is_deleted' => true]);
        return redirect()->route('faced.index')->with('success', 'Family record deleted.');
    }
}
