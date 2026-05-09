@extends('layouts.app')
@section('title', 'Edit ECCD Record')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route('eccd.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0; transition: all 0.5s ease;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: var(--theme-dark) !important; color: #fff; box-shadow: 0 4px 15px var(--theme-shadow); transition: background 0.8s ease, box-shadow 0.8s ease;">
        <i class="fas fa-edit" style="font-size: 28px;"></i>
    </div>
    <div>
        <h2 id="themeHeader" style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Edit ECCD Record</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Update Early Childhood Care details</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

:root {
    --theme-light: #fbbf24;
    --theme-dark: #f59e0b;
    --theme-bg: #fef3c7;
    --theme-border: #fde68a;
    --theme-shadow: rgba(245, 158, 11, 0.3);
}

body[data-theme="male"] {
    --theme-light: #3b82f6;
    --theme-dark: #1d4ed8;
    --theme-bg: #eff6ff;
    --theme-border: #bfdbfe;
    --theme-shadow: rgba(29, 78, 216, 0.3);
}

body[data-theme="female"] {
    --theme-light: #ec4899;
    --theme-dark: #be185d;
    --theme-bg: #fdf2f8;
    --theme-border: #fbcfe8;
    --theme-shadow: rgba(190, 24, 93, 0.3);
}

.section-card { border: 2px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: border-color 0.5s ease; }
.section-header { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 16px 24px; font-weight: 800; color: #334155; font-size: 15px; letter-spacing: 0.5px; text-transform: uppercase; transition: all 0.5s ease; }
.section-body { padding: 24px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #475569; }
.form-control { width: 100%; border: 2px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; font-size: 14px; transition: border-color 0.2s, box-shadow 0.2s; background: #fff; }
.form-control:focus { border-color: var(--theme-dark); outline: none; box-shadow: 0 0 0 3px var(--theme-border); }

.radio-group-badge { display: flex; gap: 10px; flex-wrap: wrap; }
.radio-badge { position: relative; }
.radio-badge input[type="radio"] { opacity: 0; position: absolute; width: 0; height: 0; }
.radio-badge label { display: inline-block; padding: 8px 24px; border-radius: 50px; font-weight: 700; cursor: pointer; transition: all 0.3s; border: 2px solid transparent; background: #e2e8f0; color: #64748b; margin: 0; font-size: 14px; }
.radio-badge.yes input[type="radio"]:checked + label, .radio-badge.green input[type="radio"]:checked + label { background: #dcfce7; color: #166534; border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.2); }
.radio-badge.no input[type="radio"]:checked + label, .radio-badge.red input[type="radio"]:checked + label { background: #fee2e2; color: #991b1b; border-color: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2); }

.checkbox-badge { position: relative; display: inline-block; margin-right: 8px; margin-bottom: 8px; }
.checkbox-badge input[type="checkbox"], .checkbox-badge input[type="radio"] { opacity: 0; position: absolute; width: 0; height: 0; }
.checkbox-badge label, .radio-badge label { user-select: none; -webkit-user-select: none; }
.checkbox-badge label { display: inline-block; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; border: 2px solid #cbd5e1; background: #fff; color: #64748b; margin: 0; font-size: 13px; }
.checkbox-badge input[type="checkbox"]:checked + label, .checkbox-badge input[type="radio"]:checked + label { background: #dcfce7; color: #166534; border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.2); }

.contact-row { display: flex; gap: 10px; margin-bottom: 10px; }
.remove-contact-btn { background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 0 16px; cursor: pointer; font-weight: bold; }

.theme-icon-text { color: var(--theme-dark); transition: color 0.5s ease; }
.btn-theme { background: var(--theme-dark); border-color: var(--theme-dark); transition: all 0.5s ease; color: #fff; }
.btn-theme:hover { background: var(--theme-light); border-color: var(--theme-light); color: #fff;}

.box-mother { border-color: #fbcfe8; }
.box-mother .section-header { background: #fdf2f8; color: #be185d; border-bottom-color: #fbcfe8; }
.box-father { border-color: #bfdbfe; }
.box-father .section-header { background: #eff6ff; color: #1d4ed8; border-bottom-color: #bfdbfe; }

.form-tab-bar { display: flex; gap: 12px; margin-bottom: 24px; }
.form-tab { flex: 1; padding: 14px; font-weight: 700; border-radius: 10px; font-size: 15px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; cursor: pointer; transition: all 0.3s; text-align: center; }
.form-tab.active { background: var(--theme-bg, #fef3c7); color: var(--theme-dark, #f59e0b); border-color: var(--theme-border, #fde68a); box-shadow: 0 4px 10px var(--theme-shadow, rgba(245,158,11,0.2)); }
.form-tab:hover:not(.active) { background: #e2e8f0; }

/* Custom discard modal */
.discard-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; }
.discard-overlay.show { display: flex; }
.discard-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
.discard-box h3 { margin: 0 0 12px; font-size: 20px; color: #1e293b; }
.discard-box p { margin: 0 0 24px; color: #64748b; font-size: 14px; }
.discard-box .btn-row { display: flex; gap: 12px; justify-content: center; }
.discard-box .btn-keep { padding: 10px 24px; border-radius: 8px; font-weight: 700; border: 2px solid #e2e8f0; background: #fff; color: #475569; cursor: pointer; }
.discard-box .btn-discard { padding: 10px 24px; border-radius: 8px; font-weight: 700; border: none; background: #ef4444; color: #fff; cursor: pointer; }

/* Validation Modal */
.validation-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; animation: fadeIn 0.2s ease; }
.validation-overlay.show { display: flex; }
.validation-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 440px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease; }
.validation-box .val-icon { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; background: #fef2f2; color: #ef4444; font-size: 28px; }
.validation-box h3 { margin: 0 0 8px; font-size: 20px; font-weight: 800; color: #1e293b; }
.validation-box p { margin: 0 0 24px; color: #64748b; font-size: 14px; line-height: 1.6; }
.validation-box .btn-ok { padding: 12px 40px; border-radius: 10px; font-weight: 700; border: none; background: var(--theme-dark, #f59e0b); color: #fff; cursor: pointer; font-size: 15px; transition: all 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.validation-box .btn-ok:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(0,0,0,0.2); }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
@endpush

@section('content')

<!-- Discard Changes Modal -->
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

<!-- Validation Modal -->
<div class="validation-overlay" id="validationModal">
    <div class="validation-box">
        <div class="val-icon"><i class="fas fa-exclamation-circle"></i></div>
        <h3>Missing Required Fields</h3>
        <p id="validationMsg">Please fill out all required fields marked with <strong>*</strong> before proceeding.</p>
        <button class="btn-ok" onclick="closeValidationModal()">Got it</button>
    </div>
</div>

<!-- Form Tabs (outside <form> so they never get disabled) -->
<div class="form-tab-bar">
    <button type="button" id="tab_form1" class="form-tab active" onclick="switchToForm(1)">
        <i class="fas fa-clipboard-list"></i> Form 1: Registration
    </button>
    <button type="button" id="tab_form2" class="form-tab" onclick="switchToForm(2)">
        <i class="fas fa-child"></i> Form 2: Children's Profile
    </button>
</div>

<form id="eccdForm" action="{{ route('eccd.update', $record->eccd_id) }}" method="POST" novalidate>
    @csrf
    @method('PUT')

    <!-- Form 1 -->
    <div id="form1">
        <!-- Identifying Information -->
        <div class="section-card">
            <div class="section-header"><i class="fas fa-child theme-icon-text"></i> Child Information</div>
            <div class="section-body">
                <div class="form-grid-3">
                    <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="child_first_name" class="form-control" value="{{ $record->child_first_name }}" required></div>
                    <div class="form-group"><label>Middle Name</label><input type="text" name="child_middle_name" class="form-control" value="{{ $record->child_middle_name }}"></div>
                    <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="child_last_name" class="form-control" value="{{ $record->child_last_name }}" required></div>
                </div>

                <div class="form-grid-3">
                    <div class="form-group"><label>Date of Birth <span class="text-danger">*</span></label><input type="text" name="child_birthdate" id="birthdateInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" value="{{ $record->child_birthdate ? $record->child_birthdate->format('m/d/Y') : '' }}" oninput="formatDateInput(this)" onchange="calculateAge()"></div>
                    <div class="form-group"><label>Age <span class="text-danger">*</span></label><input type="text" name="child_age" id="ageInput" class="form-control" required readonly style="background: #f1f5f9; cursor: not-allowed;" value="{{ $record->child_age }}"></div>
                    <div class="form-group"><label>Sex <span class="text-danger">*</span></label>
                        <select name="child_sex" id="sexSelect" class="form-control" required onchange="changeTheme(this.value)">
                            <option value="">Select Sex</option><option value="Male" {{ $record->child_sex == 'Male' ? 'selected' : '' }}>Male</option><option value="Female" {{ $record->child_sex == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group"><label>First Language <span class="text-danger">*</span></label><input type="text" name="child_first_language" class="form-control" value="{{ $record->child_first_language }}" required></div>
                    <div class="form-group"><label>Second Language</label><input type="text" name="child_second_language" class="form-control" value="{{ $record->child_second_language }}"></div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Registered? <span class="text-danger">*</span></label>
                        <div class="radio-group-badge">
                            <div class="radio-badge yes">
                                <input type="radio" id="reg_yes" name="is_registered" value="1" {{ $record->is_registered == 1 ? 'checked' : '' }} required>
                                <label for="reg_yes"><i class="fas fa-check"></i> Yes</label>
                            </div>
                            <div class="radio-badge no">
                                <input type="radio" id="reg_no" name="is_registered" value="0" {{ $record->is_registered == 0 ? 'checked' : '' }}>
                                <label for="reg_no"><i class="fas fa-times"></i> No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="border: 2px solid #e2e8f0; padding: 16px; border-radius: 8px; background: #f8fafc; margin-bottom: 20px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #475569; margin: 0 0 12px 0; text-transform: uppercase;"><i class="fas fa-map-marker-alt"></i> Address</h4>
                    <div class="form-grid-3" style="margin-bottom: 16px;">
                        <div class="form-group mb-0">
                            <label>Region <span class="text-danger">*</span></label>
                            <select id="regionSelect" class="form-control" required></select>
                            <input type="hidden" id="regionName" name="region_name" value="{{ $record->region_name }}">
                        </div>
                        <div class="form-group mb-0">
                            <label>Province <span class="text-danger">*</span></label>
                            <select id="provinceSelect" class="form-control" required></select>
                            <input type="hidden" id="provinceName" name="province_name" value="{{ $record->province_name }}">
                        </div>
                        <div class="form-group mb-0">
                            <label>Municipality <span class="text-danger">*</span></label>
                            <select id="citySelect" class="form-control" required></select>
                            <input type="hidden" id="cityName" name="municipality_name" value="{{ $record->municipality_name }}">
                        </div>
                    </div>
                    <div class="form-grid" style="margin-bottom: 0;">
                        <div class="form-group mb-0">
                            <label>Barangay <span class="text-danger">*</span></label>
                            <select id="barangaySelect" class="form-control" required></select>
                            <input type="hidden" id="barangayName" name="child_barangay" value="{{ $record->child_barangay }}">
                        </div>
                        <div class="form-group mb-0"><label>House No. / Street / Sitio / Purok <span class="text-danger">*</span></label><input type="text" name="child_address" class="form-control" value="{{ $record->child_address }}" required></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="section-card">
            <div class="section-header"><i class="fas fa-user-shield theme-icon-text"></i> Guardian Information</div>
            <div class="section-body">
                <div class="form-grid-3">
                    <div class="form-group"><label>Guardian Name <span class="text-danger">*</span></label><input type="text" name="guardian_name" class="form-control" value="{{ $record->guardian_name }}" required></div>
                    <div class="form-group"><label>Relationship <span class="text-danger">*</span></label><input type="text" name="guardian_relationship" class="form-control" value="{{ $record->guardian_relationship }}" required></div>
                    <div class="form-group"><label>E-mail address</label><input type="email" name="guardian_email" class="form-control" value="{{ $record->guardian_email }}"></div>
                </div>

                <!-- Mother Box -->
                <div class="section-card box-mother" style="margin-top: 20px;">
                    <div class="section-header"><i class="fas fa-female"></i> Mother</div>
                    <div class="section-body">
                        <div class="form-grid-3">
                            <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="mother_name" class="form-control" value="{{ $record->mother_name }}" required></div>
                            <div class="form-group"><label>Occupation <span class="text-danger">*</span></label><input type="text" name="mother_occupation" class="form-control" value="{{ $record->mother_occupation }}" required></div>
                            <div class="form-group"><label>Address <span class="text-danger">*</span></label><input type="text" name="mother_address" class="form-control" value="{{ $record->mother_address }}" required></div>
                        </div>
                    </div>
                </div>

                <!-- Father Box -->
                <div class="section-card box-father">
                    <div class="section-header"><i class="fas fa-male"></i> Father</div>
                    <div class="section-body">
                        <div class="form-grid-3">
                            <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="father_name" class="form-control" value="{{ $record->father_name }}" required></div>
                            <div class="form-group"><label>Occupation <span class="text-danger">*</span></label><input type="text" name="father_occupation" class="form-control" value="{{ $record->father_occupation }}" required></div>
                            <div class="form-group"><label>Address <span class="text-danger">*</span></label><input type="text" name="father_address" class="form-control" value="{{ $record->father_address }}" required></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: center; margin-top: 40px; padding-top: 24px; border-top: 3px solid #e2e8f0;">
            <button type="submit" class="btn btn-theme" style="padding: 18px 64px; font-weight: 800; border-radius: 12px; font-size: 18px; box-shadow: 0 6px 20px var(--theme-shadow); background: #16a34a; border-color: #16a34a; letter-spacing: 0.5px;"><i class="fas fa-save mr-3"></i> Save Changes</button>
        </div>
    </div>

    <!-- Form 2 (Children's Profile) -->
    <div id="form2" style="display: none;">
        <div class="section-card">
            <div class="section-header"><i class="fas fa-clipboard-list theme-icon-text"></i> Children's Profile</div>
            <div class="section-body">
                
                <h4 style="font-size: 14px; font-weight: 800; color: #475569; margin: 0 0 16px 0; text-transform: uppercase;">1. Personal Information (From Form 1)</h4>
                <div class="form-grid-3">
                    <div class="form-group"><label>Last Name / Family Name</label><input type="text" id="f2_last_name" class="form-control" readonly style="background: #f1f5f9;"></div>
                    <div class="form-group"><label>First Name</label><input type="text" id="f2_first_name" class="form-control" readonly style="background: #f1f5f9;"></div>
                    <div class="form-group"><label>Middle Initial</label><input type="text" id="f2_middle_name" class="form-control" readonly style="background: #f1f5f9;"></div>
                </div>
                <div class="form-grid-3" style="margin-bottom: 30px;">
                    <div class="form-group"><label>Date of Birth</label><input type="text" id="f2_dob" class="form-control" readonly style="background: #f1f5f9;"></div>
                    <div class="form-group"><label>Age</label><input type="text" id="f2_age" class="form-control" readonly style="background: #f1f5f9;"></div>
                    <div class="form-group"><label>Sex</label><input type="text" id="f2_sex" class="form-control" readonly style="background: #f1f5f9;"></div>
                </div>

                <h4 style="font-size: 14px; font-weight: 800; color: #475569; margin: 0 0 20px 0; text-transform: uppercase; display:flex; align-items:center; gap:8px;"><i class="fas fa-list-alt" style="color:var(--theme-dark)"></i> Profile Details</h4>

                <!-- Row 1: Birth Order | Born At | Registered -->
                <div style="display: grid; grid-template-columns: 1fr 1.6fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin:0">
                        <label>Birth Order <span class="text-danger">*</span></label>
                        <input type="text" name="birth_order" class="form-control" required placeholder="e.g. 1st, 2nd">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label>Born at <span class="text-danger">*</span></label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="place_of_birth_type" id="born_hosp" value="Hospital" required><label for="born_hosp">Hospital</label></div>
                            <div class="checkbox-badge"><input type="radio" name="place_of_birth_type" id="born_health" value="Health Center"><label for="born_health">Health Center</label></div>
                            <div class="checkbox-badge"><input type="radio" name="place_of_birth_type" id="born_home" value="Home"><label for="born_home">Home</label></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin:0">
                        <label>Registered?</label>
                        <div class="radio-group-badge">
                            <div class="radio-badge green"><input type="radio" id="f2_reg_yes" disabled><label for="f2_reg_yes"><i class="fas fa-check"></i> Yes</label></div>
                            <div class="radio-badge red"><input type="radio" id="f2_reg_no" disabled><label for="f2_reg_no"><i class="fas fa-times"></i> No</label></div>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Mother Tongue (full width) -->
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Mother Tongue <span class="text-danger">*</span></label>
                    <div class="radio-group-badge">
                        <div class="checkbox-badge"><input type="radio" name="mother_tongue" id="mt_tagalog" value="Tagalog" required><label for="mt_tagalog">Tagalog</label></div>
                        <div class="checkbox-badge"><input type="radio" name="mother_tongue" id="mt_visayan" value="Visayan"><label for="mt_visayan">Visayan</label></div>
                        <div class="checkbox-badge"><input type="radio" name="mother_tongue" id="mt_ilocano" value="Ilocano"><label for="mt_ilocano">Ilocano</label></div>
                        <div class="checkbox-badge"><input type="radio" name="mother_tongue" id="mt_bicolnon" value="Bicolnon"><label for="mt_bicolnon">Bicolnon</label></div>
                        <div class="checkbox-badge" style="display:flex; align-items:center; gap: 8px;">
                            <input type="radio" name="mother_tongue" id="mt_others" value="Others">
                            <label for="mt_others">Others</label>
                            <input type="text" id="mt_others_specify" name="mother_tongue_other" class="form-control" placeholder="Please specify" style="width: 160px; padding: 4px 10px; display: none;">
                        </div>
                    </div>
                </div>

                <!-- Row 3: Other Dialects | Height | Weight -->
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 20px; margin-bottom: 20px; align-items: end;">
                    <div class="form-group" style="margin:0">
                        <label>Other dialects spoken at home</label>
                        <input type="text" name="other_dialects" class="form-control" placeholder="Please specify">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label>Height <span class="text-danger">*</span></label>
                        <div style="display:flex; align-items:stretch; border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden; background:#fff;">
                            <input type="number" name="height_cm" class="form-control" required step="0.1" min="0" placeholder="0.0" style="border:none; border-radius:0; flex:1; min-width:0; font-size:16px; font-weight:700; text-align:center;">
                            <span style="display:flex; align-items:center; padding: 0 14px; background: #f1f5f9; color: #64748b; font-weight: 800; font-size: 15px; border-left: 2px solid #e2e8f0; white-space:nowrap;">cm</span>
                        </div>
                    </div>
                    <div class="form-group" style="margin:0">
                        <label>Weight <span class="text-danger">*</span></label>
                        <div style="display:flex; align-items:stretch; border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden; background:#fff;">
                            <input type="number" name="weight_kg" class="form-control" required step="0.1" min="0" placeholder="0.0" style="border:none; border-radius:0; flex:1; min-width:0; font-size:16px; font-weight:700; text-align:center;">
                            <span style="display:flex; align-items:center; padding: 0 14px; background: #f1f5f9; color: #64748b; font-weight: 800; font-size: 15px; border-left: 2px solid #e2e8f0; white-space:nowrap;">kg</span>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label>Does the Child have: <span class="text-danger">*</span></label>
                    <div class="radio-group-badge">
                        <div class="checkbox-badge"><input type="checkbox" name="child_has_items[]" id="has_eccd" value="ECCD Card"><label for="has_eccd">ECCD Card</label></div>
                        <div class="checkbox-badge"><input type="checkbox" name="child_has_items[]" id="has_mother" value="Mother & Child book"><label for="has_mother">Mother & Child book</label></div>
                        <div class="checkbox-badge" style="display:flex; align-items:center; gap: 8px;">
                            <input type="checkbox" name="child_has_items[]" id="has_others" value="Others">
                            <label for="has_others">Others</label>
                            <input type="text" id="has_others_specify" name="child_has_items[]" class="form-control" placeholder="Please specify" style="width: 200px; padding: 4px 10px; margin-top: -4px; display: none;">
                        </div>
                    </div>
                </div>

                <!-- Vaccination and Other Health Data -->
                <div style="border: 2px solid #e2e8f0; padding: 16px; border-radius: 8px; background: #f8fafc; margin-bottom: 20px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #475569; margin: 0 0 12px 0; text-transform: uppercase;"><i class="fas fa-syringe"></i> Vaccination and Other Health Data</h4>
                    <div class="form-grid-3">
                        <div class="form-group"><label>BCG</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_bcg" id="bcg_yes" value="Yes"><label for="bcg_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_bcg" id="bcg_no" value="No"><label for="bcg_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_bcg" id="bcg_dk" value="Don't know"><label for="bcg_dk">Don't know</label></div>
                            </div>
                        </div>
                        <div class="form-group"><label>DPT</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_dpt" id="dpt_yes" value="Yes"><label for="dpt_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_dpt" id="dpt_no" value="No"><label for="dpt_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_dpt" id="dpt_dk" value="Don't know"><label for="dpt_dk">Don't know</label></div>
                            </div>
                        </div>
                        <div class="form-group"><label>Oral Polio</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_polio" id="pol_yes" value="Yes"><label for="pol_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_polio" id="pol_no" value="No"><label for="pol_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_polio" id="pol_dk" value="Don't know"><label for="pol_dk">Don't know</label></div>
                            </div>
                        </div>
                        <div class="form-group"><label>Hepa B</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_hepa" id="hep_yes" value="Yes"><label for="hep_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_hepa" id="hep_no" value="No"><label for="hep_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_hepa" id="hep_dk" value="Don't know"><label for="hep_dk">Don't know</label></div>
                            </div>
                        </div>
                        <div class="form-group"><label>Measles</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_measles" id="mea_yes" value="Yes"><label for="mea_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_measles" id="mea_no" value="No"><label for="mea_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_measles" id="mea_dk" value="Don't know"><label for="mea_dk">Don't know</label></div>
                            </div>
                        </div>
                        <div class="form-group"><label>Others</label>
                            <div class="radio-group-badge">
                                <div class="checkbox-badge"><input type="radio" name="vac_others" id="oth_yes" value="Yes"><label for="oth_yes">Yes</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_others" id="oth_no" value="No"><label for="oth_no">No</label></div>
                                <div class="checkbox-badge"><input type="radio" name="vac_others" id="oth_dk" value="Don't know"><label for="oth_dk">Don't know</label></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Physical Attributes -->
                <div style="border: 2px solid #e2e8f0; padding: 16px; border-radius: 8px; background: #f8fafc; margin-bottom: 20px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #475569; margin: 0 0 12px 0; text-transform: uppercase;"><i class="fas fa-diagnoses"></i> Physical Attributes</h4>
                    <p class="text-muted" style="font-size: 12px; margin-top: -8px; margin-bottom: 16px;">* Only select if applicable. You can select multiple. Click a selected option again to unselect.</p>
                    
                    <div class="form-group mb-4">
                        <label>12.1 Physical Deformity:</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_hare" value="Hare lip"><label for="def_hare">Hare lip</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_cross" value="Cross-Eyed"><label for="def_cross">Cross-Eyed (Duling/Banlag)</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_deaf" value="Deaf"><label for="def_deaf">Deaf</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_blind" value="Blind"><label for="def_blind">Blind</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_leg" value="Disabled leg"><label for="def_leg">Disabled leg</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_arm" value="Disabled Arm/Hand"><label for="def_arm">Disabled Arm/Hand</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="physical_deformity[]" id="def_fingers" value="Deformity in Fingers/Toes"><label for="def_fingers">Deformity in Fingers/Toes</label></div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label>12.2 Problems with:</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="checkbox" name="problems_with[]" id="prob_behavior" value="Behavior"><label for="prob_behavior">Behavior</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="problems_with[]" id="prob_speaking" value="Speaking"><label for="prob_speaking">Speaking</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="problems_with[]" id="prob_hearing" value="Hearing"><label for="prob_hearing">Hearing</label></div>
                            <div class="checkbox-badge"><input type="checkbox" name="problems_with[]" id="prob_vision" value="Vision"><label for="prob_vision">Vision</label></div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>13.3 Left Handed:</label>
                        <div class="radio-group-badge">
                            <div class="checkbox-badge"><input type="radio" name="is_left_handed" id="left_yes" value="1"><label for="left_yes">Yes</label></div>
                            <div class="checkbox-badge"><input type="radio" name="is_left_handed" id="left_no" value="0"><label for="left_no">No</label></div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div style="display: flex; justify-content: center; margin-top: 40px; padding-top: 24px; border-top: 3px solid #e2e8f0;">
            <button type="submit" class="btn btn-theme" style="padding: 18px 64px; font-weight: 800; border-radius: 12px; font-size: 18px; box-shadow: 0 6px 20px var(--theme-shadow); background: #16a34a; border-color: #16a34a; letter-spacing: 0.5px;"><i class="fas fa-save mr-3"></i> Save Changes</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
@if(isset($record))
document.addEventListener('DOMContentLoaded', function() {
    const recordData = @json($record);

    // Mother tongue Others
    if (recordData.mother_tongue === 'Others' && recordData.mother_tongue_other) {
        document.getElementById('mt_others').checked = true;
        document.getElementById('mt_others_specify').style.display = 'inline-block';
        document.getElementById('mt_others_specify').value = recordData.mother_tongue_other;
    }

    // Dynamic contact arrays
    const contactFields = ['mother_contact_home', 'mother_contact_work', 'father_contact_home', 'father_contact_work'];
    contactFields.forEach(key => {
        if (recordData[key]) {
            let numbers = recordData[key].split(', ');
            let wrappers = {
                'mother_contact_home': 'motherHomeWrapper',
                'mother_contact_work': 'motherWorkWrapper',
                'father_contact_home': 'fatherHomeWrapper',
                'father_contact_work': 'fatherWorkWrapper'
            };
            
            let wrapper = document.getElementById(wrappers[key]);
            if(!wrapper) return;
            wrapper.innerHTML = '';
            numbers.forEach((num, i) => {
                const div = document.createElement('div');
                div.className = 'contact-row';
                if(i === 0) {
                    div.innerHTML = '<input type="text" name="' + key + '[]" class="form-control" value="' + num + '"><button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow(\'' + wrappers[key] + '\', \'' + key + '[]\')">' + '<i class="fas fa-plus"></i></button>';
                } else {
                    div.innerHTML = '<input type="text" name="' + key + '[]" class="form-control" value="' + num + '"><button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-minus"></i></button>';
                }
                wrapper.appendChild(div);
            });
        }
    });

    // PSGC Map values
    document.getElementById('regionName').value = recordData.region_name || '';
    document.getElementById('provinceName').value = recordData.province_name || '';
    document.getElementById('cityName').value = recordData.municipality_name || '';
    document.getElementById('barangayName').value = recordData.child_barangay || '';

    // Form 2 fields
    var bo = document.querySelector('input[name="birth_order"]');
    if(bo) bo.value = recordData.birth_order || '';
    var od = document.querySelector('input[name="other_dialects"]');
    if(od) od.value = recordData.other_dialects || '';
    var hc = document.querySelector('input[name="height_cm"]');
    if(hc) hc.value = recordData.height_cm || '';
    var wk = document.querySelector('input[name="weight_kg"]');
    if(wk) wk.value = recordData.weight_kg || '';

    // Place of birth
    if(recordData.place_of_birth_type) {
        document.querySelectorAll('input[name="place_of_birth_type"]').forEach(r => { if(r.value === recordData.place_of_birth_type) r.checked = true; });
    }
    // Mother tongue radio
    if(recordData.mother_tongue && recordData.mother_tongue !== 'Others') {
        document.querySelectorAll('input[name="mother_tongue"]').forEach(r => { if(r.value === recordData.mother_tongue) r.checked = true; });
    }
    // Child has items
    if(recordData.child_has_items) {
        recordData.child_has_items.split(', ').forEach(item => {
            var cb = document.querySelector('input[name="child_has_items[]"][value="' + item + '"]');
            if(cb) cb.checked = true;
            if(item === 'Others') document.getElementById('has_others_specify').style.display = 'inline-block';
        });
    }
    // Vaccination
    ['vac_bcg','vac_dpt','vac_polio','vac_hepa','vac_measles','vac_others'].forEach(v => {
        if(recordData[v]) {
            document.querySelectorAll('input[name="'+v+'"]').forEach(r => { if(r.value === recordData[v]) r.checked = true; });
        }
    });
    // Physical attributes
    if(recordData.physical_deformity) {
        recordData.physical_deformity.split(', ').forEach(d => {
            var cb = document.querySelector('input[name="physical_deformity[]"][value="'+d+'"]');
            if(cb) cb.checked = true;
        });
    }
    if(recordData.problems_with) {
        recordData.problems_with.split(', ').forEach(p => {
            var cb = document.querySelector('input[name="problems_with[]"][value="'+p+'"]');
            if(cb) cb.checked = true;
        });
    }
    if(recordData.is_left_handed !== null) {
        document.querySelectorAll('input[name="is_left_handed"]').forEach(r => { if(r.value == recordData.is_left_handed) r.checked = true; });
    }

    // Trigger theme update
    changeTheme(recordData.child_sex);

    // Snapshot original form state AFTER data population (do NOT set isDirty here)
    setTimeout(function() { originalFormState = serializeForm(); }, 200);
});
@endif

function changeTheme(sex) {
    if(sex === 'Male') {
        document.body.setAttribute('data-theme', 'male');
    } else if(sex === 'Female') {
        document.body.setAttribute('data-theme', 'female');
    } else {
        document.body.removeAttribute('data-theme');
    }
}

function formatDateInput(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length > 2) value = value.slice(0, 2) + '/' + value.slice(2);
    if (value.length > 5) value = value.slice(0, 5) + '/' + value.slice(5, 9);
    input.value = value;
}

function calculateAge() {
    let birthdateInput = document.getElementById('birthdateInput').value;
    if(!birthdateInput) return;
    let dob;
    // Handle YYYY-MM-DD or YYYY-MM-DD HH:MM:SS (from DB)
    if(birthdateInput.match(/^\d{4}-/)) {
        dob = new Date(birthdateInput.split(' ')[0] + 'T00:00:00');
    } else if(birthdateInput.length >= 10 && birthdateInput.includes('/')) {
        // Handle MM/DD/YYYY
        let parts = birthdateInput.split('/');
        dob = new Date(parts[2], parts[0] - 1, parts[1]);
    } else {
        return;
    }
    if(isNaN(dob.getTime())) return;
    let today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }
    if(!isNaN(age)) {
        document.getElementById('ageInput').value = age < 0 ? 0 : age;
    }
}

function showValidationModal(msg) {
    document.getElementById('validationMsg').innerHTML = msg || 'Please fill out all required fields marked with <strong>*</strong> before proceeding.';
    document.getElementById('validationModal').classList.add('show');
}
function closeValidationModal() {
    document.getElementById('validationModal').classList.remove('show');
}

// ---------- Smart Dirty Form Tracking ----------
// Snapshot the original form state; only warn if current state differs from original.
let originalFormState = '';
let pendingHref = null;
let isSubmitting = false;

function serializeForm() {
    const form = document.getElementById('eccdForm');
    if (!form) return '';
    const data = new FormData(form);
    const parts = [];
    for (const [key, value] of data.entries()) {
        if (key === '_token' || key === '_method') continue;
        parts.push(key + '=' + value);
    }
    // Also capture checked radio/checkbox state
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => {
        parts.push(el.name + ':' + el.checked);
    });
    return parts.sort().join('&');
}

function isFormDirty() {
    if (!originalFormState) return false; // not yet initialised
    return serializeForm() !== originalFormState;
}

function switchToForm(num) {
    if(num === 2) {
        document.getElementById('form1').style.display = 'none';
        document.getElementById('form2').style.display = 'block';
        document.getElementById('tab_form1').classList.remove('active');
        document.getElementById('tab_form2').classList.add('active');

        // Sync data to Form 2
        var ln = document.querySelector('input[name="child_last_name"]');
        if(ln) document.getElementById('f2_last_name').value = ln.value;
        var fn = document.querySelector('input[name="child_first_name"]');
        if(fn) document.getElementById('f2_first_name').value = fn.value;
        var mn = document.querySelector('input[name="child_middle_name"]');
        if(mn) document.getElementById('f2_middle_name').value = mn.value || '';
        document.getElementById('f2_dob').value = document.getElementById('birthdateInput').value;
        document.getElementById('f2_age').value = document.getElementById('ageInput').value;
        document.getElementById('f2_sex').value = document.getElementById('sexSelect').value;

        var regChecked = document.querySelector('input[name="is_registered"]:checked');
        if(regChecked) {
            if(regChecked.value === "1") { document.getElementById('f2_reg_yes').checked = true; }
            else { document.getElementById('f2_reg_no').checked = true; }
        }
    } else {
        document.getElementById('form2').style.display = 'none';
        document.getElementById('form1').style.display = 'block';
        document.getElementById('tab_form2').classList.remove('active');
        document.getElementById('tab_form1').classList.add('active');
    }
    window.scrollTo(0, 0);
}

document.addEventListener('DOMContentLoaded', function() {
    // Toggle Others
    document.querySelectorAll('input[name="mother_tongue"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('mt_others_specify').style.display = document.getElementById('mt_others').checked ? 'inline-block' : 'none';
        });
    });
    
    document.getElementById('has_others').addEventListener('change', function() {
        document.getElementById('has_others_specify').style.display = this.checked ? 'inline-block' : 'none';
    });

    // Uncheckable Radio Buttons
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('click', function(e) {
            if (this.previousChecked) {
                this.checked = false;
                this.previousChecked = false;
                this.dispatchEvent(new Event('change'));
            } else {
                document.querySelectorAll(`input[type="radio"][name="${this.name}"]`).forEach(r => r.previousChecked = false);
                this.previousChecked = true;
            }
        });
    });

    document.getElementById('eccdForm').addEventListener('submit', () => {
        isSubmitting = true;
    });

    // Intercept in-page back/link clicks with custom modal
    document.querySelectorAll('a.btn-outline, a[title="Back"]').forEach(link => {
        link.addEventListener('click', function(e) {
            if(isFormDirty()) {
                e.preventDefault();
                pendingHref = this.href;
                document.getElementById('discardModal').classList.add('show');
            }
        });
    });
    
    // Fix page-header height
    const header = document.querySelector('.page-header');
    if(header) {
        header.style.minHeight = 'auto';
    }

    // Form 2 Validation Override
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const form2 = document.getElementById('form2');
        if (form2.style.display === 'none') return; // Handled by next button
        
        const requiredInputs = form2.querySelectorAll('input[required]:not([type="radio"]):not([type="checkbox"]), select[required]');
        let isValid = true;
        let firstInvalid = null;
        
        requiredInputs.forEach(input => {
            if(!input.value) {
                isValid = false;
                input.style.borderColor = '#ef4444';
                if(!firstInvalid) firstInvalid = input;
            } else {
                input.style.borderColor = '#cbd5e1';
            }
        });

        const radioGroups = ['place_of_birth_type', 'mother_tongue'];
        radioGroups.forEach(group => {
            if(!document.querySelector(`input[name="${group}"]:checked`)) {
                isValid = false;
                if(!firstInvalid) firstInvalid = document.querySelector(`input[name="${group}"]`);
            }
        });

        if(!isValid) {
            e.preventDefault();
            showValidationModal('Please fill out all required fields marked with <strong>*</strong> in Form 2 before submitting.');
            if(firstInvalid) firstInvalid.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
    });
});

// Catch browser back button, tab close, page refresh
window.addEventListener('beforeunload', function(e) {
    if(isFormDirty() && !isSubmitting) {
        e.preventDefault();
        e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        return e.returnValue;
    }
});

function closeDiscardModal() { document.getElementById('discardModal').classList.remove('show'); }
function confirmDiscard() { originalFormState = serializeForm(); if(pendingHref) window.location.href = pendingHref; }

function goToNextForm() {
    // Basic validation check for form 1
    const form1 = document.getElementById('form1');
    const requiredInputs = form1.querySelectorAll('input[required]:not([type="radio"]):not([type="checkbox"]), select[required]');
    let isValid = true;
    let firstInvalid = null;
    
    requiredInputs.forEach(input => {
        if(!input.value) {
            isValid = false;
            input.style.borderColor = '#ef4444';
            if(!firstInvalid) firstInvalid = input;
            input.style.borderColor = '#cbd5e1';
        }
    });

    if(!document.querySelector('input[name="is_registered"]:checked')) {
        isValid = false;
        if(!firstInvalid) firstInvalid = document.querySelector('input[name="is_registered"]');
    }

    if(isValid) {
        switchToForm(2);
    } else {
        showValidationModal('Please fill out all required fields marked with <strong>*</strong> in Form 1 before proceeding to Form 2.');
        if(firstInvalid) {
            firstInvalid.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
    }
}

function goToPrevForm() {
    switchToForm(1);
}

function addContactRow(wrapperId, inputName) {
    const wrapper = document.getElementById(wrapperId);
    const div = document.createElement('div');
    div.className = 'contact-row';
    div.innerHTML = `
        <input type="text" name="${inputName}" class="form-control">
        <button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-minus"></i></button>
    `;
    wrapper.appendChild(div);
}
</script>

@include('partials.psgc_script')
@endpush
