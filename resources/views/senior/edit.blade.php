@extends('layouts.app')
@section('title', 'Edit OSCA Registration')
@push('styles')
@include('senior._form_styles')
<style>
.status-box { background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 2px solid #fde68a; padding: 24px; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 10px 15px -3px rgba(251,191,36,.2); }
</style>
@endpush

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <button type="button" onclick="handleBack()" class="btn btn-outline" style="border-radius:50%;width:50px;height:50px;display:flex;align-items:center;justify-content:center;font-size:20px;background:#fff;box-shadow:0 2px 4px rgba(0,0,0,.05);padding:0;" title="Back"><i class="fas fa-arrow-left"></i></button>
    <div id="themeIcon" class="page-header-icon" style="width:64px;height:64px;display:flex;align-items:center;justify-content:center;border-radius:16px;background-color:var(--sc-primary);color:#fff;box-shadow:0 4px 15px var(--sc-shadow);transition:all .4s ease;">
        <i class="fas fa-edit" style="font-size:28px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:28px;font-weight:800;color:var(--text-primary);letter-spacing:-.5px;line-height:1.2;">Edit Senior Citizen Record</h2>
        <p style="margin:0;font-size:16px;font-weight:600;color:var(--text-secondary);opacity:.8;">OSCA Form No. 1 — {{ $record->full_name }}</p>
    </div>
</div>
@endsection

@section('content')
<!-- Discard Modal -->
<div class="validation-overlay" id="discardModal">
    <div class="validation-box">
        <h3 style="color:#ef4444;"><i class="fas fa-exclamation-triangle"></i> Unsaved Changes</h3>
        <p style="color:#64748b;">You have unsaved changes. Are you sure you want to discard them?</p>
        <div style="display:flex;gap:12px;justify-content:center;">
            <button onclick="closeDiscardModal()" style="padding:10px 24px;border-radius:8px;border:2px solid #e2e8f0;background:#f8fafc;font-weight:600;cursor:pointer;color:#475569;">Keep Editing</button>
            <button onclick="confirmDiscard()" style="padding:10px 24px;border-radius:8px;border:none;background:#ef4444;color:#fff;font-weight:700;cursor:pointer;">Discard</button>
        </div>
    </div>
</div>

<form id="seniorForm" method="POST" action="{{ route('senior.update', $record->senior_id) }}" novalidate>
    @csrf @method('PUT')
    <input type="hidden" name="height" id="hiddenHeight" value="{{ old('height', $record->height) }}">
    <input type="hidden" name="weight" id="hiddenWeight" value="{{ old('weight', $record->weight) }}">
    <input type="hidden" name="address" id="fullAddress" value="{{ $record->address }}">

    <!-- Vital Status Declaration -->
    <div class="status-box">
        <div>
            <h3 style="font-family:'Sora',sans-serif;font-size:20px;font-weight:800;color:#b45309;margin:0 0 4px;"><i class="fas fa-heartbeat"></i> Vital Status Declaration</h3>
            <p style="font-size:14px;color:#92400e;margin:0;font-weight:500;">Setting status to DECEASED will move this record to the trash with a 30-day countdown.</p>
        </div>
        <div style="width:280px;">
            <select name="status" class="form-control" style="font-weight:800;font-size:16px;border-width:3px;border-color:#fcd34d;padding:10px;height:auto;">
                <option value="ALIVE" {{ $record->status == 'ALIVE' ? 'selected' : '' }}>🟢 ALIVE</option>
                <option value="DECEASED" {{ $record->status == 'DECEASED' ? 'selected' : '' }}>⚫ DECEASED</option>
                <option value="MISSING" {{ $record->status == 'MISSING' ? 'selected' : '' }}>🟠 MISSING</option>
            </select>
        </div>
    </div>

    <!-- Section: Application Details -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-clipboard-list"></i> Application Details</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label>OSCA ID</label>
                    <input type="text" class="form-control" value="{{ $record->osca_id ?? '—' }}" readonly style="background:#f1f5f9;font-weight:700;color:var(--sc-dark);">
                </div>
                <div class="form-group">
                    <label>Date of Registration <span class="text-danger">*</span></label>
                    <input type="text" name="date_of_registration" id="dateRegInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" value="{{ old('date_of_registration', $record->date_of_registration?->format('m/d/Y')) }}">
                </div>
                <div class="form-group">
                    <label>Contact No.</label>
                    <input type="text" name="contact" class="form-control" placeholder="09XX-XXX-XXXX" value="{{ old('contact', $record->contact) }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Personal Information -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user"></i> Personal Information</div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="last_name" class="form-control" required value="{{ old('last_name', $record->last_name) }}"></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="first_name" class="form-control" required value="{{ old('first_name', $record->first_name) }}"></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $record->middle_name) }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" placeholder="Jr., Sr." value="{{ old('suffix', $record->suffix) }}"></div>
            </div>
            <div class="form-grid-4">
                <div class="form-group">
                    <label>Date of Birth <span class="text-danger">*</span></label>
                    <input type="text" name="birthdate" id="birthdateInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calculateAge()" value="{{ old('birthdate', $record->birthdate?->format('m/d/Y')) }}">
                </div>
                <div class="form-group">
                    <label>Age</label>
                    <input type="number" name="age" id="ageInput" class="form-control" readonly style="background:#f1f5f9;cursor:not-allowed;" value="{{ old('age', $record->age) }}">
                </div>
                <div class="form-group">
                    <label>Sex <span class="text-danger">*</span></label>
                    <select name="sex" id="sexSelect" class="form-control" required onchange="changeTheme(this.value)">
                        <option value="">Select</option>
                        <option value="Male" {{ old('sex', $record->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('sex', $record->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Civil Status <span class="text-danger">*</span></label>
                    <select name="civil_status" class="form-control" required>
                        <option value="">Select</option>
                        @foreach(['Single','Married','Widowed','Divorced','Separated'] as $cs)
                            <option value="{{ $cs }}" {{ old('civil_status', $record->civil_status) == $cs ? 'selected' : '' }}>{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @php
                $hVal=''; $hUnit='CM';
                if($record->height && preg_match('/([\d\.]+)\s*([a-zA-Z]+)/', $record->height, $m)) { $hVal=$m[1]; $hUnit=strtoupper($m[2]); } elseif($record->height) { $hVal=$record->height; }
                $wVal=''; $wUnit='KG';
                if($record->weight && preg_match('/([\d\.]+)\s*([a-zA-Z]+)/', $record->weight, $m)) { $wVal=$m[1]; $wUnit=strtoupper($m[2]); } elseif($record->weight) { $wVal=$record->weight; }
            @endphp
            <div class="form-grid-4">
                <div class="form-group">
                    <label>Height</label>
                    <div style="display:flex;">
                        <input type="number" step="0.01" id="height_val" class="form-control" value="{{ $hVal }}" style="border-radius:8px 0 0 8px;border-right:none;">
                        <select id="height_unit" class="form-control" style="border-radius:0 8px 8px 0;width:75px;padding-left:8px;">
                            <option value="CM" {{ $hUnit=='CM'?'selected':'' }}>CM</option><option value="M" {{ $hUnit=='M'?'selected':'' }}>M</option><option value="FT" {{ $hUnit=='FT'?'selected':'' }}>FT</option><option value="IN" {{ $hUnit=='IN'?'selected':'' }}>IN</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Weight</label>
                    <div style="display:flex;">
                        <input type="number" step="0.01" id="weight_val" class="form-control" value="{{ $wVal }}" style="border-radius:8px 0 0 8px;border-right:none;">
                        <select id="weight_unit" class="form-control" style="border-radius:0 8px 8px 0;width:75px;padding-left:8px;">
                            <option value="KG" {{ $wUnit=='KG'?'selected':'' }}>KG</option><option value="LBS" {{ $wUnit=='LBS'?'selected':'' }}>LBS</option>
                        </select>
                    </div>
                </div>
                <div class="form-group"><label>Citizenship <span class="text-danger">*</span></label><input type="text" name="citizenship" class="form-control" required value="{{ old('citizenship', $record->citizenship) }}"></div>
                <div class="form-group"><label>Place of Birth <span class="text-danger">*</span></label><input type="text" name="place_of_birth" class="form-control" required value="{{ old('place_of_birth', $record->place_of_birth) }}"></div>
            </div>
        </div>
    </div>

    <!-- Section: Address -->
    @php $purok = explode(', ', $record->address ?? '')[0] ?? ''; @endphp
    <div class="section-card">
        <div class="section-header"><i class="fas fa-map-marker-alt"></i> Present Address <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Region <span class="text-danger">*</span></label><select id="regionSelect" class="form-control" required></select><input type="hidden" id="regionName" name="region_name" value=""></div>
                <div class="form-group"><label>Province <span class="text-danger">*</span></label><select id="provinceSelect" class="form-control" required></select><input type="hidden" id="provinceName" name="province_name" value=""></div>
                <div class="form-group"><label>Municipality <span class="text-danger">*</span></label><select id="citySelect" class="form-control" required></select><input type="hidden" id="cityName" name="municipality_name" value=""></div>
                <div class="form-group"><label>Barangay <span class="text-danger">*</span></label><select id="barangaySelect" class="form-control" required></select><input type="hidden" id="barangayName" name="barangay" value="{{ $record->barangay }}"></div>
            </div>
            <div class="form-group" style="margin-top:4px;"><label>Purok / Sitio <span class="text-danger">*</span></label><input type="text" name="purok" class="form-control" required value="{{ $purok }}"></div>
        </div>
    </div>

    <!-- Section: Education & Employment -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-graduation-cap"></i> Education & Employment</div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Educational Attainment</label><input type="text" name="educational_attainment" class="form-control" value="{{ old('educational_attainment', $record->educational_attainment) }}"></div>
                <div class="form-group"><label>Skills</label><input type="text" name="skills" class="form-control" value="{{ old('skills', $record->skills) }}"></div>
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation', $record->occupation) }}"></div>
                <div class="form-group"><label>Annual Income</label><input type="text" name="annual_income" class="form-control" value="{{ old('annual_income', $record->annual_income) }}"></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>TIN</label><input type="text" name="tin" class="form-control" value="{{ old('tin', $record->tin) }}"></div>
            </div>
        </div>
    </div>

    <!-- Section: Spouse -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-heart"></i> Spouse Information</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Name of Spouse</label><input type="text" name="spouse_name" class="form-control" value="{{ old('spouse_name', $record->spouse_name) }}"></div>
                <div class="form-group"><label>Spouse Occupation</label><input type="text" name="spouse_occupation" class="form-control" value="{{ old('spouse_occupation', $record->spouse_occupation) }}"></div>
                <div class="form-group"><label>Spouse Address</label><input type="text" name="spouse_address" class="form-control" value="{{ old('spouse_address', $record->spouse_address) }}"></div>
            </div>
        </div>
    </div>

    <!-- Section: Family Composition -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-users"></i> Family Composition</div>
        <div class="section-body">
            <table class="dynamic-table">
                <thead><tr><th class="col-name">Name</th><th class="col-age">Age</th><th class="col-sex">Sex</th><th class="col-status">Status</th><th class="col-rel">Relationship</th><th class="col-edu">Education</th><th class="col-action"></th></tr></thead>
                <tbody id="familyTable">
                @php $fCount = max(2, $record->familyCompositions->count()); @endphp
                @for($i=0; $i<$fCount; $i++)
                    @php $f = $record->familyCompositions[$i] ?? null; @endphp
                    <tr>
                        <td><input type="text" name="family[{{$i}}][name]" value="{{ $f->name ?? '' }}" placeholder="Full Name"></td>
                        <td><input type="number" name="family[{{$i}}][age]" value="{{ $f->age ?? '' }}"></td>
                        <td><select name="family[{{$i}}][sex]"><option value=""></option><option value="Male" {{ ($f->sex ?? '') == 'Male' || ($f->sex ?? '') == 'M' ? 'selected' : '' }}>Male</option><option value="Female" {{ ($f->sex ?? '') == 'Female' || ($f->sex ?? '') == 'F' ? 'selected' : '' }}>Female</option></select></td>
                        <td><input type="text" name="family[{{$i}}][status]" value="{{ $f->status ?? '' }}"></td>
                        <td><input type="text" name="family[{{$i}}][relationship]" value="{{ $f->relationship ?? '' }}"></td>
                        <td><input type="text" name="family[{{$i}}][education]" value="{{ $f->education ?? '' }}"></td>
                        <td style="text-align:center"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove();markDirty();"><i class="fas fa-times"></i></button></td>
                    </tr>
                @endfor
                </tbody>
            </table>
            <button type="button" class="btn btn-outline btn-sm" onclick="addFamilyRow()" style="margin-top:8px;"><i class="fas fa-plus" style="margin-right:4px;"></i> Add Row</button>
        </div>
    </div>

    <!-- Section: Organizations -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-building"></i> Membership in Organization / Club / Association</div>
        <div class="section-body">
            <table class="dynamic-table">
                <thead><tr><th class="col-org-name">Name of Organization</th><th class="col-org-pos">Position</th><th class="col-org-period">Period of Membership</th><th class="col-action"></th></tr></thead>
                <tbody id="orgTable">
                @php $oCount = max(2, $record->organizations->count()); @endphp
                @for($i=0; $i<$oCount; $i++)
                    @php $o = $record->organizations[$i] ?? null; @endphp
                    <tr>
                        <td><input type="text" name="orgs[{{$i}}][name]" value="{{ $o->name ?? '' }}" placeholder="Organization name"></td>
                        <td><input type="text" name="orgs[{{$i}}][position]" value="{{ $o->position ?? '' }}" placeholder="Position held"></td>
                        <td><input type="text" name="orgs[{{$i}}][period]" value="{{ $o->period ?? '' }}" placeholder="e.g. 2020 - Present"></td>
                        <td style="text-align:center"><button type="button" class="btn-remove-row" onclick="this.closest('tr').remove();markDirty();"><i class="fas fa-times"></i></button></td>
                    </tr>
                @endfor
                </tbody>
            </table>
            <button type="button" class="btn btn-outline btn-sm" onclick="addOrgRow()" style="margin-top:8px;"><i class="fas fa-plus" style="margin-right:4px;"></i> Add Row</button>
        </div>
    </div>

    <!-- Submit -->
    <div style="display:flex;justify-content:center;gap:16px;margin-top:40px;padding-top:24px;border-top:3px solid #e2e8f0;">
        <button type="button" onclick="handleBack()" class="btn btn-outline" style="padding:16px 40px;font-weight:700;border-radius:12px;font-size:16px;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="padding:16px 56px;font-weight:800;border-radius:12px;font-size:18px;background:var(--sc-primary);border-color:var(--sc-dark);box-shadow:0 6px 20px var(--sc-shadow);letter-spacing:.5px;">
            <i class="fas fa-save" style="margin-right:8px;"></i> Save Changes
        </button>
    </div>
</form>
@endsection

@push('scripts')
@include('senior._form_scripts')
@include('partials.psgc_script')
@endpush
