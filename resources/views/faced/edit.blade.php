@extends('layouts.app')
@section('title', 'Edit FACED Card')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('faced.show', $family->family_id) }}" style="width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:rgba(99,102,241,.08);color:#6366f1;text-decoration:none;transition:all .25s;border:1.5px solid rgba(99,102,241,.15);">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:52px;height:52px;display:flex;align-items:center;justify-content:center;border-radius:14px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 6px 16px rgba(79,70,229,.35);">
        <i class="fas fa-edit" style="font-size:20px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:24px;font-weight:800;color:var(--text-primary);letter-spacing:-.5px;">Edit FACED Card</h2>
        <p style="margin:0;font-size:13px;font-weight:600;color:var(--text-secondary);opacity:0.8;">{{ $family->last_name }}, {{ $family->first_name }} — #{{ $family->family_id }}</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}

.faced-section { border:2px solid #e2e8f0; border-radius:14px; margin-bottom:24px; overflow:hidden; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,.04); transition:border-color .3s; }
.faced-section:hover { border-color:#c7d2fe; }
.faced-section-header { background:linear-gradient(135deg,#f8fafc,#f1f5f9); border-bottom:2px solid #e2e8f0; padding:16px 24px; font-weight:800; color:#334155; font-size:14px; letter-spacing:.5px; text-transform:uppercase; display:flex; align-items:center; gap:10px; }
.faced-section-header .section-icon { width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px; }
.faced-section-body { padding:24px; }
.faced-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:18px; margin-bottom:18px; }
.faced-grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; margin-bottom:18px; }
.faced-grid-4 { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:18px; }
.faced-grid-7 { display:grid; grid-template-columns:repeat(7,1fr); gap:14px; margin-bottom:18px; }
.faced-grid:last-child, .faced-grid-3:last-child, .faced-grid-4:last-child, .faced-grid-7:last-child { margin-bottom:0; }

.fg label { display:block; margin-bottom:6px; font-weight:700; font-size:12.5px; color:#475569; letter-spacing:.2px; }
.fg label .req { color:#ef4444; font-weight:800; }
.fg label .fnum { display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:50%;background:#eef2ff;color:#6366f1;font-size:10px;font-weight:800;margin-right:4px; }
.fg .form-control { width:100%; border:2px solid #e2e8f0; border-radius:10px; padding:10px 14px; font-size:14px; transition:all .2s; background:#fff; color:#1e293b; font-weight:500; }
.fg .form-control:focus { border-color:#6366f1; outline:none; box-shadow:0 0 0 3px rgba(99,102,241,.12); }
.fg select.form-control { appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px; }
.fg .form-control[readonly] { background:#f1f5f9; color:#64748b; cursor:not-allowed; }
.fg .form-control.is-invalid { border-color:#ef4444; }
.field-hint { font-size:11px; color:#94a3b8; font-weight:500; margin-top:3px; }

.chk-group { display:flex; align-items:center; gap:10px; padding:10px 14px; background:#f8fafc; border:2px solid #e2e8f0; border-radius:10px; cursor:pointer; transition:all .2s; }
.chk-group:hover { border-color:#c7d2fe; background:#eef2ff; }
.chk-group input[type="checkbox"] { width:18px; height:18px; accent-color:#6366f1; cursor:pointer; flex-shrink:0; }
.chk-group .chk-label { font-size:14px; font-weight:600; color:#334155; }
.chk-inline-input { border:none!important; border-bottom:2px solid #cbd5e1!important; border-radius:0!important; padding:4px 8px!important; background:transparent!important; font-size:14px!important; flex:1; }
.chk-inline-input:focus { border-bottom-color:#6366f1!important; outline:none; box-shadow:none!important; }

.val-overlay { display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;justify-content:center;align-items:center;animation:fadeIn .2s ease; }
.val-overlay.show { display:flex; }
.val-box { background:#fff;border-radius:16px;padding:32px;max-width:440px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.3);animation:slideUp .3s ease; }
.val-box .val-icon { width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;background:#fef2f2;color:#ef4444;font-size:28px; }
.val-box h3 { margin:0 0 8px;font-size:20px;font-weight:800;color:#1e293b; }
.val-box p { margin:0 0 24px;color:#64748b;font-size:14px;line-height:1.6; }
.val-box .btn-ok { padding:12px 40px;border-radius:10px;font-weight:700;border:none;background:#6366f1;color:#fff;cursor:pointer;font-size:15px;transition:all .2s;box-shadow:0 4px 12px rgba(99,102,241,.3); }
.val-box .btn-ok:hover { transform:translateY(-1px);box-shadow:0 6px 16px rgba(99,102,241,.4); }
@keyframes fadeIn { from {opacity:0} to {opacity:1} }
@keyframes slideUp { from {transform:translateY(20px);opacity:0} to {transform:translateY(0);opacity:1} }
/* Member repeater */
.member-entry { background:linear-gradient(135deg,#fafbff,#f8fafc); border:2px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:14px; position:relative; transition:all .2s; }
.member-entry:hover { border-color:#c7d2fe; box-shadow:0 2px 8px rgba(99,102,241,.08); }
.member-entry .remove-member { position:absolute;top:12px;right:12px;width:30px;height:30px;border-radius:8px; background:#fef2f2;color:#ef4444;border:1.5px solid #fee2e2;cursor:pointer; display:flex;align-items:center;justify-content:center;font-size:12px;transition:all .2s; }
.member-entry .remove-member:hover { background:#ef4444;color:#fff;border-color:#ef4444;transform:scale(1.05); }
.member-number { font-size:11px;font-weight:800;color:#6366f1;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;display:flex;align-items:center;gap:6px; }
.member-number::before { content:'';width:6px;height:6px;border-radius:50%;background:#6366f1; }

/* Custom combobox styling */
.combobox-container { position:relative; width:100%; }
.combobox-input { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 12px center; padding-right:36px!important; }
.combobox-dropdown { position:absolute; top:100%; left:0; right:0; z-index:1000; background:#fff; border:2px solid #e2e8f0; border-top:none; border-radius:0 0 10px 10px; margin-top:-2px; max-height:160px; overflow-y:auto; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); display:none; }
.combobox-container.open .form-control { border-radius:10px 10px 0 0; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.12); }
.combobox-item { padding:8px 14px; font-size:13.5px; font-weight:600; color:#334155; cursor:pointer; transition:all 0.15s ease; text-align:left; }
.combobox-item:hover { background:#eef2ff; color:#4f46e5; }

@media (max-width:768px) { .faced-grid,.faced-grid-3,.faced-grid-4,.faced-grid-7 { grid-template-columns:1fr; } }
.btn-cancel { padding:12px 24px; border-radius:10px; font-weight:700; border:2px solid #e2e8f0; background:#fff; color:#475569; cursor:pointer; font-size:15px; transition:all .2s; }
.btn-cancel:hover { background:#f8fafc; border-color:#cbd5e1; }
.btn-confirm { padding:12px 24px; border-radius:10px; font-weight:700; border:none; background:#6366f1; color:#fff; cursor:pointer; font-size:15px; transition:all .2s; box-shadow:0 4px 12px rgba(99,102,241,.3); }
.btn-confirm:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(99,102,241,.4); }
.btn-confirm-delete { padding:12px 24px; border-radius:10px; font-weight:700; border:none; background:#ef4444; color:#fff; cursor:pointer; font-size:15px; transition:all .2s; box-shadow:0 4px 12px rgba(239,68,68,.3); }
.btn-confirm-delete:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(239,68,68,.4); }
.form-tab-bar { display: flex; gap: 12px; margin-bottom: 24px; }
.form-tab { flex: 1; padding: 14px; font-weight: 700; border-radius: 10px; font-size: 15px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; cursor: pointer; transition: all 0.3s; text-align: center; font-family:'Sora',sans-serif; }
.form-tab.active { background: rgba(99,102,241,.08); color: #6366f1; border-color: #c7d2fe; box-shadow: 0 4px 10px rgba(99,102,241,.12); }
.form-tab:hover:not(.active) { background: #e2e8f0; }
</style>
@endpush

@section('content')
@if($errors->any())
<div style="background:#fef2f2;border:1.5px solid #fee2e2;border-radius:12px;padding:14px 18px;margin-bottom:20px;color:#b91c1c;font-size:13px;">
    <strong><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>Please fix the following:</strong>
    <ul style="margin:6px 0 0;padding-left:20px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<!-- Validation Modal -->
<div class="val-overlay" id="validationModal">
    <div class="val-box">
        <div class="val-icon"><i class="fas fa-exclamation-circle"></i></div>
        <h3>Missing Required Fields</h3>
        <p id="validationMsg">Please fill out all required fields marked with <strong>*</strong> before updating.</p>
        <button class="btn-ok" onclick="document.getElementById('validationModal').classList.remove('show')">Got it</button>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="val-overlay" id="deleteConfirmationModal">
    <div class="val-box">
        <div class="val-icon" style="background:#fef2f2;color:#ef4444;"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>Delete Family Record</h3>
        <p>Are you sure you want to delete this family record? This action will soft-delete the record and it will no longer be visible.</p>
        <div style="display:flex;justify-content:center;gap:12px;margin-top:24px;">
            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="btn-confirm-delete" onclick="document.getElementById('deleteRecordForm').submit()">Delete Record</button>
        </div>
    </div>
</div>

<!-- Enter Key Confirmation Modal -->
<div class="val-overlay" id="enterConfirmModal">
    <div class="val-box">
        <div class="val-icon" style="background:#eef2ff;color:#6366f1;"><i class="fas fa-question-circle"></i></div>
        <h3>Done filling out?</h3>
        <p>You pressed Enter. Are you finished filling up the records and ready to save?</p>
        <div style="display:flex;justify-content:center;gap:12px;margin-top:24px;">
            <button type="button" class="btn-cancel" onclick="closeEnterConfirmModal()">No, Keep Editing</button>
            <button type="button" class="btn-confirm" onclick="submitFormFromModal()">Yes, Save Record</button>
        </div>
    </div>
</div>

<!-- Unsaved Changes Confirmation Modal -->
<div class="val-overlay" id="unsavedChangesModal">
    <div class="val-box">
        <div class="val-icon" style="background:#fff7ed;color:#ea580c;"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>Unsaved Changes</h3>
        <p>You have unsaved changes on this form. Are you sure you want to leave and discard your changes?</p>
        <div style="display:flex;justify-content:center;gap:12px;margin-top:24px;">
            <button type="button" class="btn-cancel" onclick="closeUnsavedChangesModal()">Stay on Page</button>
            <button type="button" class="btn-confirm" style="background:#ea580c;box-shadow:0 4px 12px rgba(234,88,12,.3);" id="confirmLeaveBtn">Leave & Discard</button>
        </div>
    </div>
</div>

@php
    $bd = old('birthdate', $family->birthdate ? $family->birthdate->format('m/d/Y') : '');
@endphp

<!-- Form Tabs -->
<div class="form-tab-bar">
    <button type="button" id="tab_faced" class="form-tab active" onclick="switchFormTab('faced')">
        <i class="fas fa-clipboard-list" style="margin-right:6px;"></i> FACED
    </button>
    <button type="button" id="tab_assistance" class="form-tab" onclick="switchFormTab('assistance')">
        <i class="fas fa-hand-holding-heart" style="margin-right:6px;"></i> Family Assistance Record
    </button>
</div>

<form method="POST" action="{{ route('faced.update', $family->family_id) }}" id="facedEditForm" novalidate>
    @csrf @method('PUT')

    <div id="facedProfileContent">

    {{-- ── SECTION I — LOCATION (1–6) ── --}}
    <div class="faced-section">
        <div class="faced-section-header">
            <div class="section-icon" style="background:rgba(16,185,129,.1);color:#10b981;"><i class="fas fa-map-marker-alt"></i></div>
            Section I — Location of the Affected Family
        </div>
        <div class="faced-section-body">
            <div class="faced-grid-3">
                <div class="fg">
                    <label><span class="fnum">1</span> Region <span class="req">*</span></label>
                    <select id="regionSelect" class="form-control" required><option value="">Loading regions...</option></select>
                    <input type="hidden" id="regionName" name="region" value="{{ old('region', $family->region) }}">
                    <input type="hidden" id="regionCode" name="region_code" value="{{ old('region_code', $family->region_code) }}">
                </div>
                <div class="fg">
                    <label><span class="fnum">2</span> Province <span class="req">*</span></label>
                    <select id="provinceSelect" class="form-control" required disabled><option value="">Select Region First</option></select>
                    <input type="hidden" id="provinceName" name="province" value="{{ old('province', $family->province) }}">
                    <input type="hidden" id="provinceCode" name="province_code" value="{{ old('province_code', $family->province_code) }}">
                </div>
                <div class="fg">
                    <label><span class="fnum">3</span> District <span class="req">*</span></label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $family->district) }}" placeholder="e.g. 1st District" required>
                </div>
            </div>
            <div class="faced-grid-3">
                <div class="fg">
                    <label><span class="fnum">4</span> City / Municipality <span class="req">*</span></label>
                    <select id="citySelect" class="form-control" required disabled><option value="">Select Province First</option></select>
                    <input type="hidden" id="cityName" name="city_municipality" value="{{ old('city_municipality', $family->city_municipality) }}">
                    <input type="hidden" id="cityCode" name="city_municipality_code" value="{{ old('city_municipality_code', $family->city_municipality_code) }}">
                </div>
                <div class="fg">
                    <label><span class="fnum">5</span> Barangay <span class="req">*</span></label>
                    <select id="barangaySelect" class="form-control" required disabled><option value="">Select City First</option></select>
                    <input type="hidden" id="barangayName" name="barangay" value="{{ old('barangay', $family->barangay) }}">
                    <input type="hidden" id="barangayCode" name="barangay_code" value="{{ old('barangay_code', $family->barangay_code) }}">
                </div>
                <div class="fg">
                    <label><span class="fnum">6</span> Evacuation Center / Site <span class="req">*</span></label>
                    <input type="text" name="evacuation_center" class="form-control" value="{{ old('evacuation_center', $family->evacuation_center) }}" required>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION II — HEAD OF THE FAMILY (7–24) ── --}}
    <div class="faced-section">
        <div class="faced-section-header">
            <div class="section-icon" style="background:rgba(99,102,241,.1);color:#6366f1;"><i class="fas fa-user-tie"></i></div>
            Section II — Head of the Family
        </div>
        <div class="faced-section-body">

            {{-- 7-10 --}}
            <div class="faced-grid-4">
                <div class="fg"><label><span class="fnum">7</span> Last Name <span class="req">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $family->last_name) }}" required></div>
                <div class="fg"><label><span class="fnum">8</span> First Name <span class="req">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $family->first_name) }}" required></div>
                <div class="fg"><label><span class="fnum">9</span> Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $family->middle_name) }}"></div>
                <div class="fg"><label><span class="fnum">10</span> Name Ext.</label><input type="text" name="name_extension" class="form-control" value="{{ old('name_extension', $family->name_extension) }}" placeholder="Jr., Sr., III"></div>
            </div>

            {{-- 11-13 --}}
            <div class="faced-grid-3">
                <div class="fg">
                    <label><span class="fnum">11</span> Birthdate <span class="req">*</span></label>
                    <input type="text" name="birthdate" id="birthdateInput" class="form-control" value="{{ $bd }}" required placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calculateAge()">
                    <div class="field-hint">Format: MM/DD/YYYY</div>
                </div>
                <div class="fg"><label><span class="fnum">12</span> Age <span style="color:#94a3b8;font-weight:500;font-size:11px;">(auto)</span></label><input type="text" name="age" id="ageInput" class="form-control" value="{{ old('age', $family->age) }}" readonly></div>
                <div class="fg"><label><span class="fnum">13</span> Birthplace</label><input type="text" name="birthplace" class="form-control" value="{{ old('birthplace', $family->birthplace) }}"></div>
            </div>

            {{-- 14-16 --}}
            <div class="faced-grid-3">
                <div class="fg">
                    <label><span class="fnum">14</span> Sex <span class="req">*</span></label>
                    <select name="sex" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option {{ old('sex', $family->sex)=='Male'?'selected':'' }}>Male</option>
                        <option {{ old('sex', $family->sex)=='Female'?'selected':'' }}>Female</option>
                    </select>
                </div>
                <div class="fg">
                    <label><span class="fnum">15</span> Civil Status <span class="req">*</span></label>
                    <select name="civil_status" class="form-control" required>
                        <option value="">-- Select --</option>
                        @foreach(['Single','Married','Widowed','Separated','Divorced','Live-in','Common Law','Annulled'] as $cs)
                        <option {{ old('civil_status', $family->civil_status)==$cs?'selected':'' }}>{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fg"><label><span class="fnum">16</span> Mother's Maiden Name</label><input type="text" name="mothers_maiden_name" class="form-control" value="{{ old('mothers_maiden_name', $family->mothers_maiden_name) }}"></div>
            </div>

            {{-- 17-19 --}}
            <div class="faced-grid-3">
                <div class="fg"><label><span class="fnum">17</span> Religion</label><input type="text" name="religion" class="form-control" value="{{ old('religion', $family->religion) }}"></div>
                <div class="fg"><label><span class="fnum">18</span> Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation', $family->occupation) }}"></div>
                <div class="fg">
                    <label><span class="fnum">19</span> Monthly Family Net Income</label>
                    <div style="display:flex;align-items:stretch;border:2px solid #e2e8f0;border-radius:10px;overflow:hidden;background:#fff;">
                        <span style="display:flex;align-items:center;padding:0 12px;background:#f1f5f9;color:#64748b;font-weight:800;font-size:14px;border-right:2px solid #e2e8f0;">₱</span>
                        <input type="text" name="monthly_income" id="monthlyIncomeInput" class="form-control" value="{{ old('monthly_income', $family->monthly_income ? number_format($family->monthly_income, 2) : '') }}" placeholder="0.00" style="border:none;border-radius:0;flex:1;" onfocus="unformatIncomeField(this)" onblur="formatIncomeField(this)" autocomplete="off">
                    </div>
                </div>
            </div>

            {{-- 20 --}}
            <div class="faced-grid">
                <div class="fg">
                    <label><span class="fnum">20</span> ID Card Type</label>
                    <select name="id_card_type" class="form-control">
                        <option value="">-- Select ID Type --</option>
                        @foreach(['Philippine National ID (PhilSys)','Voter\'s ID','Driver\'s License','PhilHealth ID','SSS ID','GSIS ID','TIN ID','Postal ID','PRC ID','Passport','Senior Citizen ID','PWD ID','OFW ID','Company ID','Student ID','Barangay Certificate','Other'] as $idt)
                        <option {{ old('id_card_type', $family->id_card_type)==$idt?'selected':'' }}>{{ $idt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fg"><label><span class="fnum">22</span> ID Card Number</label><input type="text" name="id_card_number" class="form-control" value="{{ old('id_card_number', $family->id_card_number) }}"></div>
            </div>

            {{-- 21 --}}
            <div class="faced-grid">
                <div class="fg"><label><span class="fnum">21</span> Contact Number (Primary)</label><input type="text" name="contact_primary" class="form-control" value="{{ old('contact_primary', $family->contact_primary) }}" placeholder="09XX-XXX-XXXX"></div>
                <div class="fg"><label>Contact Number (Alternative)</label><input type="text" name="contact_secondary" class="form-control" value="{{ old('contact_secondary', $family->contact_secondary) }}" placeholder="09XX-XXX-XXXX"></div>
            </div>

            {{-- 23 --}}
            <div style="margin-bottom:18px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <label style="margin:0;font-weight:700;font-size:12.5px;color:#475569;letter-spacing:.2px;"><span class="fnum">23</span> Permanent Address</label>
                    <button type="button" id="copyLocationBtn" style="padding:4px 10px;font-size:11px;font-weight:700;border:1.5px solid #c7d2fe;background:#eef2ff;color:#6366f1;border-radius:8px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:4px;" onmouseover="this.style.background='#6366f1';this.style.color='#fff'" onmouseout="this.style.background='#eef2ff';this.style.color='#6366f1'">
                        <i class="fas fa-copy" style="font-size:10px;"></i> Same as Family Location
                    </button>
                </div>
                <div class="faced-grid-7">
                    <div class="fg"><label style="font-size:11px;">House/Block/Lot No.</label><input type="text" name="perm_house_block_lot" class="form-control" value="{{ old('perm_house_block_lot', $family->perm_house_block_lot) }}"></div>
                    <div class="fg"><label style="font-size:11px;">Street</label><input type="text" name="perm_street" class="form-control" value="{{ old('perm_street', $family->perm_street) }}"></div>
                    <div class="fg"><label style="font-size:11px;">Subdivision/Village</label><input type="text" name="perm_subdivision" class="form-control" value="{{ old('perm_subdivision', $family->perm_subdivision) }}"></div>
                    <div class="fg">
                        <label style="font-size:11px;">Barangay</label>
                        <select name="perm_barangay" id="permBarangaySelect" class="form-control" data-existing="{{ old('perm_barangay', $family->perm_barangay) }}">
                            <option value="">Select City First</option>
                        </select>
                    </div>
                    <div class="fg"><label style="font-size:11px;">City/Municipality</label><input type="text" name="perm_city_municipality" id="permCityInput" class="form-control" value="{{ old('perm_city_municipality', $family->perm_city_municipality) }}"></div>
                    <div class="fg"><label style="font-size:11px;">Province</label><input type="text" name="perm_province" class="form-control" value="{{ old('perm_province', $family->perm_province) }}"></div>
                    <div class="fg"><label style="font-size:11px;">Zipcode</label><input type="text" name="perm_zipcode" id="permZipcode" class="form-control" value="{{ old('perm_zipcode', $family->perm_zipcode) }}" maxlength="4"></div>
                </div>
            </div>

            {{-- 24 --}}
            <div style="margin-bottom:0;">
                <label style="display:block;margin-bottom:10px;font-weight:700;font-size:12.5px;color:#475569;letter-spacing:.2px;"><span class="fnum">24</span> OTHERS</label>
                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <label class="chk-group" style="min-width:200px;">
                        <input type="checkbox" name="is_4ps_beneficiary" value="1" {{ old('is_4ps_beneficiary', $family->is_4ps_beneficiary) ? 'checked' : '' }}>
                        <span class="chk-label">4Ps Beneficiary</span>
                    </label>
                    <label class="chk-group" style="flex:1;min-width:320px;">
                        <input type="checkbox" name="is_ip" value="1" id="ipCheckbox" {{ old('is_ip', $family->is_ip) ? 'checked' : '' }} onchange="document.getElementById('ipEthnicity').disabled=!this.checked; if(!this.checked) document.getElementById('ipEthnicity').value='';">
                        <span class="chk-label" style="white-space:nowrap;">IP — Type of Ethnicity:</span>
                        <input type="text" name="ip_ethnicity" id="ipEthnicity" class="chk-inline-input" value="{{ old('ip_ethnicity', $family->ip_ethnicity) }}" placeholder="e.g. Ata-Manobo" {{ old('is_ip', $family->is_ip) ? '' : 'disabled' }}>
                    </label>
                </div>
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         25. FAMILY MEMBERS / COMPOSITION (REPEATER)
    ══════════════════════════════════════════════════════════════ --}}
    <div class="faced-section">
        <div class="faced-section-header" style="justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="section-icon" style="background:rgba(245,158,11,.1);color:#f59e0b;"><i class="fas fa-users"></i></div>
                <span class="fnum" style="width:24px;height:24px;font-size:11px;">25</span> Family Members / Composition
            </div>
            <button type="button" id="addMemberBtn" style="padding:8px 18px;border-radius:8px;border:2px solid #c7d2fe;background:#eef2ff;color:#6366f1;font-weight:700;font-size:12px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px;" onmouseover="this.style.background='#6366f1';this.style.color='#fff'" onmouseout="this.style.background='#eef2ff';this.style.color='#6366f1'">
                <i class="fas fa-plus" style="font-size:10px;"></i> Add Member
            </button>
        </div>
        <div class="faced-section-body" id="membersContainer">
            @php $memberIndex = 0; @endphp
            @foreach(old('members', $family->members) as $m)
                @php $memberIndex++; @endphp
                <div class="member-entry">
                    <div class="member-number">Member #{{ $memberIndex }}</div>
                    <button type="button" class="remove-member" onclick="this.parentElement.remove();checkEmpty();isDirty=true;"><i class="fas fa-times"></i></button>
                    <div class="faced-grid-4">
                        <div class="fg">
                            <label>Last Name</label>
                            <input type="text" name="members[{{ $memberIndex }}][last_name]" class="form-control" placeholder="Surname" value="{{ is_array($m) ? ($m['last_name'] ?? '') : $m->last_name }}">
                        </div>
                        <div class="fg">
                            <label>First Name</label>
                            <input type="text" name="members[{{ $memberIndex }}][first_name]" class="form-control" placeholder="Given name" value="{{ is_array($m) ? ($m['first_name'] ?? '') : $m->first_name }}">
                        </div>
                        <div class="fg">
                            <label>Middle Name</label>
                            <input type="text" name="members[{{ $memberIndex }}][middle_name]" class="form-control" placeholder="Optional" value="{{ is_array($m) ? ($m['middle_name'] ?? '') : $m->middle_name }}">
                        </div>
                        <div class="fg">
                            <label>Name Ext.</label>
                            <input type="text" name="members[{{ $memberIndex }}][suffix]" class="form-control" placeholder="Jr., Sr." value="{{ is_array($m) ? ($m['suffix'] ?? '') : $m->suffix }}">
                        </div>
                    </div>
                    <div class="faced-grid-4">
                        <div class="fg">
                            <label>Relation To Family Head</label>
                            @php
                                $rel = is_array($m) ? ($m['relationship'] ?? '') : $m->relationship;
                            @endphp
                            <div class="combobox-container">
                                <input type="text" name="members[{{ $memberIndex }}][relationship]" class="form-control combobox-input" placeholder="Select or type relation" value="{{ $rel }}" autocomplete="off">
                                <div class="combobox-dropdown">
                                    <div class="combobox-item">Spouse</div>
                                    <div class="combobox-item">Son</div>
                                    <div class="combobox-item">Daughter</div>
                                    <div class="combobox-item">Father</div>
                                    <div class="combobox-item">Mother</div>
                                    <div class="combobox-item">Brother</div>
                                    <div class="combobox-item">Sister</div>
                                    <div class="combobox-item">Grandchild</div>
                                    <div class="combobox-item">Grandson</div>
                                    <div class="combobox-item">Granddaughter</div>
                                    <div class="combobox-item">Grandparent</div>
                                    <div class="combobox-item">Son-in-law</div>
                                    <div class="combobox-item">Daughter-in-law</div>
                                    <div class="combobox-item">Father-in-law</div>
                                    <div class="combobox-item">Mother-in-law</div>
                                    <div class="combobox-item">Stepfather</div>
                                    <div class="combobox-item">Stepmother</div>
                                    <div class="combobox-item">Stepson</div>
                                    <div class="combobox-item">Stepdaughter</div>
                                    <div class="combobox-item">Relative</div>
                                    <div class="combobox-item">Other</div>
                                </div>
                            </div>
                        </div>
                        <div class="fg">
                            <label>Birthdate</label>
                            @php
                                $bdate = is_array($m) ? ($m['birthdate'] ?? '') : ($m->birthdate ? $m->birthdate->format('m/d/Y') : '');
                            @endphp
                            <input type="text" name="members[{{ $memberIndex }}][birthdate]" class="form-control" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calcMemberAge(this)" value="{{ $bdate }}">
                        </div>
                        <div class="fg">
                            <label>Age</label>
                            <input type="text" name="members[{{ $memberIndex }}][age]" class="form-control member-age" readonly value="{{ is_array($m) ? (!empty($m['age']) ? (int)$m['age'] : '') : ($m->age !== null ? (int)$m->age : '') }}">
                        </div>
                        <div class="fg">
                            <label>Sex</label>
                            @php
                                $sex = is_array($m) ? ($m['sex'] ?? '') : $m->sex;
                            @endphp
                            <select name="members[{{ $memberIndex }}][sex]" class="form-control">
                                <option value="">--</option>
                                <option {{ $sex == 'Male' ? 'selected' : '' }}>Male</option>
                                <option {{ $sex == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="faced-grid-4">
                        <div class="fg">
                            <label>Civil Status</label>
                            @php
                                $cs = is_array($m) ? ($m['civil_status'] ?? '') : $m->civil_status;
                            @endphp
                            <select name="members[{{ $memberIndex }}][civil_status]" class="form-control">
                                <option value="">--</option>
                                @foreach(['Single','Married','Widowed','Separated'] as $csOption)
                                    <option {{ $cs == $csOption ? 'selected' : '' }}>{{ $csOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fg">
                            <label>Education</label>
                            <input type="text" name="members[{{ $memberIndex }}][education]" class="form-control" placeholder="Highest attainment" value="{{ is_array($m) ? ($m['education'] ?? '') : $m->education }}">
                        </div>
                        <div class="fg">
                            <label>Occupation</label>
                            <input type="text" name="members[{{ $memberIndex }}][occupation]" class="form-control" placeholder="Current work" value="{{ is_array($m) ? ($m['occupation'] ?? '') : $m->occupation }}">
                        </div>
                        <div class="fg">
                            <label>Remarks</label>
                            <input type="text" name="members[{{ $memberIndex }}][remarks]" class="form-control" placeholder="Additional notes" value="{{ is_array($m) ? ($m['remarks'] ?? '') : $m->remarks }}">
                        </div>
                    </div>
                </div>
            @endforeach
            <div style="text-align:center;padding:28px 20px;color:#94a3b8;font-size:13px;display: {{ $memberIndex > 0 ? 'none' : 'block' }};" id="noMembersMsg">
                <i class="fas fa-user-plus" style="font-size:28px;margin-bottom:10px;display:block;opacity:.4;"></i>
                <div style="font-weight:600;">No family members added yet</div>
                <div style="font-size:12px;margin-top:4px;">Click "Add Member" to add household members</div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         26-28: VULNERABLE MEMBERS, HOUSE OWNERSHIP, SHELTER DAMAGE
    ══════════════════════════════════════════════════════════════ --}}
    <div class="faced-section">
        <div class="faced-section-header">
            <div class="section-icon" style="background:rgba(239,68,68,.1);color:#ef4444;"><i class="fas fa-shield-alt"></i></div>
            Vulnerability & Shelter Assessment
        </div>
        <div class="faced-section-body">

            {{-- 26. Vulnerable Family Members --}}
            <div style="margin-bottom:22px;">
                <label style="display:block;margin-bottom:12px;font-weight:700;font-size:12.5px;color:#475569;letter-spacing:.2px;"><span class="fnum">26</span> No. of Vulnerable Family Members</label>
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;">
                    <label class="chk-group">
                        <input type="checkbox" id="chkOlder" onchange="document.getElementById('vulnOlder').disabled=!this.checked; if(!this.checked){document.getElementById('vulnOlder').value='';}" {{ old('vuln_older_persons', $family->vuln_older_persons) !== null ? 'checked' : '' }}>
                        <span class="chk-label" style="white-space:nowrap;">No. of Older Persons:</span>
                        <input type="number" name="vuln_older_persons" id="vulnOlder" class="chk-inline-input" min="0" value="{{ old('vuln_older_persons', $family->vuln_older_persons) }}" placeholder="0" style="max-width:70px;" {{ old('vuln_older_persons', $family->vuln_older_persons) !== null ? '' : 'disabled' }}>
                    </label>
                    <label class="chk-group">
                        <input type="checkbox" id="chkPregnant" onchange="document.getElementById('vulnPregnant').disabled=!this.checked; if(!this.checked){document.getElementById('vulnPregnant').value='';}" {{ old('vuln_pregnant_women', $family->vuln_pregnant_women) !== null ? 'checked' : '' }}>
                        <span class="chk-label" style="white-space:nowrap;">No. of Pregnant Women:</span>
                        <input type="number" name="vuln_pregnant_women" id="vulnPregnant" class="chk-inline-input" min="0" value="{{ old('vuln_pregnant_women', $family->vuln_pregnant_women) }}" placeholder="0" style="max-width:70px;" {{ old('vuln_pregnant_women', $family->vuln_pregnant_women) !== null ? '' : 'disabled' }}>
                    </label>
                    <label class="chk-group">
                        <input type="checkbox" id="chkLactating" onchange="document.getElementById('vulnLactating').disabled=!this.checked; if(!this.checked){document.getElementById('vulnLactating').value='';}" {{ old('vuln_lactating_women', $family->vuln_lactating_women) !== null ? 'checked' : '' }}>
                        <span class="chk-label" style="white-space:nowrap;">No. of Lactating Women:</span>
                        <input type="number" name="vuln_lactating_women" id="vulnLactating" class="chk-inline-input" min="0" value="{{ old('vuln_lactating_women', $family->vuln_lactating_women) }}" placeholder="0" style="max-width:70px;" {{ old('vuln_lactating_women', $family->vuln_lactating_women) !== null ? '' : 'disabled' }}>
                    </label>
                    <label class="chk-group">
                        <input type="checkbox" id="chkPwd" onchange="document.getElementById('vulnPwd').disabled=!this.checked; if(!this.checked){document.getElementById('vulnPwd').value='';}" {{ old('vuln_pwds_medical', $family->vuln_pwds_medical) !== null ? 'checked' : '' }}>
                        <span class="chk-label" style="white-space:nowrap;">No. of PWDs (Medical):</span>
                        <input type="number" name="vuln_pwds_medical" id="vulnPwd" class="chk-inline-input" min="0" value="{{ old('vuln_pwds_medical', $family->vuln_pwds_medical) }}" placeholder="0" style="max-width:70px;" {{ old('vuln_pwds_medical', $family->vuln_pwds_medical) !== null ? '' : 'disabled' }}>
                    </label>
                </div>
            </div>

            <hr style="border:none;border-top:2px solid #e2e8f0;margin:22px 0;">

            {{-- 27. House Ownership --}}
            <div style="margin-bottom:22px;">
                <label style="display:block;margin-bottom:12px;font-weight:700;font-size:12.5px;color:#475569;letter-spacing:.2px;"><span class="fnum">27</span> House Ownership</label>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    @foreach(['Owner','Renter','Sharer'] as $ho)
                    <label class="chk-group" style="min-width:140px;">
                        <input type="radio" name="house_ownership" value="{{ $ho }}" style="width:18px;height:18px;accent-color:#6366f1;cursor:pointer;" {{ old('house_ownership', $family->house_ownership)==$ho?'checked':'' }}>
                        <span class="chk-label">{{ $ho }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <hr style="border:none;border-top:2px solid #e2e8f0;margin:22px 0;">

            {{-- 28. Shelter Damage Classification --}}
            <div>
                <label style="display:block;margin-bottom:12px;font-weight:700;font-size:12.5px;color:#475569;letter-spacing:.2px;"><span class="fnum">28</span> Shelter Damage Classification</label>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    @foreach(['Partially Damaged','Totally Damaged'] as $sd)
                    <label class="chk-group" style="min-width:200px;">
                        <input type="radio" name="shelter_damage" value="{{ $sd }}" style="width:18px;height:18px;accent-color:#6366f1;cursor:pointer;" {{ old('shelter_damage', $family->shelter_damage)==$sd?'checked':'' }}>
                        <span class="chk-label">{{ $sd }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- ── REMARKS ── --}}
    <div class="faced-section">
        <div class="faced-section-header">
            <div class="section-icon" style="background:rgba(100,116,139,.1);color:#64748b;"><i class="fas fa-sticky-note"></i></div>
            Remarks
        </div>
        <div class="faced-section-body">
            <div class="fg">
                <textarea name="remarks" class="form-control" rows="3" placeholder="Additional notes or observations (optional)" style="resize:vertical;min-height:80px;">{{ old('remarks', $family->remarks) }}</textarea>
            </div>
        </div>
    </div>

    </div> <!-- end facedProfileContent -->

    <div id="familyAssistanceContent" style="display:none;">
        <div class="faced-section">
            <div class="faced-section-header" style="justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="section-icon" style="background:rgba(99,102,241,.1);color:#6366f1;"><i class="fas fa-hand-holding-heart"></i></div>
                    Family Assistance Record
                </div>
                <button type="button" id="addAssistanceBtn" style="padding:8px 18px;border-radius:8px;border:2px solid #c7d2fe;background:#eef2ff;color:#6366f1;font-weight:700;font-size:12px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px;" onmouseover="this.style.background='#6366f1';this.style.color='#fff'" onmouseout="this.style.background='#eef2ff';this.style.color='#6366f1'">
                    <i class="fas fa-plus" style="font-size:10px;"></i> Add Record
                </button>
            </div>
            <div class="faced-section-body" style="padding: 0; overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: collapse; margin: 0; font-family:'DM Sans',sans-serif;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; background: #f8fafc;">
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; width: 140px;">Date</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; min-width: 165px;">Receiving Family Member</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; min-width: 155px;">Emergency/Disaster</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; min-width: 155px;">Assistance</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; width: 95px;">Unit</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; width: 95px;">Quantity</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; width: 120px;">Cost</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 800; min-width: 145px;">Provider</th>
                            <th style="padding: 12px 16px; width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody id="assistanceContainer">
                        @php $astIndex = 0; @endphp
                        @foreach(old('assistance', $family->assistance) as $a)
                            @php $astIndex++; @endphp
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][date]" class="form-control" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" value="{{ is_array($a) ? ($a['date'] ?? '') : ($a->date ? $a->date->format('m/d/Y') : '') }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][receiving_member]" class="form-control" placeholder="Name" value="{{ is_array($a) ? ($a['receiving_member'] ?? '') : $a->receiving_member }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][disaster_name]" class="form-control" placeholder="Disaster/Emergency" value="{{ is_array($a) ? ($a['disaster_name'] ?? '') : $a->disaster_name }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][description]" class="form-control" placeholder="Assistance" value="{{ is_array($a) ? ($a['description'] ?? '') : $a->description }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][unit]" class="form-control" placeholder="Unit" value="{{ is_array($a) ? ($a['unit'] ?? '') : $a->unit }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="number" name="assistance[{{ $astIndex }}][quantity]" class="form-control" placeholder="Qty" min="0" value="{{ is_array($a) ? ($a['quantity'] ?? '') : $a->quantity }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][cost]" class="form-control" placeholder="0.00" value="{{ is_array($a) ? ($a['cost'] ?? '') : ($a->cost ? number_format($a->cost, 2) : '') }}">
                                </td>
                                <td style="padding: 12px 16px;">
                                    <input type="text" name="assistance[{{ $astIndex }}][provider]" class="form-control" placeholder="Provider" value="{{ is_array($a) ? ($a['provider'] ?? $a['source'] ?? '') : ($a->provider ?? $a->source) }}">
                                </td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <button type="button" class="remove-member" style="position:static; margin:0;" onclick="this.closest('tr').remove(); checkAstEmpty(); isDirty = true;"><i class="fas fa-times"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="text-align:center;padding:28px 20px;color:#94a3b8;font-size:13px;display: {{ $astIndex > 0 ? 'none' : 'block' }};" id="noAssistanceMsg">
                    <i class="fas fa-hand-holding-heart" style="font-size:28px;margin-bottom:10px;display:block;opacity:.4;"></i>
                    <div style="font-weight:600;">No assistance records added yet</div>
                    <div style="font-size:12px;margin-top:4px;">Click "Add Record" to log family assistance</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SUBMIT ── --}}
    <div style="display:flex;gap:12px;margin-top:8px;align-items:center;">
        <button type="submit" id="submitBtn" class="btn btn-primary" style="font-weight:bold;padding:14px 32px;background:linear-gradient(135deg,#4f46e5,#6366f1);border:none;box-shadow:0 6px 16px rgba(79,70,229,.3);border-radius:12px;font-size:15px;">
            <i class="fas fa-save" style="margin-right:8px;"></i> Update Card
        </button>
        <a href="{{ route('faced.show', $family->family_id) }}" class="btn btn-outline" style="padding:14px 24px;border-radius:12px;font-weight:600;">Cancel</a>
    </div>
</form>

{{-- Delete form OUTSIDE edit form --}}
<div style="margin-top:16px;display:flex;justify-content:flex-end;">
    <button type="button" onclick="showDeleteModal()" class="btn btn-outline" style="color:#ef4444;border-color:#fee2e2;background:#fef2f2;padding:14px 20px;font-weight:700;border-radius:12px;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.background='#ef4444';this.style.color='#fff'" onmouseout="this.style.background='#fef2f2';this.style.color='#ef4444'">
        <i class="fas fa-trash" style="margin-right:6px;"></i> Delete Record
    </button>
</div>

<form id="deleteRecordForm" method="POST" action="{{ route('faced.destroy', $family->family_id) }}" style="display:none;">
    @csrf @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function formatDateInput(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length > 2) value = value.slice(0, 2) + '/' + value.slice(2);
    if (value.length > 5) value = value.slice(0, 5) + '/' + value.slice(5, 9);
    input.value = value;
}

function calculateAge() {
    let val = document.getElementById('birthdateInput').value;
    if (!val || val.length < 10) return;
    let dob;
    if (val.match(/^\d{4}-/)) {
        dob = new Date(val.split(' ')[0] + 'T00:00:00');
    } else if (val.includes('/')) {
        let parts = val.split('/');
        if (parts.length === 3 && parts[2].length === 4) {
            dob = new Date(parts[2], parts[0] - 1, parts[1]);
        }
    }
    if (!dob || isNaN(dob.getTime())) return;
    let today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    document.getElementById('ageInput').value = age < 0 ? 0 : age;
}
// ═══════════════════════════════════════════
//  Family Members Repeater
// ═══════════════════════════════════════════
var memberIndex = {{ $memberIndex }};
var container = document.getElementById('membersContainer');
var noMsg = document.getElementById('noMembersMsg');

document.getElementById('addMemberBtn').addEventListener('click', function() {
    noMsg.style.display = 'none';
    memberIndex++;
    isDirty = true;
    var div = document.createElement('div');
    div.className = 'member-entry';
    div.innerHTML = '<div class="member-number">Member #' + memberIndex + '</div>'
        + '<button type="button" class="remove-member" onclick="this.parentElement.remove();checkEmpty();isDirty=true;"><i class="fas fa-times"></i></button>'
        + '<div class="faced-grid-4">'
        + '<div class="fg"><label>Last Name</label><input type="text" name="members['+memberIndex+'][last_name]" class="form-control" placeholder="Surname"></div>'
        + '<div class="fg"><label>First Name</label><input type="text" name="members['+memberIndex+'][first_name]" class="form-control" placeholder="Given name"></div>'
        + '<div class="fg"><label>Middle Name</label><input type="text" name="members['+memberIndex+'][middle_name]" class="form-control" placeholder="Optional"></div>'
        + '<div class="fg"><label>Name Ext.</label><input type="text" name="members['+memberIndex+'][suffix]" class="form-control" placeholder="Jr., Sr."></div>'
        + '</div>'
        + '<div class="faced-grid-4">'
        + '<div class="fg"><label>Relation To Family Head</label>'
        + '<div class="combobox-container">'
        + '<input type="text" name="members['+memberIndex+'][relationship]" class="form-control combobox-input" placeholder="Select or type relation" autocomplete="off">'
        + '<div class="combobox-dropdown">'
        + '<div class="combobox-item">Spouse</div>'
        + '<div class="combobox-item">Son</div>'
        + '<div class="combobox-item">Daughter</div>'
        + '<div class="combobox-item">Father</div>'
        + '<div class="combobox-item">Mother</div>'
        + '<div class="combobox-item">Brother</div>'
        + '<div class="combobox-item">Sister</div>'
        + '<div class="combobox-item">Grandchild</div>'
        + '<div class="combobox-item">Grandson</div>'
        + '<div class="combobox-item">Granddaughter</div>'
        + '<div class="combobox-item">Grandparent</div>'
        + '<div class="combobox-item">Son-in-law</div>'
        + '<div class="combobox-item">Daughter-in-law</div>'
        + '<div class="combobox-item">Father-in-law</div>'
        + '<div class="combobox-item">Mother-in-law</div>'
        + '<div class="combobox-item">Stepfather</div>'
        + '<div class="combobox-item">Stepmother</div>'
        + '<div class="combobox-item">Stepson</div>'
        + '<div class="combobox-item">Stepdaughter</div>'
        + '<div class="combobox-item">Relative</div>'
        + '<div class="combobox-item">Other</div>'
        + '</div>'
        + '</div>'
        + '</div>'
        + '<div class="fg"><label>Birthdate</label><input type="text" name="members['+memberIndex+'][birthdate]" class="form-control" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)" onchange="calcMemberAge(this)"></div>'
        + '<div class="fg"><label>Age</label><input type="text" name="members['+memberIndex+'][age]" class="form-control member-age" readonly></div>'
        + '<div class="fg"><label>Sex</label><select name="members['+memberIndex+'][sex]" class="form-control"><option value="">--</option><option>Male</option><option>Female</option></select></div>'
        + '</div>'
        + '<div class="faced-grid-4">'
        + '<div class="fg"><label>Civil Status</label><select name="members['+memberIndex+'][civil_status]" class="form-control"><option value="">--</option><option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option></select></div>'
        + '<div class="fg"><label>Education</label><input type="text" name="members['+memberIndex+'][education]" class="form-control" placeholder="Highest attainment"></div>'
        + '<div class="fg"><label>Occupation</label><input type="text" name="members['+memberIndex+'][occupation]" class="form-control" placeholder="Current work"></div>'
        + '<div class="fg"><label>Remarks</label><input type="text" name="members['+memberIndex+'][remarks]" class="form-control" placeholder="Additional notes"></div>'
        + '</div>';
    container.appendChild(div);
    div.scrollIntoView({behavior:'smooth', block:'center'});
});

function checkEmpty() {
    if (container.querySelectorAll('.member-entry').length === 0) {
        noMsg.style.display = 'block';
    }
}

function calcMemberAge(input) {
    let val = input.value;
    if (!val || val.length < 10) return;
    let parts = val.split('/');
    if (parts.length !== 3 || parts[2].length !== 4) return;
    let dob = new Date(parts[2], parts[0] - 1, parts[1]);
    if (isNaN(dob.getTime())) return;
    let today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    let row = input.closest('.faced-grid-4');
    if (row) {
        let ageInput = row.querySelector('.member-age');
        if (ageInput) ageInput.value = age < 0 ? 0 : age;
    }
}

var isDirty = false;
document.getElementById('facedEditForm').addEventListener('input', function() { isDirty = true; });
document.getElementById('facedEditForm').addEventListener('change', function() { isDirty = true; });
window.addEventListener('beforeunload', function(e) { if (isDirty) { e.preventDefault(); e.returnValue = ''; } });

// Intercept page navigation within the site when dirty
var pendingNavigation = null;

function showUnsavedChangesModal(target) {
    pendingNavigation = target;
    document.getElementById('unsavedChangesModal').classList.add('show');
}

function closeUnsavedChangesModal() {
    document.getElementById('unsavedChangesModal').classList.remove('show');
    pendingNavigation = null;
}

document.getElementById('confirmLeaveBtn').addEventListener('click', function() {
    isDirty = false; // Reset dirty flag so we don't trigger beforeunload
    if (typeof pendingNavigation === 'function') {
        pendingNavigation();
    } else if (typeof pendingNavigation === 'string') {
        window.location.href = pendingNavigation;
    }
});

// Intercept clicks on links (navigation inside website)
document.addEventListener('click', function(e) {
    let anchor = e.target.closest('a');
    if (anchor) {
        let href = anchor.getAttribute('href');
        // Check if it's a valid link that navigates within the site
        if (href && !href.startsWith('#') && !href.startsWith('javascript:') && anchor.target !== '_blank' && !anchor.hasAttribute('download')) {
            if (isDirty) {
                e.preventDefault();
                showUnsavedChangesModal(href);
            }
        }
    }
});

// Intercept other form submissions (e.g. Logout)
document.addEventListener('submit', function(e) {
    let form = document.getElementById('facedEditForm');
    if (e.target !== form && e.target.id !== 'deleteRecordForm' && isDirty) {
        e.preventDefault();
        showUnsavedChangesModal(function() {
            isDirty = false;
            e.target.submit();
        });
    }
});

function isValidDateFormat(str) {
    if (!str) return true;
    let match = str.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
    if (!match) return false;
    let m = parseInt(match[1], 10);
    let d = parseInt(match[2], 10);
    let y = parseInt(match[3], 10);
    if (m < 1 || m > 12) return false;
    let daysInMonth = new Date(y, m, 0).getDate();
    if (d < 1 || d > daysInMonth) return false;
    let currentYear = new Date().getFullYear();
    if (y < 1800 || y > currentYear + 5) return false;
    return true;
}

document.getElementById('facedEditForm').addEventListener('submit', function(e) {
    var requiredFields = document.querySelectorAll('#facedEditForm input[required], #facedEditForm select[required]');
    var isValid = true;
    var firstInvalid = null;

    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
            if (!firstInvalid) firstInvalid = field;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    // Validate PSGC hidden fields
    ['regionName','provinceName','cityName','barangayName'].forEach(function(id) {
        var hid = document.getElementById(id);
        if (hid && !hid.value.trim()) {
            isValid = false;
            var sel = document.getElementById(id.replace('Name','Select'));
            if (sel) { sel.classList.add('is-invalid'); if (!firstInvalid) firstInvalid = sel; }
        } else {
            var sel = document.getElementById(id.replace('Name','Select'));
            if (sel) sel.classList.remove('is-invalid');
        }
    });

    // Validate birthdate formats
    var birthdates = document.querySelectorAll('#facedEditForm input[name="birthdate"], #facedEditForm input[name^="members["][name$="[birthdate]"]');
    birthdates.forEach(function(field) {
        if (field.value.trim() && !isValidDateFormat(field.value.trim())) {
            isValid = false;
            field.classList.add('is-invalid');
            if (!firstInvalid) firstInvalid = field;
        }
    });

    // Validate assistance dates
    var assistanceDates = document.querySelectorAll('#facedEditForm input[name^="assistance["][name$="[date]"]');
    assistanceDates.forEach(function(field) {
        if (field.value.trim() && !isValidDateFormat(field.value.trim())) {
            isValid = false;
            field.classList.add('is-invalid');
            if (!firstInvalid) firstInvalid = field;
        }
    });

    if (!isValid) {
        e.preventDefault();
        isDirty = true;
        let msg = 'Please fix the highlighted fields before saving.';
        let hasEmptyRequired = Array.from(requiredFields).some(f => !f.value.trim()) || 
                               ['regionName','provinceName','cityName','barangayName'].some(id => {
                                   let hid = document.getElementById(id);
                                   return hid && !hid.value.trim();
                               });
        let hasInvalidDates = Array.from(birthdates).some(f => f.value.trim() && !isValidDateFormat(f.value.trim())) ||
                              Array.from(assistanceDates).some(f => f.value.trim() && !isValidDateFormat(f.value.trim()));
        
        if (hasEmptyRequired && hasInvalidDates) {
            msg = 'Please fill out all required fields marked with <strong>*</strong> and enter valid dates in MM/DD/YYYY format.';
        } else if (hasEmptyRequired) {
            msg = 'Please fill out all required fields marked with <strong>*</strong>.';
        } else if (hasInvalidDates) {
            msg = 'Please ensure all dates are valid in MM/DD/YYYY format.';
        }
        
        document.getElementById('validationMsg').innerHTML = msg;
        document.getElementById('validationModal').classList.add('show');
        if (firstInvalid) firstInvalid.scrollIntoView({behavior:'smooth', block:'center'});
    } else {
        isDirty = false;
    }
});

// Clear validation styling on input/change
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('is-invalid')) {
        e.target.classList.remove('is-invalid');
    }
});
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('is-invalid')) {
        e.target.classList.remove('is-invalid');
    }
});

// Delete Modal handlers
function showDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.add('show');
}
function closeDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.remove('show');
}

// Enter Key Interceptor and confirmation modal handlers
var lastFocusedElement = null;

function showEnterSubmitModal() {
    lastFocusedElement = document.activeElement;
    document.getElementById('enterConfirmModal').classList.add('show');
}

function closeEnterConfirmModal() {
    document.getElementById('enterConfirmModal').classList.remove('show');
    if (lastFocusedElement) {
        lastFocusedElement.focus();
    }
}

function submitFormFromModal() {
    document.getElementById('enterConfirmModal').classList.remove('show');
    var submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
        submitBtn.click();
    } else {
        isDirty = false;
        document.getElementById('facedEditForm').submit();
    }
}

// Handle Enter key on input fields inside the form
document.getElementById('facedEditForm').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        // If the target is a combobox input and the dropdown is open, select the first visible option
        if (e.target.classList.contains('combobox-input')) {
            var container = e.target.closest('.combobox-container');
            if (container) {
                var dropdown = container.querySelector('.combobox-dropdown');
                if (dropdown && (dropdown.style.display === 'block' || container.classList.contains('open'))) {
                    var items = dropdown.querySelectorAll('.combobox-item');
                    var firstVisible = null;
                    for (var i = 0; i < items.length; i++) {
                        if (items[i].style.display !== 'none') {
                            firstVisible = items[i];
                            break;
                        }
                    }
                    if (firstVisible) {
                        e.target.value = firstVisible.textContent;
                        e.target.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    dropdown.style.display = 'none';
                    container.classList.remove('open');
                    e.preventDefault();
                    return;
                }
            }
        }

        // Allow normal Enter behavior in textarea or on buttons/submit fields
        if (e.target.tagName === 'TEXTAREA' || e.target.type === 'submit' || e.target.tagName === 'BUTTON' || e.target.closest('.remove-member')) {
            return;
        }
        e.preventDefault();
        showEnterSubmitModal();
    }
});

// Escape key to dismiss modals (reverses back)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        var deleteModal = document.getElementById('deleteConfirmationModal');
        if (deleteModal && deleteModal.classList.contains('show')) {
            closeDeleteModal();
            e.preventDefault();
        }
        var enterModal = document.getElementById('enterConfirmModal');
        if (enterModal && enterModal.classList.contains('show')) {
            closeEnterConfirmModal();
            e.preventDefault();
        }
        var unsavedModal = document.getElementById('unsavedChangesModal');
        if (unsavedModal && unsavedModal.classList.contains('show')) {
            closeUnsavedChangesModal();
            e.preventDefault();
        }
    }
});

function switchFormTab(tab) {
    if (tab === 'faced') {
        document.getElementById('facedProfileContent').style.display = 'block';
        document.getElementById('familyAssistanceContent').style.display = 'none';
        document.getElementById('tab_faced').classList.add('active');
        document.getElementById('tab_assistance').classList.remove('active');
    } else {
        document.getElementById('facedProfileContent').style.display = 'none';
        document.getElementById('familyAssistanceContent').style.display = 'block';
        document.getElementById('tab_faced').classList.remove('active');
        document.getElementById('tab_assistance').classList.add('active');
    }
}

// Family Assistance Repeater
var astIndex = {{ $astIndex }};
var astContainer = document.getElementById('assistanceContainer');
var noAstMsg = document.getElementById('noAssistanceMsg');

document.getElementById('addAssistanceBtn').addEventListener('click', function() {
    noAstMsg.style.display = 'none';
    astIndex++;
    isDirty = true;
    var tr = document.createElement('tr');
    tr.style.borderBottom = '1px solid #e2e8f0';
    tr.innerHTML = '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][date]" class="form-control" placeholder="MM/DD/YYYY" maxlength="10" oninput="formatDateInput(this)"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][receiving_member]" class="form-control" placeholder="Name"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][disaster_name]" class="form-control" placeholder="Disaster/Emergency"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][description]" class="form-control" placeholder="Assistance"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][unit]" class="form-control" placeholder="Unit"></td>'
        + '<td style="padding: 12px 16px;"><input type="number" name="assistance['+astIndex+'][quantity]" class="form-control" placeholder="Qty" min="0"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][cost]" class="form-control" placeholder="0.00"></td>'
        + '<td style="padding: 12px 16px;"><input type="text" name="assistance['+astIndex+'][provider]" class="form-control" placeholder="Provider"></td>'
        + '<td style="padding: 12px 16px; text-align: center;"><button type="button" class="remove-member" style="position:static; margin:0;" onclick="this.closest(\'tr\').remove(); checkAstEmpty(); isDirty = true;"><i class="fas fa-times"></i></button></td>';
    astContainer.appendChild(tr);
});

function checkAstEmpty() {
    if (astContainer.querySelectorAll('tr').length === 0) {
        noAstMsg.style.display = 'block';
    }
}

// Recalculate age on load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('birthdateInput').value) {
        calculateAge();
    }
});
function formatIncomeField(input) {
    let val = input.value.replace(/[^\d.]/g, '');
    if (!val) return;
    let num = parseFloat(val);
    if (!isNaN(num)) {
        input.value = num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
}
function unformatIncomeField(input) {
    let val = input.value.replace(/,/g, '');
    input.value = val;
}
document.addEventListener('DOMContentLoaded', function() {
    var incInput = document.getElementById('monthlyIncomeInput');
    if (incInput && incInput.value) {
        formatIncomeField(incInput);
    }
});
</script>

{{-- PSGC Cascading Dropdowns --}}
@include('partials.psgc_script')

{{-- Zipcode Auto-Detect (Offline) --}}
<script>
(function() {
    var zipcodeMap = null;

    async function loadZipcodes() {
        if (zipcodeMap) return zipcodeMap;
        try {
            var res = await fetch("{{ asset('psgc/zipcodes.json') }}");
            zipcodeMap = await res.json();
            var lower = {};
            for (var k in zipcodeMap) {
                lower[k.toLowerCase()] = zipcodeMap[k];
                var noCity = k.replace(/\s*City$/i, '').toLowerCase();
                if (!lower[noCity]) lower[noCity] = zipcodeMap[k];
            }
            zipcodeMap._lower = lower;
        } catch(e) { zipcodeMap = { _lower: {} }; }
        return zipcodeMap;
    }

    document.addEventListener('DOMContentLoaded', function() { loadZipcodes(); });

    function lookupZip(cityName) {
        if (!zipcodeMap || !cityName) return null;
        var q = cityName.trim().toLowerCase();
        var lower = zipcodeMap._lower || {};
        if (lower[q]) return lower[q];
        var noCity = q.replace(/\s*city$/i, '');
        if (lower[noCity]) return lower[noCity];
        if (lower[q + ' city']) return lower[q + ' city'];
        for (var k in lower) {
            if (k !== '_lower' && k.indexOf(q) === 0) return lower[k];
        }
        return null;
    }

    var cityInput = document.getElementById('permCityInput');
    var zipInput = document.getElementById('permZipcode');

    if (cityInput && zipInput) {
        var debounce = null;
        cityInput.addEventListener('input', function() {
            clearTimeout(debounce);
            debounce = setTimeout(async function() {
                await loadZipcodes();
                var zip = lookupZip(cityInput.value);
                if (zip) {
                    zipInput.value = zip;
                    zipInput.style.borderColor = '#10b981';
                    setTimeout(function() { zipInput.style.borderColor = ''; }, 1500);
                }
            }, 400);
        });

        cityInput.addEventListener('blur', async function() {
            await loadZipcodes();
            var zip = lookupZip(cityInput.value);
            if (zip) {
                zipInput.value = zip;
            }
        });
    }

    // Copy Location Handler
    var copyBtn = document.getElementById('copyLocationBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', async function() {
            var brgy = document.getElementById('barangayName').value;
            var city = document.getElementById('cityName').value;
            var prov = document.getElementById('provinceName').value;
            
            if (brgy) document.getElementsByName('perm_barangay')[0].value = brgy;
            if (city) {
                var cityInput = document.getElementById('permCityInput');
                cityInput.value = city;
                await loadZipcodes();
                var zip = lookupZip(city);
                if (zip) {
                    var zipInput = document.getElementById('permZipcode');
                    zipInput.value = zip;
                    zipInput.style.borderColor = '#10b981';
                    setTimeout(function() { zipInput.style.borderColor = ''; }, 1500);
                }
            }
            if (prov) document.getElementsByName('perm_province')[0].value = prov;
        });
    }

    // Custom Combobox Event Handling
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.combobox-container')) {
            document.querySelectorAll('.combobox-dropdown').forEach(function(d) {
                d.style.display = 'none';
                d.closest('.combobox-container').classList.remove('open');
            });
        }
    });

    document.addEventListener('focusin', function(e) {
        if (e.target.classList.contains('combobox-input')) {
            var container = e.target.closest('.combobox-container');
            if (container) {
                var dropdown = container.querySelector('.combobox-dropdown');
                if (dropdown) {
                    dropdown.style.display = 'block';
                    container.classList.add('open');
                    filterCombobox(e.target);
                }
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('combobox-input')) {
            filterCombobox(e.target);
        }
    });

    function filterCombobox(input) {
        var container = input.closest('.combobox-container');
        if (!container) return;
        var dropdown = container.querySelector('.combobox-dropdown');
        if (!dropdown) return;
        
        var val = input.value.toLowerCase().trim();
        var items = dropdown.querySelectorAll('.combobox-item');
        var hasVisible = false;
        
        items.forEach(function(item) {
            var txt = item.textContent.toLowerCase();
            if (!val || txt.indexOf(val) !== -1) {
                item.style.display = 'block';
                hasVisible = true;
            } else {
                item.style.display = 'none';
            }
        });
        
        dropdown.style.display = hasVisible ? 'block' : 'none';
    }

    document.addEventListener('click', function(e) {
        var item = e.target.closest('.combobox-item');
        if (item) {
            var container = item.closest('.combobox-container');
            if (container) {
                var input = container.querySelector('.combobox-input');
                if (input) {
                    input.value = item.textContent;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    var dropdown = container.querySelector('.combobox-dropdown');
                    if (dropdown) dropdown.style.display = 'none';
                    container.classList.remove('open');
                }
            }
        }
    });
})();
</script>
@endpush
