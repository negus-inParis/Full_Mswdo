@extends('layouts.app')
@section('title', 'Edit PWD Record')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <button type="button" onclick="handleBack()" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </button>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background-color: var(--pwd-primary); color: #fff; box-shadow: 0 4px 15px var(--pwd-shadow); transition: all 0.4s ease;">
        <i class="fas fa-edit" style="font-size: 28px;"></i>
    </div>
    <div style="flex: 1;">
        <h2 style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Edit PWD Record</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Modify existing PWD record</p>
    </div>
</div>
@endsection

@push('styles')
<style>
:root { --pwd-primary: #16a34a; --pwd-dark: #15803d; --pwd-light: #f0fdf4; --pwd-shadow: rgba(22,163,74,.25); }
body[data-theme="male"] { --pwd-primary: #3b82f6; --pwd-dark: #1d4ed8; --pwd-light: #eff6ff; --pwd-shadow: rgba(59,130,246,.25); }
body[data-theme="female"] { --pwd-primary: #ec4899; --pwd-dark: #be185d; --pwd-light: #fdf2f8; --pwd-shadow: rgba(236,72,153,.25); }
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
.section-card { border: 2px solid #e2e8f0; border-radius: 14px; margin-bottom: 24px; overflow: hidden; background: #fff; }
.section-header { padding: 14px 20px; font-weight: 800; font-size: 15px; text-transform: uppercase; letter-spacing: .5px; color: #334155; background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 10px; }
.section-header i { color: var(--pwd-primary); }
.section-body { padding: 20px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group { margin-bottom: 12px; }
.form-group label { display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 6px; }
.form-group .form-control { width: 100%; padding: 10px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: border-color .2s; }
.form-group .form-control:focus { border-color: var(--pwd-primary); outline: none; box-shadow: 0 0 0 3px var(--pwd-shadow); }
.text-danger { color: #ef4444; }
.radio-group-badge { display: flex; flex-wrap: wrap; gap: 8px; }
.checkbox-badge { position: relative; }
.checkbox-badge input { position: absolute; opacity: 0; width: 0; height: 0; }
.checkbox-badge label { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px; color: #475569; background: #fff; transition: all .2s; user-select: none; }
.checkbox-badge input:checked + label { border-color: var(--pwd-primary); background: var(--pwd-light); color: var(--pwd-dark); }
.checkbox-badge label:hover { border-color: #94a3b8; background: #f8fafc; }
/* Discard modal — matches ECCD design */
.discard-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.discard-overlay.show { opacity: 1; pointer-events: auto; }
.discard-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 440px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.2); transform: scale(.9); transition: transform .3s ease; }
.discard-overlay.show .discard-box { transform: scale(1); }
.discard-box h3 { color: #f59e0b; margin: 0 0 12px; font-size: 20px; }
.discard-box p { color: #64748b; margin: 0 0 20px; font-size: 14px; }
.discard-box .btn-row { display: flex; gap: 12px; justify-content: center; }
.discard-box .btn-keep { padding: 10px 24px; border-radius: 8px; border: 2px solid var(--pwd-primary); background: var(--pwd-light); font-weight: 700; cursor: pointer; font-size: 14px; color: var(--pwd-dark); transition: all .2s; }
.discard-box .btn-keep:hover { background: var(--pwd-primary); color: #fff; }
.discard-box .btn-discard { padding: 10px 24px; border-radius: 8px; border: none; background: #ef4444; color: #fff; font-weight: 700; cursor: pointer; font-size: 14px; transition: background .2s; }
.discard-box .btn-discard:hover { background: #dc2626; }
</style>
@endpush

@section('content')
{{-- Discard Changes Modal (ECCD-style) --}}
<div class="discard-overlay" id="discardModal">
    <div class="discard-box">
        <h3><i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i> Unsaved Changes</h3>
        <p>You have unsaved changes. Are you sure you want to leave? Your changes will be lost.</p>
        <div class="btn-row">
            <button class="btn-keep" onclick="closeDiscardModal()"><i class="fas fa-edit"></i> Keep Editing</button>
            <button class="btn-discard" onclick="confirmDiscard()"><i class="fas fa-trash"></i> Discard</button>
        </div>
    </div>
</div>

@php
    $r = $record;
    $dateF = fn($field) => $r->$field ? \Carbon\Carbon::parse($r->$field)->format('m/d/Y') : '';
@endphp

{{-- Set theme based on sex --}}
@if($r->sex === 'Male')
    <script>document.body.setAttribute('data-theme', 'male');</script>
@elseif($r->sex === 'Female')
    <script>document.body.setAttribute('data-theme', 'female');</script>
@endif

<form id="editForm" method="POST" action="{{ route('pwd.update', $r->pwd_id) }}">
    @csrf
    @method('PUT')

    <!-- Application Details -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-id-card"></i> Application Details</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Application Type</label><input type="text" class="form-control" value="{{ $r->application_type }}" readonly style="background:#f1f5f9; font-weight:700;"></div>
                <div class="form-group"><label>PWD Number <span class="text-danger">*</span></label><input type="text" name="pwd_id_no" class="form-control" value="{{ $r->pwd_id_no }}" required></div>
                <div class="form-group"><label>Date Applied <span class="text-danger">*</span></label><input type="text" name="date_applied" class="form-control" value="{{ $dateF('date_applied') }}" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></div>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user"></i> Personal Information</div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="last_name" class="form-control" value="{{ $r->last_name }}" required></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="first_name" class="form-control" value="{{ $r->first_name }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ $r->middle_name }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" value="{{ $r->suffix }}"></div>
            </div>
            <div class="form-grid-3">
                <div class="form-group"><label>Date of Birth <span class="text-danger">*</span></label><input type="text" name="birthdate" class="form-control" value="{{ $dateF('birthdate') }}" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></div>
                <div class="form-group"><label>Sex <span class="text-danger">*</span></label>
                    <div class="radio-group-badge">
                        <div class="checkbox-badge"><input type="radio" name="sex" id="edit_sex_male" value="Male" required onchange="changeTheme(this.value)" {{ $r->sex === 'Male' ? 'checked' : '' }}><label for="edit_sex_male"><i class="fas fa-mars"></i> Male</label></div>
                        <div class="checkbox-badge"><input type="radio" name="sex" id="edit_sex_female" value="Female" onchange="changeTheme(this.value)" {{ $r->sex === 'Female' ? 'checked' : '' }}><label for="edit_sex_female"><i class="fas fa-venus"></i> Female</label></div>
                    </div>
                </div>
                <div></div>
            </div>
            <div class="form-group"><label>Civil Status <span class="text-danger">*</span></label>
                <div class="radio-group-badge">
                    @foreach(['Single','Separated','Cohabitation (Live-in)','Married','Widow/er'] as $cs)
                        <div class="checkbox-badge"><input type="radio" name="civil_status" id="edit_cs_{{ Str::slug($cs) }}" value="{{ $cs }}" {{ $r->civil_status === $cs ? 'checked' : '' }} {{ $loop->first ? 'required' : '' }}><label for="edit_cs_{{ Str::slug($cs) }}">{{ $cs === 'Cohabitation (Live-in)' ? 'Cohabitation' : $cs }}</label></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Disability & Cause -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-heartbeat"></i> Disability Information</div>
        <div class="section-body">
            @php
                $currentDisabilities = is_array($r->disability_type) ? $r->disability_type : (is_string($r->disability_type) ? array_map('trim', explode(',', $r->disability_type)) : []);
                $disabilityOptions = ['Deaf or Hard of Hearing','Intellectual Disability','Learning Disability','Mental Disability','Physical Disability (Orthopedic)','Psychosocial Disability','Speech and Language Impairment','Visual Disability','Cancer (RA 11215)','Rare Disease (RA 10747)'];
            @endphp
            <div class="form-group" style="margin-bottom:20px;"><label>Disability Type <span style="font-weight:400;font-size:12px;color:#94a3b8;">(select all that apply)</span></label>
                <div class="radio-group-badge" style="gap:10px;">
                    @foreach($disabilityOptions as $dt)
                        <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="edit_dt_{{ Str::slug($dt) }}" value="{{ $dt }}" {{ in_array($dt, $currentDisabilities) ? 'checked' : '' }}><label for="edit_dt_{{ Str::slug($dt) }}">{{ $dt }}</label></div>
                    @endforeach
                </div>
            </div>
            @php
                $currentCauses = is_array($r->cause_disability_category) ? $r->cause_disability_category : (is_string($r->cause_disability_category) ? array_map('trim', explode(',', $r->cause_disability_category)) : []);
                $currentDetails = is_array($r->cause_disability_details) ? $r->cause_disability_details : (is_string($r->cause_disability_details) ? array_map('trim', explode(',', $r->cause_disability_details)) : []);
                
                $specifyVal = $r->cause_disability_specify;
                $congenitalSpecify = '';
                $acquiredSpecify = '';
                if ($specifyVal) {
                    $parts = array_map('trim', explode(';', $specifyVal));
                    if (count($parts) > 1) {
                        $congenitalSpecify = $parts[0];
                        $acquiredSpecify = $parts[1] ?? '';
                    } else {
                        if (in_array('Congenital/Inborn', $currentCauses)) {
                            $congenitalSpecify = $specifyVal;
                        } else {
                            $acquiredSpecify = $specifyVal;
                        }
                    }
                }
            @endphp
            <div class="form-group" style="margin-bottom:16px;"><label>Cause Category <span style="font-weight:400;font-size:12px;color:#94a3b8;">(select one or both)</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_category[]" id="edit_cdc_congenital" value="Congenital/Inborn" {{ in_array('Congenital/Inborn', $currentCauses) ? 'checked' : '' }} onchange="toggleEditCausePanel()"><label for="edit_cdc_congenital"><i class="fas fa-baby"></i> Congenital / Inborn</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_category[]" id="edit_cdc_acquired" value="Acquired" {{ in_array('Acquired', $currentCauses) ? 'checked' : '' }} onchange="toggleEditCausePanel()"><label for="edit_cdc_acquired"><i class="fas fa-procedures"></i> Acquired</label></div>
                </div>
            </div>

            <!-- Congenital Panel -->
            <div id="edit_causeCongenital" style="display:{{ in_array('Congenital/Inborn', $currentCauses) ? 'block' : 'none' }}; border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc; margin-bottom: 12px;">
                <p style="font-weight:700; font-size:13px; color:#475569; margin:0 0 10px;"><i class="fas fa-baby" style="color:var(--pwd-primary)"></i> Congenital / Inborn — Select applicable:</p>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_autism" value="Autism" {{ in_array('Autism', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_autism">Autism</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_adhd" value="ADHD" {{ in_array('ADHD', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_adhd">ADHD</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_cp_c" value="Cerebral Palsy" {{ in_array('Cerebral Palsy', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_cp_c">Cerebral Palsy</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_down" value="Down Syndrome" {{ in_array('Down Syndrome', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_down">Down Syndrome</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_other_c" value="Others" {{ in_array('Others', $currentDetails) ? 'checked' : '' }} onchange="toggleEditSpecify('edit_causeSpecifyC', this.checked)"><label for="edit_cd_other_c">Others</label></div>
                </div>
                <div id="edit_causeSpecifyC" style="display:{{ (in_array('Others', $currentDetails) && in_array('Congenital/Inborn', $currentCauses)) ? 'block' : 'none' }}; margin-top:10px;">
                    <input type="text" name="cause_congenital_specify" class="form-control" placeholder="Please specify the congenital condition..." value="{{ $congenitalSpecify }}" style="max-width:400px;">
                </div>
            </div>

            <!-- Acquired Panel -->
            <div id="edit_causeAcquired" style="display:{{ in_array('Acquired', $currentCauses) ? 'block' : 'none' }}; border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc; margin-bottom: 12px;">
                <p style="font-weight:700; font-size:13px; color:#475569; margin:0 0 10px;"><i class="fas fa-procedures" style="color:var(--pwd-primary)"></i> Acquired — Select applicable:</p>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_chronic" value="Chronic Illness" {{ in_array('Chronic Illness', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_chronic">Chronic Illness</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_cp_a" value="Cerebral Palsy" {{ in_array('Cerebral Palsy', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_cp_a">Cerebral Palsy</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_injury" value="Injury" {{ in_array('Injury', $currentDetails) ? 'checked' : '' }}><label for="edit_cd_injury">Injury</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="edit_cd_other_a" value="Others" {{ in_array('Others', $currentDetails) ? 'checked' : '' }} onchange="toggleEditSpecify('edit_causeSpecifyA', this.checked)"><label for="edit_cd_other_a">Others</label></div>
                </div>
                <div id="edit_causeSpecifyA" style="display:{{ (in_array('Others', $currentDetails) && in_array('Acquired', $currentCauses)) ? 'block' : 'none' }}; margin-top:10px;">
                    <input type="text" name="cause_acquired_specify" class="form-control" placeholder="Please specify the acquired condition..." value="{{ $acquiredSpecify }}" style="max-width:400px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Address -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-map-marker-alt"></i> Residence Address</div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Region</label><input type="text" name="region" class="form-control" value="{{ $r->region }}"></div>
                <div class="form-group"><label>Province</label><input type="text" name="province" class="form-control" value="{{ $r->province }}"></div>
                <div class="form-group"><label>Municipality</label><input type="text" name="municipality" class="form-control" value="{{ $r->municipality }}"></div>
                <div class="form-group"><label>Barangay</label><input type="text" name="barangay" class="form-control" value="{{ $r->barangay }}"></div>
            </div>
            <div class="form-group" style="margin-top:4px;"><label>House No. & Street</label><input type="text" name="house_street" class="form-control" value="{{ $r->house_street }}"></div>
        </div>
    </div>

    <!-- Contact -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-phone-alt"></i> Contact Details</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Landline No.</label><input type="text" name="landline_no" class="form-control" value="{{ $r->landline_no }}"></div>
                <div class="form-group"><label>Mobile No.</label><input type="text" name="mobile_no" class="form-control" value="{{ $r->mobile_no }}"></div>
                <div class="form-group"><label>E-mail</label><input type="email" name="email" class="form-control" value="{{ $r->email }}"></div>
            </div>
        </div>
    </div>

    <!-- Education -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-graduation-cap"></i> Educational Attainment</div>
        <div class="section-body">
            <div class="form-group"><label>Highest Education Completed</label>
                <div class="radio-group-badge">
                    @foreach(['None','Kindergarten','Elementary','Junior High School','Senior High School','College','Vocational','Post Graduate'] as $edu)
                        <div class="checkbox-badge"><input type="radio" name="education" id="edit_edu_{{ Str::slug($edu) }}" value="{{ $edu }}" {{ $r->education === $edu ? 'checked' : '' }}><label for="edit_edu_{{ Str::slug($edu) }}">{{ $edu }}</label></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Employment -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-briefcase"></i> Employment Information</div>
        <div class="section-body">
            <div class="form-group" style="margin-bottom:16px;"><label>Status of Employment</label>
                <div class="radio-group-badge">
                    @foreach(['Employed','Unemployed','Self-Employed'] as $es)
                        <div class="checkbox-badge"><input type="radio" name="employment_status" id="edit_emp_{{ Str::slug($es) }}" value="{{ $es }}" {{ $r->employment_status === $es ? 'checked' : '' }} onchange="toggleEditEmployment()"><label for="edit_emp_{{ Str::slug($es) }}">{{ $es }}</label></div>
                    @endforeach
                </div>
            </div>
            <div id="editEmploymentDetails" style="display:{{ in_array($r->employment_status, ['Employed','Self-Employed']) ? 'block' : 'none' }}; border:2px solid #e2e8f0; border-radius:10px; padding:16px; background:#f8fafc; margin-bottom:16px;">
                <div class="form-grid">
                    <div class="form-group" style="margin:0"><label>Category of Employment</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="employment_category" id="edit_empcat_gov" value="Government" {{ $r->employment_category === 'Government' ? 'checked' : '' }}><label for="edit_empcat_gov">Government</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_category" id="edit_empcat_priv" value="Private" {{ $r->employment_category === 'Private' ? 'checked' : '' }}><label for="edit_empcat_priv">Private</label></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin:0"><label>Type of Employment</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="edit_emptype_perm" value="Permanent/Regular" {{ $r->employment_type === 'Permanent/Regular' ? 'checked' : '' }}><label for="edit_emptype_perm">Permanent/Regular</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="edit_emptype_seas" value="Seasonal" {{ $r->employment_type === 'Seasonal' ? 'checked' : '' }}><label for="edit_emptype_seas">Seasonal</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="edit_emptype_cas" value="Casual" {{ $r->employment_type === 'Casual' ? 'checked' : '' }}><label for="edit_emptype_cas">Casual</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="edit_emptype_emer" value="Emergency" {{ $r->employment_type === 'Emergency' ? 'checked' : '' }}><label for="edit_emptype_emer">Emergency</label></div>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $occupationOptions = ['Managers','Professionals','Technicians and Associate Professionals','Clerical Support Workers','Service and Sales Workers','Skilled Agricultural, Forestry and Fishery Workers','Craft and Related Trade Workers','Plant and Machine Operators and Assemblers','Elementary Occupations','Armed Forces Occupations','Others'];
            @endphp
            <div class="form-group"><label>Occupation</label>
                <div class="radio-group-badge" style="gap:10px;">
                    @foreach($occupationOptions as $occ)
                        <div class="checkbox-badge"><input type="radio" name="occupation" id="edit_occ_{{ Str::slug($occ) }}" value="{{ $occ }}" {{ $r->occupation === $occ ? 'checked' : '' }}><label for="edit_occ_{{ Str::slug($occ) }}">{{ $occ }}</label></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Organization -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-building"></i> Organization Information</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>Organization Affiliated</label><input type="text" name="organization_affiliated" class="form-control" value="{{ $r->organization_affiliated }}"></div>
                <div class="form-group"><label>Contact Person</label><input type="text" name="org_contact_person" class="form-control" value="{{ $r->org_contact_person }}"></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>Office Address</label><input type="text" name="org_office_address" class="form-control" value="{{ $r->org_office_address }}"></div>
                <div class="form-group"><label>Tel. Nos.</label><input type="text" name="org_tel_no" class="form-control" value="{{ $r->org_tel_no }}"></div>
            </div>
        </div>
    </div>

    <!-- ID References -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-id-badge"></i> ID Reference No.</div>
        <div class="section-body">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr 1fr; gap:16px;">
                <div class="form-group" style="margin:0"><label>SSS No.</label><input type="text" name="sss_no" class="form-control" value="{{ $r->sss_no }}"></div>
                <div class="form-group" style="margin:0"><label>GSIS No.</label><input type="text" name="gsis_no" class="form-control" value="{{ $r->gsis_no }}"></div>
                <div class="form-group" style="margin:0"><label>PAG-IBIG No.</label><input type="text" name="pagibig_no" class="form-control" value="{{ $r->pagibig_no }}"></div>
                <div class="form-group" style="margin:0"><label>PSN No.</label><input type="text" name="psn_no" class="form-control" value="{{ $r->psn_no }}"></div>
                <div class="form-group" style="margin:0"><label>PhilHealth No.</label><input type="text" name="philhealth_no" class="form-control" value="{{ $r->philhealth_no }}"></div>
            </div>
        </div>
    </div>

    <!-- Family Background -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-users"></i> Family Background</div>
        <div class="section-body">
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center; margin-bottom:14px;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Father's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="father_last_name" class="form-control" value="{{ $r->father_last_name }}" placeholder="Last Name">
                    <input type="text" name="father_first_name" class="form-control" value="{{ $r->father_first_name }}" placeholder="First Name">
                    <input type="text" name="father_middle_name" class="form-control" value="{{ $r->father_middle_name }}" placeholder="Middle Name">
                    <input type="text" name="father_contact" class="form-control" value="{{ $r->father_contact }}" placeholder="Contact No.">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center; margin-bottom:14px;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Mother's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="mother_last_name" class="form-control" value="{{ $r->mother_last_name }}" placeholder="Last Name">
                    <input type="text" name="mother_first_name" class="form-control" value="{{ $r->mother_first_name }}" placeholder="First Name">
                    <input type="text" name="mother_middle_name" class="form-control" value="{{ $r->mother_middle_name }}" placeholder="Middle Name">
                    <input type="text" name="mother_contact" class="form-control" value="{{ $r->mother_contact }}" placeholder="Contact No.">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Guardian's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="guardian_last_name" class="form-control" value="{{ $r->guardian_last_name }}" placeholder="Last Name">
                    <input type="text" name="guardian_first_name" class="form-control" value="{{ $r->guardian_first_name }}" placeholder="First Name">
                    <input type="text" name="guardian_middle_name" class="form-control" value="{{ $r->guardian_middle_name }}" placeholder="Middle Name">
                    <input type="text" name="guardian_contact" class="form-control" value="{{ $r->guardian_contact }}" placeholder="Contact No.">
                </div>
            </div>
        </div>
    </div>

    <!-- Accomplished By -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-pen-fancy"></i> Accomplished By</div>
        <div class="section-body">
            <div class="form-group" style="margin-bottom:16px;"><label>Type</label>
                <div class="radio-group-badge">
                    @foreach(['Applicant','Guardian','Representative'] as $at)
                        <div class="checkbox-badge"><input type="radio" name="accomplished_by_type" id="edit_aby_{{ Str::slug($at) }}" value="{{ $at }}" {{ $r->accomplished_by_type === $at ? 'checked' : '' }}><label for="edit_aby_{{ Str::slug($at) }}">{{ $at }}</label></div>
                    @endforeach
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group"><label>Last Name</label><input type="text" name="accomplished_by_last_name" class="form-control" value="{{ $r->accomplished_by_last_name }}"></div>
                <div class="form-group"><label>First Name</label><input type="text" name="accomplished_by_first_name" class="form-control" value="{{ $r->accomplished_by_first_name }}"></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="accomplished_by_middle_name" class="form-control" value="{{ $r->accomplished_by_middle_name }}"></div>
            </div>
        </div>
    </div>

    <!-- Certification & Processing -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user-md"></i> Certification & Processing</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>Certifying Physician</label><input type="text" name="physician_name" class="form-control" value="{{ $r->physician_name }}"></div>
                <div class="form-group"><label>License No.</label><input type="text" name="physician_license_no" class="form-control" value="{{ $r->physician_license_no }}"></div>
            </div>
            <div class="form-grid-3">
                <div class="form-group"><label>Processing Officer</label><input type="text" name="processing_officer" class="form-control" value="{{ $r->processing_officer }}"></div>
                <div class="form-group"><label>Approving Officer</label><input type="text" name="approving_officer" class="form-control" value="{{ $r->approving_officer }}"></div>
                <div class="form-group"><label>Encoder</label><input type="text" name="encoder" class="form-control" value="{{ $r->encoder }}"></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>Reporting Unit</label><input type="text" name="reporting_unit" class="form-control" value="{{ $r->reporting_unit }}"></div>
                <div class="form-group"><label>Control No.</label><input type="text" name="control_no" class="form-control" value="{{ $r->control_no }}"></div>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div style="display: flex; justify-content: center; gap: 16px; margin-top: 40px; padding-top: 24px; border-top: 3px solid #e2e8f0;">
        <button type="button" onclick="handleBack()" class="btn btn-outline" style="padding: 16px 40px; font-weight: 700; border-radius: 12px; font-size: 16px;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="padding: 16px 56px; font-weight: 800; border-radius: 12px; font-size: 18px; background: var(--pwd-primary); border-color: var(--pwd-dark); box-shadow: 0 6px 20px var(--pwd-shadow);">
            <i class="fas fa-save" style="margin-right: 8px;"></i> Save Changes
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
// ========== Smart Dirty Form Tracking (ECCD-style) ==========
// Snapshots the entire form state on load (inputs + radios + checkboxes).
// Only warns if the CURRENT state differs from the original snapshot.
// This means: type something, then erase it → NO warning.
let originalFormState = '';
let pendingHref = null;
let isSubmitting = false;

function changeTheme(sex) {
    if (sex === 'Male') document.body.setAttribute('data-theme', 'male');
    else if (sex === 'Female') document.body.setAttribute('data-theme', 'female');
    else document.body.removeAttribute('data-theme');
    // Double rAF ensures CSS vars are fully recomputed before reading
    requestAnimationFrame(function() { requestAnimationFrame(function() {
        var icon = document.getElementById('themeIcon');
        if(icon) {
            var cs = getComputedStyle(document.body);
            icon.style.backgroundColor = cs.getPropertyValue('--pwd-primary').trim();
            icon.style.boxShadow = '0 4px 15px ' + cs.getPropertyValue('--pwd-shadow').trim();
        }
    }); });
}

function formatDateInput(input) {
    let v = input.value.replace(/\D/g, '');
    if (v.length > 2) v = v.slice(0,2) + '/' + v.slice(2);
    if (v.length > 5) v = v.slice(0,5) + '/' + v.slice(5,9);
    input.value = v;
}

/**
 * Serialize the entire form into a comparable string.
 * Includes both FormData entries AND checked state of radios/checkboxes
 * so that toggling a radio and toggling it back = no diff.
 */
function serializeForm() {
    const form = document.getElementById('editForm');
    if (!form) return '';
    const data = new FormData(form);
    const parts = [];
    for (const [key, value] of data.entries()) {
        if (key === '_token' || key === '_method') continue;
        parts.push(key + '=' + value);
    }
    // Also capture checked radio/checkbox state explicitly
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => {
        parts.push(el.name + ':' + el.checked);
    });
    return parts.sort().join('&');
}

/**
 * Live comparison — returns true ONLY if form state differs from original.
 * If user types something then erases it, this returns false. No false alarms.
 */
function isFormDirty() {
    if (!originalFormState) return false; // not yet initialised
    return serializeForm() !== originalFormState;
}

function handleBack() {
    if (isFormDirty()) {
        pendingHref = '{{ route("pwd.show", $r->pwd_id) }}';
        document.getElementById('discardModal').classList.add('show');
    } else {
        window.location.href = '{{ route("pwd.show", $r->pwd_id) }}';
    }
}

function closeDiscardModal() {
    document.getElementById('discardModal').classList.remove('show');
}

function confirmDiscard() {
    // Reset state so beforeunload doesn't fire
    originalFormState = serializeForm();
    if (pendingHref) window.location.href = pendingHref;
}

// Toggle the employment details panel based on selected employment status radio
function toggleEditEmployment() {
    var employed = document.getElementById('edit_emp_employed');
    var selfEmp = document.getElementById('edit_emp_self-employed');
    var panel = document.getElementById('editEmploymentDetails');
    if ((employed && employed.checked) || (selfEmp && selfEmp.checked)) {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
        // Clear sub-selections when unemployed
        document.querySelectorAll('#editEmploymentDetails input[type=radio]').forEach(function(r) { r.checked = false; });
    }
}

// Toggle the cause of disability sub-panels based on selected cause categories
function toggleEditCausePanel() {
    var congenital = document.getElementById('edit_cdc_congenital');
    var acquired = document.getElementById('edit_cdc_acquired');
    var panelC = document.getElementById('edit_causeCongenital');
    var panelA = document.getElementById('edit_causeAcquired');
    
    var isCongenital = congenital && congenital.checked;
    var isAcquired = acquired && acquired.checked;
    
    if (panelC) panelC.style.display = isCongenital ? 'block' : 'none';
    if (panelA) panelA.style.display = isAcquired ? 'block' : 'none';
    
    if(!isCongenital && panelC) {
        panelC.querySelectorAll('input[type=checkbox]').forEach(c => { c.checked = false; });
        toggleEditSpecify('edit_causeSpecifyC', false);
    }
    if(!isAcquired && panelA) {
        panelA.querySelectorAll('input[type=checkbox]').forEach(c => { c.checked = false; });
        toggleEditSpecify('edit_causeSpecifyA', false);
    }
}

// Show/hide specify input
function toggleEditSpecify(id, show) {
    var el = document.getElementById(id);
    if (!el) return;
    if (show) {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
        var input = el.querySelector('input[type=text]');
        if (input) input.value = '';
    }
}


document.addEventListener('DOMContentLoaded', function() {
    // Set theme based on existing sex radio value
    var sexRadio = document.querySelector('input[name="sex"]:checked');
    if (sexRadio && sexRadio.value) changeTheme(sexRadio.value);

    // Initialize cause panel specify views
    toggleEditCausePanel();

    // Snapshot original form state after data is fully loaded
    setTimeout(function() {
        originalFormState = serializeForm();
    }, 300);

    // Mark as submitting so beforeunload doesn't fire on save
    document.getElementById('editForm').addEventListener('submit', function() {
        isSubmitting = true;
    });

    // Intercept in-page back/link clicks with custom discard modal
    document.querySelectorAll('a.btn-outline, a[title="Back"], button[title="Back"]').forEach(link => {
        link.addEventListener('click', function(e) {
            if (isFormDirty()) {
                e.preventDefault();
                pendingHref = this.href || '{{ route("pwd.show", $r->pwd_id) }}';
                document.getElementById('discardModal').classList.add('show');
            }
        });
    });

    // Custom form validation handling
    let isValidationHandling = false;
    document.getElementById('editForm').addEventListener('invalid', function(e) {
        e.preventDefault(); // Prevent default browser popup

        if (isValidationHandling) return;
        isValidationHandling = true;

        let form = e.target.form || document.getElementById('editForm');
        let invalidFields = form.querySelectorAll('input:invalid, select:invalid, textarea:invalid');
        
        if (invalidFields.length > 0) {
            let firstInvalid = invalidFields[0];
            
            // Scroll to the first invalid element smoothly
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Highlight ALL missing fields
            invalidFields.forEach(field => {
                let target = field;
                // For custom styled radios/checkboxes, highlight their label instead
                if ((field.type === 'radio' || field.type === 'checkbox') && field.nextElementSibling && field.nextElementSibling.tagName === 'LABEL') {
                    target = field.nextElementSibling;
                }
                
                target.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
                target.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
                target.style.borderColor = '#ef4444';
                
                // Remove highlight when user types or selects something
                let clearHighlight = function() {
                    if (field.checkValidity()) {
                        target.style.boxShadow = '';
                        target.style.borderColor = '';
                        field.removeEventListener('input', clearHighlight);
                        field.removeEventListener('change', clearHighlight);
                    }
                };
                field.addEventListener('input', clearHighlight);
                field.addEventListener('change', clearHighlight);
            });

            // Remove existing tooltip if any
            let existingTooltip = document.getElementById('validationTooltip');
            if (existingTooltip) existingTooltip.remove();

            // Create a tooltip that hovers directly above the first missing field
            let tooltipHtml = `
                <div id="validationTooltip" style="position:absolute; background:#ef4444; color:#fff; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:700; z-index:10000; box-shadow:0 4px 15px rgba(239,68,68,0.4); pointer-events:none; opacity:0; transform:translateY(10px); transition:all 0.3s ease;">
                    <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i> Please fill this out
                    <div style="position:absolute; bottom:-4px; left:20px; width:10px; height:10px; background:#ef4444; transform:rotate(45deg); border-radius:2px;"></div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', tooltipHtml);
            
            let tooltip = document.getElementById('validationTooltip');
            let rect = firstInvalid.getBoundingClientRect();
            
            // Position it exactly above the first field
            tooltip.style.top = (rect.top + window.scrollY - 40) + 'px';
            tooltip.style.left = (rect.left + window.scrollX) + 'px';
            
            // Trigger slide-in animation
            requestAnimationFrame(() => {
                tooltip.style.opacity = '1';
                tooltip.style.transform = 'translateY(0)';
            });

            // Auto-dismiss the tooltip
            setTimeout(() => {
                if(tooltip) {
                    tooltip.style.opacity = '0';
                    tooltip.style.transform = 'translateY(-10px)';
                    setTimeout(() => tooltip.remove(), 300);
                }
            }, 3500);
        }

        // Reset the flag after a short delay to allow subsequent validations
        setTimeout(() => { isValidationHandling = false; }, 100);
    }, true); // Use capture phase to catch all invalid events
});

// Catch browser refresh, tab close, browser back button
window.addEventListener('beforeunload', function(e) {
    if (isFormDirty() && !isSubmitting) {
        e.preventDefault();
        e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        return e.returnValue;
    }
});
</script>
@endpush
