@extends('layouts.app')
@section('title', 'ECCD Registration Form')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route('eccd.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0; transition: all 0.5s ease;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: var(--theme-dark) !important; color: #fff; box-shadow: 0 4px 15px var(--theme-shadow); transition: background 0.8s ease, box-shadow 0.8s ease;">
        <i class="fas fa-cube" style="font-size: 28px;"></i>
    </div>
    <div>
        <h2 id="themeHeader" style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">ECCD Registration Form</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Early Childhood Care & Development</p>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Dashboard Topbar Match */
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

/* Registration radio button styles */
.radio-group-badge { display: flex; gap: 10px; flex-wrap: wrap; }
.radio-badge { position: relative; }
.radio-badge input[type="radio"] { opacity: 0; position: absolute; width: 0; height: 0; }
.radio-badge label { display: inline-block; padding: 8px 24px; border-radius: 50px; font-weight: 700; cursor: pointer; transition: all 0.3s; border: 2px solid transparent; background: #e2e8f0; color: #64748b; margin: 0; font-size: 14px; }
.radio-badge.yes input[type="radio"]:checked + label, .radio-badge.green input[type="radio"]:checked + label { background: #dcfce7; color: #166534; border-color: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.2); }
.radio-badge.no input[type="radio"]:checked + label, .radio-badge.red input[type="radio"]:checked + label { background: #fee2e2; color: #991b1b; border-color: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2); }

/* Checkbox and specific box selection styles */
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

/* Custom Box Themes */
.box-mother { border-color: #fbcfe8; }
.box-mother .section-header { background: #fdf2f8; color: #be185d; border-bottom-color: #fbcfe8; }
.box-father { border-color: #bfdbfe; }
.box-father .section-header { background: #eff6ff; color: #1d4ed8; border-bottom-color: #bfdbfe; }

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

<!-- Validation Modal -->
<div class="validation-overlay" id="validationModal">
    <div class="validation-box">
        <div class="val-icon"><i class="fas fa-exclamation-circle"></i></div>
        <h3>Missing Required Fields</h3>
        <p id="validationMsg">Please fill out all required fields marked with <strong>*</strong> before proceeding.</p>
        <button class="btn-ok" onclick="closeValidationModal()">Got it</button>
    </div>
</div>

<form method="POST" action="{{ route('eccd.store') }}" id="eccdForm" novalidate>
    @csrf

    <!-- Form 1 -->
    <div id="form1">
        <!-- Identifying Information -->
        <div class="section-card">
            <div class="section-header"><i class="fas fa-child theme-icon-text"></i> Child Information</div>
            <div class="section-body">
                <div class="form-grid-3">
                    <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="child_first_name" class="form-control" required></div>
                    <div class="form-group"><label>Middle Name</label><input type="text" name="child_middle_name" class="form-control"></div>
                    <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="child_last_name" class="form-control" required></div>
                </div>

                <div class="form-grid-3">
                    <div class="form-group"><label>Date of Birth <span class="text-danger">*</span></label><input type="text" name="child_birthdate" id="birthdateInput" class="form-control" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calculateAge()"></div>
                    <div class="form-group"><label>Age <span class="text-danger">*</span></label><input type="text" name="child_age" id="ageInput" class="form-control" required readonly style="background: #f1f5f9; cursor: not-allowed;"></div>
                    <div class="form-group"><label>Sex <span class="text-danger">*</span></label>
                        <select name="child_sex" id="sexSelect" class="form-control" required onchange="changeTheme(this.value)">
                            <option value="">Select Sex</option><option value="Male">Male</option><option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group"><label>First Language <span class="text-danger">*</span></label><input type="text" name="child_first_language" class="form-control" required></div>
                    <div class="form-group"><label>Second Language</label><input type="text" name="child_second_language" class="form-control"></div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Registered? <span class="text-danger">*</span></label>
                        <div class="radio-group-badge">
                            <div class="radio-badge yes">
                                <input type="radio" id="reg_yes" name="is_registered" value="1" required>
                                <label for="reg_yes"><i class="fas fa-check"></i> Yes</label>
                            </div>
                            <div class="radio-badge no">
                                <input type="radio" id="reg_no" name="is_registered" value="0">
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
                            <input type="hidden" id="regionName" name="region_name" value="">
                        </div>
                        <div class="form-group mb-0">
                            <label>Province <span class="text-danger">*</span></label>
                            <select id="provinceSelect" class="form-control" required></select>
                            <input type="hidden" id="provinceName" name="province_name" value="">
                        </div>
                        <div class="form-group mb-0">
                            <label>Municipality <span class="text-danger">*</span></label>
                            <select id="citySelect" class="form-control" required></select>
                            <input type="hidden" id="cityName" name="municipality_name" value="">
                        </div>
                    </div>
                    <div class="form-grid" style="margin-bottom: 0;">
                        <div class="form-group mb-0">
                            <label>Barangay <span class="text-danger">*</span></label>
                            <select id="barangaySelect" class="form-control" required></select>
                            <input type="hidden" id="barangayName" name="child_barangay" value="">
                        </div>
                        <div class="form-group mb-0"><label>House No. / Street / Sitio / Purok <span class="text-danger">*</span></label><input type="text" name="child_address" class="form-control" required></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="section-card">
            <div class="section-header"><i class="fas fa-user-shield theme-icon-text"></i> Guardian Information</div>
            <div class="section-body">
                <div class="form-grid-3">
                    <div class="form-group"><label>Guardian Name <span class="text-danger">*</span></label><input type="text" name="guardian_name" class="form-control" required></div>
                    <div class="form-group"><label>Relationship <span class="text-danger">*</span></label><input type="text" name="guardian_relationship" class="form-control" required></div>
                    <div class="form-group"><label>E-mail address</label><input type="email" name="guardian_email" class="form-control"></div>
                </div>

                <!-- Mother Box -->
                <div class="section-card box-mother" style="margin-top: 20px;">
                    <div class="section-header"><i class="fas fa-female"></i> Mother</div>
                    <div class="section-body">
                        <div class="form-grid-3">
                            <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="mother_name" class="form-control" required></div>
                            <div class="form-group"><label>Occupation <span class="text-danger">*</span></label><input type="text" name="mother_occupation" class="form-control" required></div>
                            <div class="form-group"><label>Address <span class="text-danger">*</span></label><input type="text" name="mother_address" class="form-control" required></div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Contact Number: Home</label>
                                <div id="motherHomeWrapper">
                                    <div class="contact-row">
                                        <input type="text" name="mother_contact_home[]" class="form-control">
                                        <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('motherHomeWrapper', 'mother_contact_home[]')"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Contact Number: Work</label>
                                <div id="motherWorkWrapper">
                                    <div class="contact-row">
                                        <input type="text" name="mother_contact_work[]" class="form-control">
                                        <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('motherWorkWrapper', 'mother_contact_work[]')"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Father Box -->
                <div class="section-card box-father">
                    <div class="section-header"><i class="fas fa-male"></i> Father</div>
                    <div class="section-body">
                        <div class="form-grid-3">
                            <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="father_name" class="form-control" required></div>
                            <div class="form-group"><label>Occupation <span class="text-danger">*</span></label><input type="text" name="father_occupation" class="form-control" required></div>
                            <div class="form-group"><label>Address <span class="text-danger">*</span></label><input type="text" name="father_address" class="form-control" required></div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Contact Number: Home</label>
                                <div id="fatherHomeWrapper">
                                    <div class="contact-row">
                                        <input type="text" name="father_contact_home[]" class="form-control">
                                        <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('fatherHomeWrapper', 'father_contact_home[]')"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Contact Number: Work</label>
                                <div id="fatherWorkWrapper">
                                    <div class="contact-row">
                                        <input type="text" name="father_contact_work[]" class="form-control">
                                        <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('fatherWorkWrapper', 'father_contact_work[]')"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="section-card" style="border-color: #f87171; margin-bottom: 0;">
                    <div class="section-header" style="background: #fef2f2; color: #b91c1c; border-bottom-color: #f87171;">
                        <i class="fas fa-ambulance"></i> In Case of Emergency, Please contact the following:
                    </div>
                    <div class="section-body">
                        <div class="form-grid">
                            <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="emergency_contact_name" class="form-control" required></div>
                            <div class="form-group"><label>Relationship <span class="text-danger">*</span></label><input type="text" name="emergency_contact_relationship" class="form-control" required></div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group"><label>Contact Number: Home</label><input type="text" name="emergency_contact_home" class="form-control"></div>
                            <div class="form-group"><label>Contact Number: Work</label><input type="text" name="emergency_contact_work" class="form-control"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
            <a href="{{ route('eccd.index') }}" class="btn btn-outline" style="padding: 12px 24px; font-weight: 700; border-radius: 8px;">Cancel</a>
            <button type="button" class="btn btn-theme" style="padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 10px var(--theme-shadow);" onclick="goToNextForm()">Next Form <i class="fas fa-arrow-right ml-2"></i></button>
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

        <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
            <button type="button" class="btn btn-outline" style="padding: 12px 24px; font-weight: 700; border-radius: 8px;" onclick="goToPrevForm()"><i class="fas fa-arrow-left mr-2"></i> Previous Form</button>
            <button type="submit" class="btn btn-theme" style="padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 16px; box-shadow: 0 4px 10px var(--theme-shadow); background: #16a34a; border-color: #16a34a;"><i class="fas fa-save mr-2"></i> Register</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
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
        } else {
            input.style.borderColor = '#cbd5e1';
        }
    });

    if(!document.querySelector('input[name="is_registered"]:checked')) {
        isValid = false;
        if(!firstInvalid) firstInvalid = document.querySelector('input[name="is_registered"]');
    }

    if(isValid) {
        // Sync Data to Form 2
        document.getElementById('f2_last_name').value = document.querySelector('input[name="child_last_name"]').value;
        document.getElementById('f2_first_name').value = document.querySelector('input[name="child_first_name"]').value;
        document.getElementById('f2_middle_name').value = document.querySelector('input[name="child_middle_name"]').value || '';
        document.getElementById('f2_dob').value = document.getElementById('birthdateInput').value;
        document.getElementById('f2_age').value = document.getElementById('ageInput').value;
        document.getElementById('f2_sex').value = document.getElementById('sexSelect').value;
        
        let isReg = document.querySelector('input[name="is_registered"]:checked').value;
        if(isReg === "1") {
            document.getElementById('f2_reg_yes').checked = true;
        } else {
            document.getElementById('f2_reg_no').checked = true;
        }

        document.getElementById('form1').style.display = 'none';
        document.getElementById('form2').style.display = 'block';
        window.scrollTo(0, 0);
    } else {
        showValidationModal('Please fill out all required fields marked with <strong>*</strong> in Form 1 before proceeding to Form 2.');
        if(firstInvalid) {
            firstInvalid.scrollIntoView({behavior: 'smooth', block: 'center'});
        }
    }
}

function goToPrevForm() {
    document.getElementById('form2').style.display = 'none';
    document.getElementById('form1').style.display = 'block';
    window.scrollTo(0, 0);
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
                // Dispatch change so other listeners (like Others toggler) can run
                this.dispatchEvent(new Event('change'));
            } else {
                document.querySelectorAll(`input[type="radio"][name="${this.name}"]`).forEach(r => r.previousChecked = false);
                this.previousChecked = true;
            }
        });
    });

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
</script>

@include('partials.psgc_script')
@endpush
