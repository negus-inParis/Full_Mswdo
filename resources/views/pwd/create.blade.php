@extends('layouts.app')
@section('title', 'PWD Application Form')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <button type="button" onclick="handleBack()" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back"><i class="fas fa-arrow-left"></i></button>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background-color: var(--pwd-primary); color: #fff; box-shadow: 0 4px 15px var(--pwd-shadow); transition: all 0.4s ease;">
        <i class="fas fa-wheelchair" style="font-size: 28px;"></i>
    </div>
    <div style="flex: 1;">
        <h2 style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">PWD Application Form</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Philippine Registry for Persons with Disabilities v4.0</p>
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
.sub-label { font-size: 12px; color: #94a3b8; font-weight: 500; margin-top: 2px; }
/* Validation Modal */
.validation-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.validation-overlay.show { opacity: 1; pointer-events: auto; }
.validation-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.2); }
.validation-box h3 { color: #dc2626; margin: 0 0 12px; font-size: 20px; }
.validation-box p { color: #64748b; margin: 0 0 20px; font-size: 14px; }
.validation-box button { padding: 10px 28px; border-radius: 8px; border: none; background: var(--pwd-primary); color: #fff; font-weight: 700; cursor: pointer; font-size: 14px; }
</style>
@endpush

@section('content')
<!-- Validation Modal -->
<div class="validation-overlay" id="validationModal">
    <div class="validation-box">
        <h3><i class="fas fa-exclamation-circle"></i> Missing Required Fields</h3>
        <p id="validationMsg">Please fill out all required fields marked with <strong>*</strong></p>
        <button onclick="document.getElementById('validationModal').classList.remove('show')">Got it</button>
    </div>
</div>

<!-- Discard Modal -->
<div class="validation-overlay" id="discardModal">
    <div class="validation-box">
        <h3 style="color:#ef4444;"><i class="fas fa-exclamation-triangle"></i> Unsaved Changes</h3>
        <p style="color:#64748b;">You have unsaved changes. Are you sure you want to discard them?</p>
        <div style="display:flex; gap:12px; justify-content:center;">
            <button onclick="closeDiscardModal()" style="padding:10px 24px; border-radius:8px; border:2px solid #e2e8f0; background:#f8fafc; font-weight:600; cursor:pointer; color:#475569;">Keep Editing</button>
            <button onclick="confirmDiscard()" style="padding:10px 24px; border-radius:8px; border:none; background:#ef4444; color:#fff; font-weight:700; cursor:pointer;">Discard</button>
        </div>
    </div>
</div>

@php $r = $renewRecord ?? null; @endphp
<form id="pwdForm" method="POST" action="{{ route('pwd.store') }}" novalidate>
    @csrf
    <input type="hidden" name="application_type" value="{{ request('type', 'new') == 'renewal' ? 'Renewal' : 'New' }}">

    <!-- Section: Application Details -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-id-card"></i> Application Details</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label>1. Application Type</label>
                    <input type="text" class="form-control" value="{{ request('type', 'new') == 'renewal' ? 'Renewal' : 'New Applicant' }}" readonly style="background:#f1f5f9; font-weight:700; color: var(--pwd-dark);">
                </div>
                <div class="form-group">
                    <label>2. PWD Number (RR-PPMM-BBB-NNNNNNN) <span class="text-danger">*</span></label>
                    <input type="text" name="pwd_id_no" class="form-control" required placeholder="e.g. 07-1206-000-0000276" value="{{ $r->pwd_id_no ?? '' }}">
                </div>
                <div class="form-group">
                    <label>3. Date Applied <span class="text-danger">*</span></label>
                    <input type="text" name="date_applied" id="dateAppliedInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)">
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Personal Information -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user"></i> 4. Personal Information</div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="last_name" class="form-control" required value="{{ $r->last_name ?? '' }}"></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="first_name" class="form-control" required value="{{ $r->first_name ?? '' }}"></div>
                <div class="form-group"><label>Middle Name <span class="text-danger">*</span></label><input type="text" name="middle_name" class="form-control" required value="{{ $r->middle_name ?? '' }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" placeholder="Jr., Sr., III" value="{{ $r->suffix ?? '' }}"></div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>5. Date of Birth <span class="text-danger">*</span></label>
                    <input type="text" name="birthdate" id="birthdateInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calculateAge()" value="{{ $r && $r->birthdate ? $r->birthdate->format('m/d/Y') : '' }}">
                </div>
                <div class="form-group">
                    <label>Age</label>
                    <input type="text" name="age" id="ageInput" class="form-control" readonly style="background:#f1f5f9; cursor:not-allowed;">
                </div>
                <div class="form-group">
                    <label>6. Sex <span class="text-danger">*</span></label>
                    <div class="radio-group-badge">
                        <div class="checkbox-badge"><input type="radio" name="sex" id="sex_male" value="Male" required onchange="changeTheme(this.value)" {{ ($r->sex ?? '') === 'Male' ? 'checked' : '' }}><label for="sex_male"><i class="fas fa-mars"></i> Male</label></div>
                        <div class="checkbox-badge"><input type="radio" name="sex" id="sex_female" value="Female" onchange="changeTheme(this.value)" {{ ($r->sex ?? '') === 'Female' ? 'checked' : '' }}><label for="sex_female"><i class="fas fa-venus"></i> Female</label></div>
                    </div>
                </div>
            </div>
            <div class="form-group" style="max-width: 400px;">
                <label>7. Civil Status <span class="text-danger">*</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="radio" name="civil_status" id="cs_single" value="Single" required {{ ($r->civil_status ?? '') === 'Single' ? 'checked' : '' }}><label for="cs_single">Single</label></div>
                    <div class="checkbox-badge"><input type="radio" name="civil_status" id="cs_sep" value="Separated" {{ ($r->civil_status ?? '') === 'Separated' ? 'checked' : '' }}><label for="cs_sep">Separated</label></div>
                    <div class="checkbox-badge"><input type="radio" name="civil_status" id="cs_coha" value="Cohabitation (Live-in)" {{ ($r->civil_status ?? '') === 'Cohabitation (Live-in)' ? 'checked' : '' }}><label for="cs_coha">Cohabitation</label></div>
                    <div class="checkbox-badge"><input type="radio" name="civil_status" id="cs_married" value="Married" {{ ($r->civil_status ?? '') === 'Married' ? 'checked' : '' }}><label for="cs_married">Married</label></div>
                    <div class="checkbox-badge"><input type="radio" name="civil_status" id="cs_widow" value="Widow/er" {{ ($r->civil_status ?? '') === 'Widow/er' ? 'checked' : '' }}><label for="cs_widow">Widow/er</label></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Type of Disability -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-heartbeat"></i> 8. Type of Disability <span class="text-danger" style="font-size:11px; margin-left:6px;">(select all that apply) *</span></div>
        <div class="section-body">
            <div class="radio-group-badge" style="gap: 10px;">
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_deaf" value="Deaf or Hard of Hearing"><label for="dt_deaf">Deaf or Hard of Hearing</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_intel" value="Intellectual Disability"><label for="dt_intel">Intellectual Disability</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_learn" value="Learning Disability"><label for="dt_learn">Learning Disability</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_mental" value="Mental Disability"><label for="dt_mental">Mental Disability</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_phys" value="Physical Disability (Orthopedic)"><label for="dt_phys">Physical Disability (Orthopedic)</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_psycho" value="Psychosocial Disability"><label for="dt_psycho">Psychosocial Disability</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_speech" value="Speech and Language Impairment"><label for="dt_speech">Speech and Language Impairment</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_visual" value="Visual Disability"><label for="dt_visual">Visual Disability</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_cancer" value="Cancer (RA 11215)"><label for="dt_cancer">Cancer (RA 11215)</label></div>
                <div class="checkbox-badge"><input type="checkbox" name="disability_type[]" id="dt_rare" value="Rare Disease (RA 10747)"><label for="dt_rare">Rare Disease (RA 10747)</label></div>
            </div>
        </div>
    </div>

    <!-- Section: Cause of Disability (allows BOTH Congenital AND Acquired) -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-notes-medical"></i> 9. Cause of Disability</div>
        <div class="section-body">
            <div class="form-group" style="margin-bottom: 16px;">
                <label>Category <span class="text-danger">*</span> <span style="font-weight:400; font-size:12px; color:#94a3b8;">(select one or both)</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_category[]" id="cdc_congenital" value="Congenital/Inborn" onchange="toggleCausePanel()"><label for="cdc_congenital"><i class="fas fa-baby"></i> Congenital / Inborn</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_category[]" id="cdc_acquired" value="Acquired" onchange="toggleCausePanel()"><label for="cdc_acquired"><i class="fas fa-procedures"></i> Acquired</label></div>
                </div>
            </div>
            <!-- Congenital Panel -->
            <div id="causeCongenital" style="display:none; border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc; margin-bottom: 12px;">
                <p style="font-weight:700; font-size:13px; color:#475569; margin:0 0 10px;"><i class="fas fa-baby" style="color:var(--pwd-primary)"></i> Congenital / Inborn — Select applicable:</p>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_autism" value="Autism"><label for="cd_autism">Autism</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_adhd" value="ADHD"><label for="cd_adhd">ADHD</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_cp_c" value="Cerebral Palsy"><label for="cd_cp_c">Cerebral Palsy</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_down" value="Down Syndrome"><label for="cd_down">Down Syndrome</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_other_c" value="Others" onchange="toggleSpecify('causeSpecifyC', this.checked)"><label for="cd_other_c">Others</label></div>
                </div>
                <div id="causeSpecifyC" style="display:none; margin-top:10px;">
                    <input type="text" name="cause_congenital_specify" class="form-control" placeholder="Please specify the congenital condition..." style="max-width:400px;">
                </div>
            </div>
            <!-- Acquired Panel -->
            <div id="causeAcquired" style="display:none; border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc;">
                <p style="font-weight:700; font-size:13px; color:#475569; margin:0 0 10px;"><i class="fas fa-procedures" style="color:var(--pwd-primary)"></i> Acquired — Select applicable:</p>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_chronic" value="Chronic Illness"><label for="cd_chronic">Chronic Illness</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_cp_a" value="Cerebral Palsy"><label for="cd_cp_a">Cerebral Palsy</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_injury" value="Injury"><label for="cd_injury">Injury</label></div>
                    <div class="checkbox-badge"><input type="checkbox" name="cause_disability_details[]" id="cd_other_a" value="Others" onchange="toggleSpecify('causeSpecifyA', this.checked)"><label for="cd_other_a">Others</label></div>
                </div>
                <div id="causeSpecifyA" style="display:none; margin-top:10px;">
                    <input type="text" name="cause_acquired_specify" class="form-control" placeholder="Please specify the acquired condition..." style="max-width:400px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Section 10: Residence Address -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-map-marker-alt"></i> 10. Residence Address <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-grid-4">
                <div class="form-group"><label>Region <span class="text-danger">*</span></label>
                    <select id="regionSelect" class="form-control" required><option value="">Select Region</option></select>
                    <input type="hidden" id="regionName" name="region">
                </div>
                <div class="form-group"><label>Province <span class="text-danger">*</span></label>
                    <select id="provinceSelect" class="form-control" disabled><option value="">Select Region First</option></select>
                    <input type="hidden" id="provinceName" name="province">
                </div>
                <div class="form-group"><label>Municipality <span class="text-danger">*</span></label>
                    <select id="citySelect" class="form-control" disabled><option value="">Select Province First</option></select>
                    <input type="hidden" id="cityName" name="municipality">
                </div>
                <div class="form-group"><label>Barangay <span class="text-danger">*</span></label>
                    <select id="barangaySelect" class="form-control" disabled><option value="">Select City First</option></select>
                    <input type="hidden" id="barangayName" name="barangay">
                </div>
            </div>
            <div class="form-group" style="margin-top:4px;"><label>House No. & Street <span class="text-danger">*</span></label><input type="text" name="house_street" class="form-control" required placeholder="e.g. Purok 5, Brgy Road"></div>
        </div>
    </div>

    <!-- Section 11: Contact Details -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-phone-alt"></i> 11. Contact Details</div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Landline No.</label><input type="text" name="landline_no" class="form-control" placeholder="(XXX) XXX-XXXX"></div>
                <div class="form-group"><label>Mobile No.</label><input type="text" name="mobile_no" class="form-control" placeholder="09XX-XXX-XXXX"></div>
                <div class="form-group"><label>E-mail Address</label><input type="email" name="email" class="form-control" placeholder="email@example.com"></div>
            </div>
        </div>
    </div>

    <!-- Section 12 & 13 & 14: Education, Employment, Occupation -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-graduation-cap"></i> Education & Employment</div>
        <div class="section-body">
            <!-- 12. Educational Attainment -->
            <div class="form-group" style="margin-bottom:20px;">
                <label>12. Educational Attainment <span class="text-danger">*</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_none" value="None" required {{ ($r->education ?? '') === 'None' ? 'checked' : '' }}><label for="edu_none">None</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_kinder" value="Kindergarten" {{ ($r->education ?? '') === 'Kindergarten' ? 'checked' : '' }}><label for="edu_kinder">Kindergarten</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_elem" value="Elementary" {{ ($r->education ?? '') === 'Elementary' ? 'checked' : '' }}><label for="edu_elem">Elementary</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_jhs" value="Junior High School" {{ ($r->education ?? '') === 'Junior High School' ? 'checked' : '' }}><label for="edu_jhs">Junior High School</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_shs" value="Senior High School" {{ ($r->education ?? '') === 'Senior High School' ? 'checked' : '' }}><label for="edu_shs">Senior High School</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_college" value="College" {{ ($r->education ?? '') === 'College' ? 'checked' : '' }}><label for="edu_college">College</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_voc" value="Vocational" {{ ($r->education ?? '') === 'Vocational' ? 'checked' : '' }}><label for="edu_voc">Vocational</label></div>
                    <div class="checkbox-badge"><input type="radio" name="education" id="edu_post" value="Post Graduate" {{ ($r->education ?? '') === 'Post Graduate' ? 'checked' : '' }}><label for="edu_post">Post Graduate</label></div>
                </div>
            </div>

            <!-- 13. Status of Employment -->
            <div class="form-group" style="margin-bottom:16px;">
                <label>13. Status of Employment <span class="text-danger">*</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="radio" name="employment_status" id="emp_employed" value="Employed" required onchange="toggleEmployment()" {{ ($r->employment_status ?? '') === 'Employed' ? 'checked' : '' }}><label for="emp_employed">Employed</label></div>
                    <div class="checkbox-badge"><input type="radio" name="employment_status" id="emp_unemp" value="Unemployed" onchange="toggleEmployment()" {{ ($r->employment_status ?? '') === 'Unemployed' ? 'checked' : '' }}><label for="emp_unemp">Unemployed</label></div>
                    <div class="checkbox-badge"><input type="radio" name="employment_status" id="emp_self" value="Self-Employed" onchange="toggleEmployment()" {{ ($r->employment_status ?? '') === 'Self-Employed' ? 'checked' : '' }}><label for="emp_self">Self-Employed</label></div>
                </div>
            </div>
            <div id="employmentDetails" style="display:none; border:2px solid #e2e8f0; border-radius:10px; padding:16px; background:#f8fafc; margin-bottom:16px;">
                <div class="form-grid">
                    <div class="form-group" style="margin:0">
                        <label>13a. Category of Employment</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="employment_category" id="empcat_gov" value="Government"><label for="empcat_gov">Government</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_category" id="empcat_priv" value="Private"><label for="empcat_priv">Private</label></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin:0">
                        <label>13b. Types of Employment</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="emptype_perm" value="Permanent/Regular"><label for="emptype_perm">Permanent/Regular</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="emptype_seas" value="Seasonal"><label for="emptype_seas">Seasonal</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="emptype_cas" value="Casual"><label for="emptype_cas">Casual</label></div>
                            <div class="checkbox-badge"><input type="radio" name="employment_type" id="emptype_emer" value="Emergency"><label for="emptype_emer">Emergency</label></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 14. Occupation is now in its own card below -->
        </div>
    </div>

    <!-- Section 14: Occupation -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-briefcase"></i> 14. Occupation <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="radio-group-badge" style="gap: 10px;">
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_mgr" value="Managers" required><label for="occ_mgr">Managers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_prof" value="Professionals"><label for="occ_prof">Professionals</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_tech" value="Technicians and Associate Professionals"><label for="occ_tech">Technicians and Associate Professionals</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_clerk" value="Clerical Support Workers"><label for="occ_clerk">Clerical Support Workers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_serv" value="Service and Sales Workers"><label for="occ_serv">Service and Sales Workers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_agri" value="Skilled Agricultural, Forestry and Fishery Workers"><label for="occ_agri">Skilled Agricultural, Forestry and Fishery Workers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_craft" value="Craft and Related Trade Workers"><label for="occ_craft">Craft and Related Trade Workers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_plant" value="Plant and Machine Operators and Assemblers"><label for="occ_plant">Plant and Machine Operators and Assemblers</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_elem" value="Elementary Occupations"><label for="occ_elem">Elementary Occupations</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_armed" value="Armed Forces Occupations"><label for="occ_armed">Armed Forces Occupations</label></div>
                <div class="checkbox-badge"><input type="radio" name="occupation" id="occ_other" value="Others"><label for="occ_other">Others</label></div>
            </div>
            <div id="occSpecifyRow" style="display:none; margin-top:12px;">
                <input type="text" name="occupation_specify" class="form-control" placeholder="Please specify your occupation..." style="max-width:400px;">
            </div>
        </div>
    </div>

    <!-- Section 15: Organization Information -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-building"></i> 15. Organization Information</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>Organization Affiliated</label><input type="text" name="organization_affiliated" class="form-control"></div>
                <div class="form-group"><label>Contact Person</label><input type="text" name="org_contact_person" class="form-control"></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>Office Address</label><input type="text" name="org_office_address" class="form-control"></div>
                <div class="form-group"><label>Tel. Nos.</label><input type="text" name="org_tel_no" class="form-control"></div>
            </div>
        </div>
    </div>

    <!-- Section 16: ID Reference Numbers -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-id-badge"></i> 16. ID Reference No.</div>
        <div class="section-body">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr 1fr; gap:16px;">
                <div class="form-group" style="margin:0"><label>SSS No.</label><input type="text" name="sss_no" class="form-control" value="{{ $r->sss_no ?? '' }}"></div>
                <div class="form-group" style="margin:0"><label>GSIS No.</label><input type="text" name="gsis_no" class="form-control" value="{{ $r->gsis_no ?? '' }}"></div>
                <div class="form-group" style="margin:0"><label>PAG-IBIG No.</label><input type="text" name="pagibig_no" class="form-control" value="{{ $r->pagibig_no ?? '' }}"></div>
                <div class="form-group" style="margin:0"><label>PSN No.</label><input type="text" name="psn_no" class="form-control" value="{{ $r->psn_no ?? '' }}"></div>
                <div class="form-group" style="margin:0"><label>PhilHealth No.</label><input type="text" name="philhealth_no" class="form-control" value="{{ $r->philhealth_no ?? '' }}"></div>
            </div>
        </div>
    </div>

    <!-- Section 17: Family Background -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-users"></i> 17. Family Background</div>
        <div class="section-body">
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center; margin-bottom:14px;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Father's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="father_last_name" class="form-control" placeholder="Last Name" value="{{ $r->father_last_name ?? '' }}">
                    <input type="text" name="father_first_name" class="form-control" placeholder="First Name" value="{{ $r->father_first_name ?? '' }}">
                    <input type="text" name="father_middle_name" class="form-control" placeholder="Middle Name" value="{{ $r->father_middle_name ?? '' }}">
                    <input type="text" name="father_contact" class="form-control" placeholder="Contact No." value="{{ $r->father_contact ?? '' }}">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center; margin-bottom:14px;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Mother's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="mother_last_name" class="form-control" placeholder="Last Name" value="{{ $r->mother_last_name ?? '' }}">
                    <input type="text" name="mother_first_name" class="form-control" placeholder="First Name" value="{{ $r->mother_first_name ?? '' }}">
                    <input type="text" name="mother_middle_name" class="form-control" placeholder="Middle Name" value="{{ $r->mother_middle_name ?? '' }}">
                    <input type="text" name="mother_contact" class="form-control" placeholder="Contact No." value="{{ $r->mother_contact ?? '' }}">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:140px 1fr; gap:12px; align-items:center;">
                <div style="font-weight:700; font-size:13px; color:#475569;">Guardian's Name & No:</div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px;">
                    <input type="text" name="guardian_last_name" class="form-control" placeholder="Last Name" value="{{ $r->guardian_last_name ?? '' }}">
                    <input type="text" name="guardian_first_name" class="form-control" placeholder="First Name" value="{{ $r->guardian_first_name ?? '' }}">
                    <input type="text" name="guardian_middle_name" class="form-control" placeholder="Middle Name" value="{{ $r->guardian_middle_name ?? '' }}">
                    <input type="text" name="guardian_contact" class="form-control" placeholder="Contact No." value="{{ $r->guardian_contact ?? '' }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Section 18: Accomplished By -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-pen-fancy"></i> 18. Accomplished By <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-group" style="margin-bottom:16px;">
                <label>Type <span class="text-danger">*</span></label>
                <div class="radio-group-badge">
                    <div class="checkbox-badge"><input type="radio" name="accomplished_by_type" id="aby_applicant" value="Applicant" required><label for="aby_applicant">Applicant</label></div>
                    <div class="checkbox-badge"><input type="radio" name="accomplished_by_type" id="aby_guardian" value="Guardian"><label for="aby_guardian">Guardian</label></div>
                    <div class="checkbox-badge"><input type="radio" name="accomplished_by_type" id="aby_rep" value="Representative"><label for="aby_rep">Representative</label></div>
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="accomplished_by_last_name" class="form-control" required></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="accomplished_by_first_name" class="form-control" required></div>
                <div class="form-group"><label>Middle Name <span class="text-danger">*</span></label><input type="text" name="accomplished_by_middle_name" class="form-control" required></div>
            </div>
        </div>
    </div>

    <!-- Section 19: Certifying Physician -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user-md"></i> 19. Name of Certifying Physician</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>Full Name</label><input type="text" name="physician_name" class="form-control" placeholder="Full Name"></div>
                <div class="form-group"><label>License No.</label><input type="text" name="physician_license_no" class="form-control" placeholder="License No."></div>
            </div>
        </div>
    </div>

    <!-- Section 20: Processing Officer -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user-check"></i> 20. Processing Officer <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="processing_officer" class="form-control" required placeholder="Last Name"></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="processing_officer_first" class="form-control" required placeholder="First Name"></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="processing_officer_middle" class="form-control" placeholder="Middle Name"></div>
            </div>
        </div>
    </div>

    <!-- Section 21: Approving Officer -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-user-shield"></i> 21. Approving Officer <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="approving_officer" class="form-control" required placeholder="Last Name"></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="approving_officer_first" class="form-control" required placeholder="First Name"></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="approving_officer_middle" class="form-control" placeholder="Middle Name"></div>
            </div>
        </div>
    </div>

    <!-- Section 22: Encoder -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-keyboard"></i> 22. Encoder <span class="text-danger">*</span></div>
        <div class="section-body">
            <div class="form-grid-3">
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="encoder" class="form-control" required placeholder="Last Name"></div>
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="encoder_first" class="form-control" required placeholder="First Name"></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="encoder_middle" class="form-control" placeholder="Middle Name"></div>
            </div>
        </div>
    </div>

    <!-- Section 23 & 24: Reporting Unit & Control No -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-landmark"></i> Reporting & Control</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>23. Name of Reporting Unit (Office/Section) <span class="text-danger">*</span></label><input type="text" name="reporting_unit" class="form-control" required placeholder="e.g. PDAO"></div>
                <div class="form-group"><label>24. Control No. <span class="text-danger">*</span></label><input type="text" name="control_no" class="form-control" required placeholder="e.g. 0000276"></div>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div style="display: flex; justify-content: center; gap: 16px; margin-top: 40px; padding-top: 24px; border-top: 3px solid #e2e8f0;">
        <button type="button" onclick="handleBack()" class="btn btn-outline" style="padding: 16px 40px; font-weight: 700; border-radius: 12px; font-size: 16px;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="padding: 16px 56px; font-weight: 800; border-radius: 12px; font-size: 18px; background: var(--pwd-primary); border-color: var(--pwd-dark); box-shadow: 0 6px 20px var(--pwd-shadow); letter-spacing: 0.5px;">
            <i class="fas fa-save" style="margin-right: 8px;"></i> Submit Application
        </button>
    </div>

</form>
@endsection

@push('scripts')
<script>
// ========== Smart Dirty Form Tracking ==========
let originalFormState = '';
let pendingHref = null;
let isSubmitting = false;

function serializeForm() {
    const form = document.getElementById('pwdForm');
    if (!form) return '';
    const data = new FormData(form);
    const parts = [];
    for (const [key, value] of data.entries()) {
        if (key === '_token' || key === '_method') continue;
        parts.push(key + '=' + value);
    }
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => {
        parts.push(el.name + ':' + el.checked);
    });
    return parts.sort().join('&');
}

function isFormDirty() {
    if (!originalFormState) return false;
    return serializeForm() !== originalFormState;
}

function handleBack() {
    if (isFormDirty()) {
        pendingHref = '{{ route("pwd.index") }}';
        document.getElementById('discardModal').classList.add('show');
    } else {
        window.location.href = '{{ route("pwd.index") }}';
    }
}

function closeDiscardModal() {
    document.getElementById('discardModal').classList.remove('show');
}

function confirmDiscard() {
    originalFormState = serializeForm(); // Reset state so beforeunload doesn't fire
    if (pendingHref) window.location.href = pendingHref;
}
function changeTheme(sex) {
    if(sex === 'Male') document.body.setAttribute('data-theme', 'male');
    else if(sex === 'Female') document.body.setAttribute('data-theme', 'female');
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
function calculateAge() {
    let val = document.getElementById('birthdateInput').value;
    if(!val || val.length < 10) return;
    let parts = val.split('/');
    if(parts.length !== 3) return;
    let dob = new Date(parts[2], parts[0]-1, parts[1]);
    if(isNaN(dob.getTime())) return;
    let today = new Date(), age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();
    if(m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    document.getElementById('ageInput').value = age < 0 ? 0 : age;
}
function toggleCausePanel() {
    // Both Congenital and Acquired can now be open simultaneously
    let congenital = document.getElementById('cdc_congenital').checked;
    let acquired = document.getElementById('cdc_acquired').checked;
    document.getElementById('causeCongenital').style.display = congenital ? 'block' : 'none';
    document.getElementById('causeAcquired').style.display = acquired ? 'block' : 'none';
    // When a panel is unchecked, clear its selections
    if(!congenital) {
        document.querySelectorAll('#causeCongenital input[type=checkbox]').forEach(c => { c.checked = false; });
        toggleSpecify('causeSpecifyC', false);
    }
    if(!acquired) {
        document.querySelectorAll('#causeAcquired input[type=checkbox]').forEach(c => { c.checked = false; });
        toggleSpecify('causeSpecifyA', false);
    }
}
function toggleEmployment() {
    let employed = document.getElementById('emp_employed').checked;
    let selfEmp = document.getElementById('emp_self').checked;
    let panel = document.getElementById('employmentDetails');
    if(employed || selfEmp) {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
        // Clear sub-selections when unemployed
        document.querySelectorAll('#employmentDetails input[type=radio]').forEach(r => r.checked = false);
    }
}
// Show/hide specify text input for "Others" choices — clears text when hiding
function toggleSpecify(id, show) {
    var el = document.getElementById(id);
    if (show) {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
        // Clear any text inside so stale data doesn't persist
        var input = el.querySelector('input[type=text]');
        if (input) input.value = '';
    }
}

// === CHECKBOX GROUP + NATIVE VALIDATION ===
document.addEventListener('DOMContentLoaded', function() {
    // Snapshot original form state after data is fully loaded
    setTimeout(function() {
        originalFormState = serializeForm();
    }, 500);

    // Warn on page unload if form is dirty
    window.addEventListener('beforeunload', function (e) {
        if (!isSubmitting && isFormDirty()) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Auto-initialize on page load for renewal records
    var birthdateVal = document.getElementById('birthdateInput').value;
    if (birthdateVal) calculateAge();
    var sexRadio = document.querySelector('input[name="sex"]:checked');
    if (sexRadio) changeTheme(sexRadio.value);
    // Show employment details panel if Employed or Self-Employed was pre-selected
    var empChecked = document.querySelector('input[name="employment_status"]:checked');
    if (empChecked) toggleEmployment();

    // Occupation: show specify when "Others" is selected
    document.querySelectorAll('input[name="occupation"]').forEach(r => {
        r.addEventListener('change', function() {
            toggleSpecify('occSpecifyRow', this.value === 'Others');
        });
    });

    // Helper: highlight a checkbox group's labels red
    function highlightCheckboxGroup(selector) {
        let firstTarget = null;
        document.querySelectorAll(selector).forEach(cb => {
            let label = cb.nextElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
                label.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
                label.style.borderColor = '#ef4444';
                if (!firstTarget) firstTarget = label;
            }
        });
        return firstTarget;
    }

    // Helper: clear red from a checkbox group
    function clearCheckboxGroup(selector) {
        document.querySelectorAll(selector).forEach(cb => {
            let label = cb.nextElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.style.boxShadow = '';
                label.style.borderColor = '';
            }
        });
    }

    // Real-time clearing when user checks a disability type box
    document.querySelectorAll('input[name="disability_type[]"]').forEach(cb => {
        cb.addEventListener('change', function() {
            if (document.querySelectorAll('input[name="disability_type[]"]:checked').length > 0) {
                clearCheckboxGroup('input[name="disability_type[]"]');
            }
        });
    });

    // Real-time clearing when user checks a cause category
    document.querySelectorAll('input[name="cause_disability_category[]"]').forEach(cb => {
        cb.addEventListener('change', function() {
            if (document.querySelectorAll('input[name="cause_disability_category[]"]:checked').length > 0) {
                clearCheckboxGroup('input[name="cause_disability_category[]"]');
            }
        });
    });

    // Helper: highlight all native invalid fields and return first target
    function highlightNativeInvalid(form) {
        let invalidFields = form.querySelectorAll('input:invalid, select:invalid, textarea:invalid');
        let firstNativeTarget = null;
        invalidFields.forEach(field => {
            let target = field;
            if ((field.type === 'radio' || field.type === 'checkbox') && field.nextElementSibling && field.nextElementSibling.tagName === 'LABEL') {
                target = field.nextElementSibling;
            }
            target.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
            target.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
            target.style.borderColor = '#ef4444';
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
            if (!firstNativeTarget) firstNativeTarget = target;
        });
        return firstNativeTarget;
    }

    // Helper: show tooltip above a target element
    function showTooltip(scrollTarget) {
        scrollTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
        let existingTooltip = document.getElementById('validationTooltip');
        if (existingTooltip) existingTooltip.remove();
        let tooltipHtml = '<div id="validationTooltip" style="position:absolute; background:#ef4444; color:#fff; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:700; z-index:10000; box-shadow:0 4px 15px rgba(239,68,68,0.4); pointer-events:none; opacity:0; transform:translateY(10px); transition:all 0.3s ease;"><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i> Please fill this out<div style="position:absolute; bottom:-4px; left:20px; width:10px; height:10px; background:#ef4444; transform:rotate(45deg); border-radius:2px;"></div></div>';
        document.body.insertAdjacentHTML('beforeend', tooltipHtml);
        let tooltip = document.getElementById('validationTooltip');
        let rect = scrollTarget.getBoundingClientRect();
        tooltip.style.top = (rect.top + window.scrollY - 40) + 'px';
        tooltip.style.left = (rect.left + window.scrollX) + 'px';
        requestAnimationFrame(function() { tooltip.style.opacity = '1'; tooltip.style.transform = 'translateY(0)'; });
        setTimeout(function() { if(tooltip) { tooltip.style.opacity = '0'; tooltip.style.transform = 'translateY(-10px)'; setTimeout(function() { tooltip.remove(); }, 300); } }, 3500);
    }

    // === FORM SUBMIT INTERCEPTOR ===
    document.getElementById('pwdForm').addEventListener('submit', function(e) {
        let checkboxErrors = [];

        // 8. Type of Disability — must check at least one
        if (document.querySelectorAll('input[name="disability_type[]"]:checked').length === 0) {
            let t = highlightCheckboxGroup('input[name="disability_type[]"]');
            if (t) checkboxErrors.push(t);
        }

        // 9. Cause of Disability — must select at least one category
        if (document.querySelectorAll('input[name="cause_disability_category[]"]:checked').length === 0) {
            let t = highlightCheckboxGroup('input[name="cause_disability_category[]"]');
            if (t) checkboxErrors.push(t);
        }

        // Also highlight all native invalid fields (text, select, radio)
        let firstNative = highlightNativeInvalid(this);

        if (checkboxErrors.length > 0 || firstNative) {
            e.preventDefault();
            // Find the topmost error on the page to scroll to
            let allTargets = checkboxErrors.slice();
            if (firstNative) allTargets.push(firstNative);
            allTargets.sort(function(a, b) { return a.getBoundingClientRect().top - b.getBoundingClientRect().top; });
            showTooltip(allTargets[0]);
            return false;
        }

        // If validation passes, mark as submitting so dirty tracking doesn't warn
        isSubmitting = true;
    });


});
</script>

@include('partials.psgc_script')
@endpush
