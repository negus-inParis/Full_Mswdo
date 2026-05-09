@extends('layouts.app')
@section('title', 'Edit Solo Parent Form')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <button type="button" onclick="handleBack()" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0; transition: all 0.5s ease;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </button>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: var(--theme-dark, #be185d) !important; color: #fff; box-shadow: 0 4px 15px var(--theme-shadow, rgba(190, 24, 93, 0.3)); transition: background 0.8s ease, box-shadow 0.8s ease;">
        <i class="fas fa-edit" style="font-size: 28px;"></i>
    </div>
    <div>
        <h2 id="themeHeader" style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Edit Solo Parent Record</h2>
        <p style="margin: 0; font-size: 16px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Case #{{ $record->case_number }}</p>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Dashboard Topbar Match */
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

:root {
    --theme-light: #ec4899;
    --theme-dark: #be185d;
    --theme-bg: #fdf2f8;
    --theme-border: #fbcfe8;
}

body[data-theme="male"] {
    --theme-light: #3b82f6;
    --theme-dark: #1d4ed8;
    --theme-bg: #eff6ff;
    --theme-border: #bfdbfe;
}

body[data-theme="others"] {
    --theme-light: #475569;
    --theme-dark: #0f172a;
    --theme-bg: #f8fafc;
    --theme-border: #e2e8f0;
}

.section-card { border: 2px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: border-color 0.5s ease; }
.section-header { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 16px 24px; font-weight: 800; color: #334155; font-size: 15px; letter-spacing: 0.5px; text-transform: uppercase; transition: all 0.5s ease; }
.section-body { padding: 24px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #475569; }
.form-control { width: 100%; border: 2px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; font-size: 14px; transition: border-color 0.2s, box-shadow 0.2s; background: #fff; }
.form-control:focus { border-color: var(--theme-dark); outline: none; box-shadow: 0 0 0 3px var(--theme-border); }
.contact-row { display: flex; gap: 10px; margin-bottom: 10px; }
.remove-contact-btn { background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 0 16px; cursor: pointer; font-weight: bold; }
.family-row input, .family-row select { padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; width: 100%; font-size: 13px; }

.theme-icon-text { color: var(--theme-dark); transition: color 0.5s ease; }
.btn-theme { background: var(--theme-dark); border-color: var(--theme-dark); transition: all 0.5s ease; color: #fff; }
.btn-theme:hover { background: var(--theme-light); border-color: var(--theme-light); color: #fff;}

/* Validation/Discard Modal */
.validation-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.validation-overlay.show { opacity: 1; pointer-events: auto; }
.validation-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.2); }
.validation-box h3 { margin: 0 0 12px; font-size: 20px; }
.validation-box p { color: #64748b; margin: 0 0 20px; font-size: 14px; }
</style>
@endpush

@section('content')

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
<form method="POST" action="{{ route('solo-parent.update', $record->solo_id) }}" id="soloParentForm" novalidate>
    @csrf
    @method('PUT')

    <div class="form-group" style="margin-bottom: 24px; max-width: 400px;">
        <label style="font-size: 16px;" class="theme-icon-text">Case Number <span class="text-danger">*</span></label>
        <input type="text" name="case_number" class="form-control" value="{{ $record->case_number }}" required style="font-size: 18px; font-weight: bold; border-width: 3px; border-color: var(--theme-dark); transition: border-color 0.5s ease;">
    </div>

    <!-- I. IDENTIFYING INFORMATION -->
    <div class="section-card">
        <div class="section-header"><i class="fas fa-id-card theme-icon-text"></i> I. Identifying Information</div>
        <div class="section-body">
            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 130px;">
                <div class="form-group"><label>First Name <span class="text-danger">*</span></label><input type="text" name="first_name" class="form-control" value="{{ $record->first_name }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ $record->middle_name }}"></div>
                <div class="form-group"><label>Last Name <span class="text-danger">*</span></label><input type="text" name="last_name" class="form-control" value="{{ $record->last_name }}" required></div>
                <div class="form-group"><label>Suffix (if male)</label><input type="text" name="suffix" class="form-control" value="{{ $record->suffix }}" placeholder="e.g. Jr, Sr"></div>
            </div>

            <div class="form-grid-3">
                <div class="form-group"><label>Date of Birth <span class="text-danger">*</span></label><input type="text" name="birthdate" class="form-control" value="{{ $record->birthdate?->format('m/d/Y') }}" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></div>
                <div class="form-group"><label>Sex <span class="text-danger">*</span></label>
                    <select name="sex" id="sexSelect" class="form-control" required>
                        <option value="">Select Sex</option>
                        <option value="Male" {{ $record->sex == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $record->sex == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Others" {{ $record->sex == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                </div>
                <div class="form-group"><label>Place of Birth <span class="text-danger">*</span></label><input type="text" name="place_of_birth" class="form-control" value="{{ $record->place_of_birth }}" required></div>
            </div>

            <div style="border: 2px solid #e2e8f0; padding: 16px; border-radius: 8px; background: #f8fafc; margin-bottom: 20px;">
                <h4 style="font-size: 13px; font-weight: 800; color: #475569; margin: 0 0 12px 0; text-transform: uppercase;"><i class="fas fa-map-marker-alt"></i> Present Address</h4>
                <div class="form-grid-3" style="margin-bottom: 16px;">
                    <div class="form-group mb-0">
                        <label>Region <span class="text-danger">*</span></label>
                        <select id="regionSelect" class="form-control" required></select>
                        <input type="hidden" id="regionName" name="region_name" value="{{ $record->region }}">
                    </div>
                    <div class="form-group mb-0">
                        <label>Province <span class="text-danger">*</span></label>
                        <select id="provinceSelect" class="form-control" required></select>
                        <input type="hidden" id="provinceName" name="province_name" value="{{ $record->province }}">
                    </div>
                    <div class="form-group mb-0">
                        <label>Municipality <span class="text-danger">*</span></label>
                        <select id="citySelect" class="form-control" required></select>
                        <input type="hidden" id="cityName" name="municipality_name" value="{{ $record->municipality }}">
                    </div>
                </div>
                <div class="form-grid" style="margin-bottom: 0;">
                    <div class="form-group mb-0">
                        <label>Barangay <span class="text-danger">*</span></label>
                        <select id="barangaySelect" class="form-control" required></select>
                        <input type="hidden" id="barangayName" name="barangay" value="{{ $record->barangay }}">
                    </div>
                    <div class="form-group mb-0"><label>Purok / Sitio <span class="text-danger">*</span></label><input type="text" name="purok" class="form-control" value="{{ $record->purok }}" required></div>
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group"><label>Educational Attainment <span class="text-danger">*</span></label><input type="text" name="educational_attainment" class="form-control" value="{{ $record->educational_attainment }}" required></div>
                <div class="form-group"><label>Civil Status <span class="text-danger">*</span></label>
                    <select name="civil_status" class="form-control" required>
                        <option value="">Select</option>
                        @foreach(['Single', 'Married', 'Widowed', 'Separated', 'Live-in'] as $c)
                            <option value="{{ $c }}" {{ $record->civil_status == $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="{{ $record->religion }}"></div>
            </div>

            <div class="form-grid-3">
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ $record->occupation }}"></div>
                <div class="form-group"><label>Company/Agency</label><input type="text" name="company_agency" class="form-control" value="{{ $record->company_agency }}"></div>
                <div class="form-group"><label>Monthly Income (₱) <span class="text-danger">*</span></label><input type="number" step="0.01" name="monthly_income" class="form-control" value="{{ $record->monthly_income }}" required></div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Contact Numbers <span class="text-danger">*</span></label>
                    <div id="contactNumbersWrapper">
                        @if($record->contact_numbers && is_array($record->contact_numbers) && count($record->contact_numbers) > 0)
                            @foreach($record->contact_numbers as $i => $cn)
                            <div class="contact-row">
                                <input type="text" name="contact_numbers[]" class="form-control" value="{{ $cn }}" required placeholder="09XX-XXX-XXXX">
                                @if($i === 0)
                                <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('contactNumbersWrapper', 'contact_numbers[]')"><i class="fas fa-plus"></i></button>
                                @else
                                <button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                @endif
                            </div>
                            @endforeach
                        @else
                            <div class="contact-row">
                                <input type="text" name="contact_numbers[]" class="form-control" required placeholder="09XX-XXX-XXXX">
                                <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('contactNumbersWrapper', 'contact_numbers[]')"><i class="fas fa-plus"></i></button>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="form-group"><label>Email Address</label><input type="email" name="email_address" class="form-control" value="{{ $record->email_address }}" placeholder="example@email.com"></div>
            </div>
        </div>
    </div>

    <!-- II. FAMILY COMPOSITION -->
    <div class="section-card">
        <div class="section-header flex justify-between items-center" style="padding-right: 16px;">
            <div><i class="fas fa-users theme-icon-text"></i> II. Family Composition</div>
            <button type="button" class="btn btn-theme btn-sm" onclick="addFamilyRow()"><i class="fas fa-plus"></i> Add Member</button>
        </div>
        <div class="section-body" style="padding: 0; overflow-x: auto;">
            <table style="width: 100%; min-width: 1100px; border-collapse: collapse;" id="familyTable">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">First Name</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Middle Name</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Last Name</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Relationship</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b; width: 140px;">Birthday</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Civil Status</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Educ. Attainment</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Occupation</th>
                        <th style="padding: 12px; text-align: left; font-size: 12px; color: #64748b;">Income</th>
                        <th style="padding: 12px; width: 40px;"></th>
                    </tr>
                </thead>
                <tbody id="familyBody">
                    @forelse($record->familyCompositions as $idx => $fc)
                    <tr class="family-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][first_name]" value="{{ $fc->first_name }}"></td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][middle_name]" value="{{ $fc->middle_name }}"></td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][last_name]" value="{{ $fc->last_name }}"></td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][relationship]" value="{{ $fc->relationship }}"></td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][birth_date]" value="{{ $fc->birth_date?->format('m/d/Y') }}" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></td>
                        <td style="padding: 8px;">
                            <select name="family[{{ $idx }}][civil_status]">
                                <option value="">Select</option>
                                @foreach(['Single', 'Married', 'Widowed', 'Separated'] as $c)
                                    <option value="{{ $c }}" {{ $fc->civil_status == $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][educational_attainment]" value="{{ $fc->educational_attainment }}"></td>
                        <td style="padding: 8px;"><input type="text" name="family[{{ $idx }}][occupation]" value="{{ $fc->occupation }}"></td>
                        <td style="padding: 8px;"><input type="number" step="0.01" name="family[{{ $idx }}][monthly_income]" value="{{ $fc->monthly_income }}"></td>
                        <td style="padding: 8px; text-align: center;"><button type="button" class="remove-contact-btn" style="padding: 8px; width: 32px;" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- III. & IV. TEXT AREAS -->
    <div class="section-card">
        <div class="section-body">
            <div class="form-group mb-4">
                <label style="font-size: 14px;">III. Classification / Circumstances of being a solo parent <span class="text-danger">*</span></label>
                <textarea name="circumstances_of_being_solo_parent" class="form-control" rows="3" required>{{ $record->circumstances_of_being_solo_parent }}</textarea>
            </div>
            <div class="form-group mb-0">
                <label style="font-size: 14px;">IV. Needs / Problems of being a solo parent <span class="text-danger">*</span></label>
                <textarea name="needs_problems_of_solo_parent" class="form-control" rows="3" required>{{ $record->needs_problems_of_solo_parent }}</textarea>
            </div>
        </div>
    </div>

    <!-- V. EMERGENCY -->
    <div class="section-card" style="border-color: #fca5a5;">
        <div class="section-header" style="background: #fef2f2; color: #b91c1c; border-color: #fca5a5;"><i class="fas fa-ambulance"></i> V. In Case of Emergency</div>
        <div class="section-body">
            <div class="form-grid">
                <div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" name="emergency_name" class="form-control" value="{{ $record->emergency_name }}" required></div>
                <div class="form-group"><label>Relationship <span class="text-danger">*</span></label><input type="text" name="emergency_relationship" class="form-control" value="{{ $record->emergency_relationship }}" required></div>
            </div>
            <div class="form-group mb-4"><label>Address <span class="text-danger">*</span></label><input type="text" name="emergency_address" class="form-control" value="{{ $record->emergency_address }}" required></div>
            <div class="form-group">
                <label>Contact Number/s <span class="text-danger">*</span></label>
                <div id="emergencyContactNumbersWrapper">
                    @if($record->emergency_contact_numbers && is_array($record->emergency_contact_numbers) && count($record->emergency_contact_numbers) > 0)
                        @foreach($record->emergency_contact_numbers as $i => $cn)
                        <div class="contact-row">
                            <input type="text" name="emergency_contact_numbers[]" class="form-control" value="{{ $cn }}" required placeholder="09XX-XXX-XXXX">
                            @if($i === 0)
                            <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('emergencyContactNumbersWrapper', 'emergency_contact_numbers[]')"><i class="fas fa-plus"></i></button>
                            @else
                            <button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="contact-row">
                            <input type="text" name="emergency_contact_numbers[]" class="form-control" required placeholder="09XX-XXX-XXXX">
                            <button type="button" class="btn btn-theme" style="padding: 0 16px; font-weight: bold; border-radius: 8px;" onclick="addContactRow('emergencyContactNumbersWrapper', 'emergency_contact_numbers[]')"><i class="fas fa-plus"></i></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- SPD/SPO USE ONLY -->
    <div class="section-card" style="border: 2px solid #334155;">
        <div class="section-header flex justify-between items-center" style="background: #1e293b; color: #fff; border: none; padding-right: 16px;">
            <div><i class="fas fa-lock"></i> FOR SPD/SPO USE ONLY</div>
            <button type="button" id="unlockSpdBtn" class="btn btn-sm" style="background: #fff; color: #1e293b; font-weight: bold;"><i class="fas fa-unlock"></i> Unlock</button>
        </div>
        <div class="section-body" id="spdContainer" style="background: #f8fafc; opacity: 0.6; pointer-events: none;">
            <div class="form-grid">
                <div class="form-group">
                    <label>Status</label>
                    <select name="spd_status" class="form-control spd-input">
                        @foreach(['NEW', 'APPROVED', 'RENEWAL', 'DISAPPROVED'] as $s)
                            <option value="{{ $s }}" {{ $record->spd_status == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Solo Parent ID Number</label>
                    <input type="text" name="solo_parent_id_no" class="form-control spd-input" value="{{ $record->solo_parent_id_no }}">
                </div>
                <div class="form-group">
                    <label>Solo Parent Category</label>
                    <input type="text" name="solo_parent_category" class="form-control spd-input" value="{{ $record->solo_parent_category }}">
                </div>
                <div class="form-group">
                    <label>Date Issuance</label>
                    <input type="text" name="date_issuance" class="form-control spd-input" value="{{ $record->date_issuance?->format('m/d/Y') }}" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)">
                </div>
            </div>
        </div>
    </div>

    <div class="flex gap-2" style="margin-top: 30px;">
        <button type="submit" class="btn btn-theme" style="font-size: 18px; padding: 14px 32px; font-weight: bold;"><i class="fas fa-save"></i> Save Changes</button>
        <button type="button" onclick="handleBack()" class="btn btn-outline" style="font-size: 18px; padding: 14px 32px; font-weight: bold;">Cancel</button>
    </div>

</form>
@endsection

@push('scripts')
<script>
// Theme Easter Egg initialization based on existing record
document.addEventListener('DOMContentLoaded', function() {
    const sexSelect = document.getElementById('sexSelect');
    if(sexSelect.value) {
        const val = sexSelect.value.toLowerCase();
        if(val === 'male' || val === 'others') {
            document.body.setAttribute('data-theme', val);
        }
    }
});

// Theme Easter Egg onChange
document.getElementById('sexSelect').addEventListener('change', function() {
    const val = this.value.toLowerCase();
    if(val === 'male' || val === 'others') {
        document.body.setAttribute('data-theme', val);
    } else {
        document.body.removeAttribute('data-theme');
    }
});

// ========== Custom Validation & Dirty Form Tracking ==========
let originalFormState = '';
let pendingHref = null;
let isSubmitting = false;

function serializeForm() {
    const form = document.getElementById('soloParentForm');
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
        pendingHref = '{{ route("solo-parent.show", $record->solo_id) }}';
        document.getElementById('discardModal').classList.add('show');
    } else {
        window.location.href = '{{ route("solo-parent.show", $record->solo_id) }}';
    }
}

function closeDiscardModal() {
    document.getElementById('discardModal').classList.remove('show');
}

function confirmDiscard() {
    originalFormState = serializeForm();
    if (pendingHref) window.location.href = pendingHref;
}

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
    requestAnimationFrame(() => {
        tooltip.style.opacity = '1';
        tooltip.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
        if(tooltip) {
            tooltip.style.opacity = '0';
            setTimeout(() => tooltip.remove(), 300);
        }
    }, 4000);
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        originalFormState = serializeForm();
    }, 500);

    window.addEventListener('beforeunload', function (e) {
        if (!isSubmitting && isFormDirty()) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    document.getElementById('soloParentForm').addEventListener('invalid', function(e) {
        e.preventDefault();
    }, true);

    document.getElementById('soloParentForm').addEventListener('submit', function(e) {
        let firstInvalid = null;
        this.querySelectorAll(':invalid').forEach(field => {
            if (!firstInvalid) firstInvalid = field;
            field.style.boxShadow = '0 0 0 3px rgba(239,68,68,0.3)';
            field.style.borderColor = '#ef4444';
            
            let clearHighlight = function() {
                if (field.checkValidity()) {
                    field.style.boxShadow = '';
                    field.style.borderColor = '';
                    field.removeEventListener('input', clearHighlight);
                    field.removeEventListener('change', clearHighlight);
                }
            };
            field.addEventListener('input', clearHighlight);
            field.addEventListener('change', clearHighlight);
        });

        if (firstInvalid) {
            e.preventDefault();
            showTooltip(firstInvalid);
            return false;
        }

        isSubmitting = true;
    });
});

function addContactRow(wrapperId, inputName) {
    const wrapper = document.getElementById(wrapperId);
    const row = document.createElement('div');
    row.className = 'contact-row';
    row.innerHTML = `
        <input type="text" name="${inputName}" class="form-control" required placeholder="09XX-XXX-XXXX">
        <button type="button" class="remove-contact-btn" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
    wrapper.appendChild(row);
}

let familyIndex = 100;
function addFamilyRow() {
    const tbody = document.getElementById('familyBody');
    const tr = document.createElement('tr');
    tr.className = 'family-row';
    tr.style.borderBottom = '1px solid #f1f5f9';
    tr.innerHTML = `
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][first_name]"></td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][middle_name]"></td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][last_name]"></td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][relationship]"></td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][birth_date]" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></td>
        <td style="padding: 8px;">
            <select name="family[${familyIndex}][civil_status]">
                <option value="">Select</option><option value="Single">Single</option><option value="Married">Married</option><option value="Widowed">Widowed</option><option value="Separated">Separated</option>
            </select>
        </td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][educational_attainment]"></td>
        <td style="padding: 8px;"><input type="text" name="family[${familyIndex}][occupation]"></td>
        <td style="padding: 8px;"><input type="number" step="0.01" name="family[${familyIndex}][monthly_income]"></td>
        <td style="padding: 8px; text-align: center;"><button type="button" class="remove-contact-btn" style="padding: 8px; width: 32px;" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
    familyIndex++;
}

document.getElementById('unlockSpdBtn').addEventListener('click', function() {
    const container = document.getElementById('spdContainer');
    const isLocked = container.style.pointerEvents === 'none';
    
    if (isLocked) {
        container.style.pointerEvents = 'auto';
        container.style.opacity = '1';
        this.innerHTML = '<i class="fas fa-lock"></i> Lock';
    } else {
        container.style.pointerEvents = 'none';
        container.style.opacity = '0.6';
        this.innerHTML = '<i class="fas fa-unlock"></i> Unlock';
    }
});
</script>
<script>
/**
 * Auto-format a text input as MM/DD/YYYY while the user types.
 * 8 digits + 2 slashes = 10 visible characters (maxlength="10").
 * @param {HTMLInputElement} input
 */
function formatDateInput(input) {
    let v = input.value.replace(/\D/g, '');
    if (v.length > 2) v = v.slice(0, 2) + '/' + v.slice(2);
    if (v.length > 5) v = v.slice(0, 5) + '/' + v.slice(5);
    if (v.length > 10) v = v.slice(0, 10);
    input.value = v;
}
</script>

{{-- PSGC address-cascade script (has its own <script> wrapper — do NOT nest inside another <script>) --}}
@include('partials.psgc_script')
@endpush
