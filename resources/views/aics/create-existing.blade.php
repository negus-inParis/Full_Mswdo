@extends('layouts.app')
@section('title', 'New AICS Application')
@push('styles')
@include('aics._form_styles')
<style>
.required-err { color: #dc2626; font-size: 11px; font-weight: 700; margin-left: 4px; background: #fee2e2; padding: 2px 6px; border-radius: 4px; }
.locked-input[readonly], .locked-input[disabled] {
    background: #f1f5f9 !important; color: #94a3b8 !important; cursor: not-allowed;
    border-color: #e2e8f0 !important;
}
.locked-section { opacity: 0.7; pointer-events: none; }
.locked-section.unlocked { opacity: 1; pointer-events: auto; }
.locked-section.unlocked .locked-input[readonly] { background: #fff !important; color: #0f172a !important; cursor: text; border-color: var(--border) !important; }
.locked-section.unlocked .locked-input[disabled] { background: #fff !important; color: #0f172a !important; cursor: pointer; border-color: var(--border) !important; }
</style>
@endpush

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-hand-holding-medical" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">AICS Application Form</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">For existing citizen: {{ $record->client_full_name }}</p>
        </div>
    </div>
</div>
@endsection

@section('content')

{{-- 3-Month Eligibility Warning --}}
@if(!$isEligible)
<div style="background: #fef2f2; border: 2px solid #ef4444; border-radius: 10px; padding: 16px 20px; margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <div>
            <h4 style="margin: 0 0 8px; font-size: 15px; font-weight: 800; color: #dc2626;"><i class="fas fa-exclamation-triangle"></i> 3-Month Eligibility Warning</h4>
            <p style="margin: 0 0 4px; font-size: 13px; color: #7f1d1d;">This citizen received <strong>{{ $latestGranted->assistance_type }}</strong> assistance on <strong>{{ \Carbon\Carbon::parse($latestGranted->date_granted)->format('F d, Y') }}</strong>.</p>
            <p style="margin: 0; font-size: 13px; color: #7f1d1d;">Not eligible until <strong>{{ $eligibleDate->format('F d, Y') }}</strong> ({{ $daysRemaining }} days remaining).</p>
        </div>
        <label style="display: flex; align-items: center; gap: 8px; background: #fff; padding: 8px 14px; border-radius: 8px; border: 1px solid #fca5a5; cursor: pointer; white-space: nowrap;">
            <input type="checkbox" id="editLockToggle" onchange="toggleLock()" style="width: 16px; height: 16px;">
            <span style="font-weight: bold; font-size: 12px; color: #dc2626;">Unlock Info</span>
        </label>
    </div>
</div>
@else
<div style="background: #ecfdf5; border: 2px solid #10b981; border-radius: 10px; padding: 16px 20px; margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p style="margin: 0; font-size: 14px; color: #047857; font-weight: 600;"><i class="fas fa-info-circle"></i> Client <strong>{{ $record->client_full_name }}</strong> found. Demographics and Family Composition are pre-filled and locked below.</p>
        </div>
        <label style="display: flex; align-items: center; gap: 8px; background: #fff; padding: 8px 14px; border-radius: 8px; border: 1px solid #a7f3d0; cursor: pointer; white-space: nowrap;">
            <input type="checkbox" id="editLockToggle" onchange="toggleLock()" style="width: 16px; height: 16px;">
            <span style="font-weight: bold; font-size: 12px; color: #047857;">Unlock for Edit</span>
        </label>
    </div>
</div>
@endif



<form method="POST" action="{{ route('aics.storeExisting', $record->aics_id) }}" id="aicsForm">
    @csrf
    <input type="hidden" name="unlock_edit" id="unlockEditField" value="0">

    <div style="margin-bottom: 40px; margin-top: 10px;">

        {{-- ═══ LOCKED SECTIONS (I, II, III) ═══ --}}
        <div id="lockedSections" class="locked-section">

        <!-- I. Client Info -->
        <div class="section-card">
        <div class="section-header"><i class="fas fa-lock" id="lockIcon"></i> I. CLIENT'S IDENTIFYING INFORMATION <span style="margin-left:auto;font-size:11px;font-weight:600;color:#94a3b8;" id="lockLabel">LOCKED</span></div>
        <div class="section-body">
        <div class="form-grid mb-4" style="grid-template-columns: 2fr 2fr 1.5fr 1fr 1fr 1.5fr;">
            <div class="form-group"><label>Family Name <span class="required">*</span></label>
                <input type="text" name="client_last_name" class="form-control locked-input" value="{{ $record->client_last_name }}" required readonly></div>
            <div class="form-group"><label>First Name <span class="required">*</span></label>
                <input type="text" name="client_first_name" class="form-control locked-input" value="{{ $record->client_first_name }}" required readonly></div>
            <div class="form-group"><label>Middle Name</label>
                <input type="text" name="client_middle_name" class="form-control locked-input" value="{{ $record->client_middle_name }}" readonly></div>
            <div class="form-group"><label>Suffix</label>
                <input type="text" name="client_suffix" class="form-control locked-input" value="{{ $record->client_suffix }}" readonly></div>
            <div class="form-group"><label>Sex <span class="required">*</span></label>
                <select name="sex" class="form-control locked-input" required disabled>
                    <option value="Male" {{ $record->sex == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $record->sex == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                <input type="hidden" name="sex" value="{{ $record->sex }}" class="locked-hidden"></div>
            <div class="form-group"><label>Date of Birth <span class="required">*</span></label>
                <input type="date" name="birthdate" max="9999-12-31" class="form-control locked-input" value="{{ $record->birthdate?->format('Y-m-d') }}" required readonly></div>
        </div>

        <!-- Present Address -->
        <fieldset style="border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px 20px 12px; margin-bottom: 20px; background: #f8fafc;">
            <legend style="font-size: 13px; font-weight: 800; color: #0f172a; padding: 0 8px; text-transform: uppercase;">📍 Present Address</legend>
            <div class="form-grid" style="grid-template-columns: 1.5fr 1.5fr 1.5fr 1.5fr 2fr; gap: 12px;">
                <div class="form-group mb-0"><label>Region <span class="required">*</span></label>
                    <input type="text" class="form-control locked-input" value="{{ $record->region }}" readonly>
                    <input type="hidden" name="region_name" id="regionName" value="{{ $record->region }}"></div>
                <div class="form-group mb-0"><label>Province <span class="required">*</span></label>
                    <input type="text" class="form-control locked-input" value="{{ $record->province }}" readonly>
                    <input type="hidden" name="province_name" id="provinceName" value="{{ $record->province }}"></div>
                <div class="form-group mb-0"><label>City/Municipality <span class="required">*</span></label>
                    <input type="text" class="form-control locked-input" value="{{ $record->municipality }}" readonly>
                    <input type="hidden" name="municipality_name" id="cityName" value="{{ $record->municipality }}"></div>
                <div class="form-group mb-0"><label>Barangay <span class="required">*</span></label>
                    <input type="text" class="form-control locked-input" value="{{ $record->barangay }}" readonly>
                    <input type="hidden" name="barangay_name" id="barangayName" value="{{ $record->barangay }}"></div>
                <div class="form-group mb-0"><label>No./Street/Purok <span class="required">*</span></label>
                    <input type="text" name="address" class="form-control locked-input" value="{{ $record->address }}" required readonly></div>
            </div>
        </fieldset>

        <!-- Other client details -->
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group"><label>Relationship to Beneficiary</label>
                <input type="text" name="relationship_to_beneficiary" class="form-control locked-input" value="{{ $record->relationship_to_beneficiary }}" readonly></div>
            <div class="form-group"><label>Civil Status <span class="required">*</span></label>
                <input type="text" name="civil_status" class="form-control locked-input" value="{{ $record->civil_status }}" readonly></div>
            <div class="form-group"><label>Religion</label>
                <input type="text" name="religion" class="form-control locked-input" value="{{ $record->religion }}" readonly></div>
            <div class="form-group"><label>Nationality</label>
                <input type="text" name="nationality" class="form-control locked-input" value="{{ $record->nationality }}" readonly></div>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group"><label>Highest Educational Attainment</label>
                <input type="text" name="educational_attainment" class="form-control locked-input" value="{{ $record->educational_attainment }}" readonly></div>
            <div class="form-group"><label>Skills/Occupation</label>
                <input type="text" name="occupation" class="form-control locked-input" value="{{ $record->occupation }}" readonly></div>
            <div class="form-group"><label>Est. Monthly Income</label>
                <input type="number" step="0.01" name="estimated_monthly_income" class="form-control locked-input" value="{{ $record->estimated_monthly_income }}" readonly></div>
            <div class="form-group"><label>PhilHealth No.</label>
                <input type="text" name="philhealth_no" class="form-control locked-input" value="{{ $record->philhealth_no }}" readonly></div>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr; background: #f8fafc; padding: 12px; border-radius: 8px;">
            <div class="form-group mb-0"><label>Mode of Admission <span class="required">*</span></label>
                <select name="mode_of_admission" class="form-control locked-input" disabled>
                    <option value="Walk-in" {{ $record->mode_of_admission == 'Walk-in' ? 'selected' : '' }}>Walk-in</option>
                    <option value="Referral" {{ $record->mode_of_admission == 'Referral' ? 'selected' : '' }}>Referral</option>
                </select>
                <input type="hidden" name="mode_of_admission" value="{{ $record->mode_of_admission }}" class="locked-hidden"></div>
            <div class="form-group mb-0"><label>Referring Party</label>
                <input type="text" name="referring_party" class="form-control locked-input" value="{{ $record->referring_party }}" readonly></div>
            <div class="form-group mb-0"><label>Contact # <span class="required">*</span></label>
                <input type="text" name="contact" class="form-control locked-input" value="{{ $record->contact }}" required readonly></div>
        </div>

        </div></div>{{-- end Section I card --}}

        <!-- II. Beneficiary -->
        <div class="section-card" style="border-color:#38bdf8;">
        <div class="section-header" style="background:linear-gradient(135deg,#f0f9ff,#e0f2fe);"><i class="fas fa-user-tag" style="color:#0369a1;"></i> <span style="color:#0369a1;">II. BENEFICIARY'S IDENTIFYING INFORMATION</span></div>
        <div class="section-body">
            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 0.5fr 0.5fr 1fr 1fr;">
                <div class="form-group mb-0"><label>Last Name</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_last_name }}" readonly></div>
                <div class="form-group mb-0"><label>First Name</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_first_name }}" readonly></div>
                <div class="form-group mb-0"><label>Middle Name</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_middle_name }}" readonly></div>
                <div class="form-group mb-0"><label>Suffix</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_suffix }}" readonly></div>
                <div class="form-group mb-0"><label>Sex</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_sex }}" readonly></div>
                <div class="form-group mb-0"><label>Date of Birth</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_dob?->format('Y-m-d') }}" readonly></div>
                <div class="form-group mb-0"><label>Place of Birth</label><input type="text" class="form-control locked-input" value="{{ $record->beneficiary_place_of_birth }}" readonly></div>
            </div>
        </div>

        </div></div>{{-- end Section II --}}

        <!-- III. Family Composition -->
        <div class="section-card">
        <div class="section-header"><i class="fas fa-users"></i> III. FAMILY COMPOSITION</div>
        <div class="section-body">
        @foreach($record->familyCompositions as $fc)
        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; padding: 16px; margin-bottom: 12px;">
            <div class="form-grid mb-2" style="grid-template-columns: 2fr 2fr 1fr 1fr;">
                <div class="form-group mb-0"><label>Last Name</label><input type="text" class="form-control locked-input" value="{{ $fc->last_name }}" readonly></div>
                <div class="form-group mb-0"><label>First Name</label><input type="text" class="form-control locked-input" value="{{ $fc->first_name }}" readonly></div>
                <div class="form-group mb-0"><label>Middle Name</label><input type="text" class="form-control locked-input" value="{{ $fc->middle_name }}" readonly></div>
                <div class="form-group mb-0"><label>Sex</label><input type="text" class="form-control locked-input" value="{{ $fc->sex }}" readonly></div>
            </div>
            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 1.5fr 1.5fr 1fr;">
                <div class="form-group mb-0"><label>Birthdate</label><input type="text" class="form-control locked-input" value="{{ $fc->birth_date?->format('Y-m-d') }}" readonly></div>
                <div class="form-group mb-0"><label>Civil Status</label><input type="text" class="form-control locked-input" value="{{ $fc->civil_status }}" readonly></div>
                <div class="form-group mb-0"><label>Relation</label><input type="text" class="form-control locked-input" value="{{ $fc->relationship }}" readonly></div>
                <div class="form-group mb-0"><label>Education</label><input type="text" class="form-control locked-input" value="{{ $fc->educational_attainment }}" readonly></div>
                <div class="form-group mb-0"><label>Occupation</label><input type="text" class="form-control locked-input" value="{{ $fc->occupation }}" readonly></div>
                <div class="form-group mb-0"><label>Income</label><input type="text" class="form-control locked-input" value="{{ $fc->monthly_income }}" readonly></div>
            </div>
        </div>
        @endforeach

        </div></div>{{-- end Section III --}}

        </div>{{-- end #lockedSections --}}

        <!-- Application Date -->
        <div class="section-card" style="border-color:#10b981;">
        <div class="section-header" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);"><i class="fas fa-calendar-alt" style="color:#047857;"></i> <span style="color:#047857;">Date of Application</span></div>
        <div class="section-body">
            <div style="max-width:280px;">
                <label>Date of Application <span style="color:red">*</span></label>
                <input type="text" name="date" id="dateInput" class="form-control" value="{{ date('m/d/Y') }}" required placeholder="MM/DD/YYYY" maxlength="10" autocomplete="off">
                <input type="hidden" name="date_raw" id="dateRaw" value="{{ date('Y-m-d') }}">
            </div>
        </div></div>

        <!-- IV. Assessment -->
        <div class="section-card">
        <div class="section-header"><i class="fas fa-clipboard-check"></i> IV. ASSESSMENT</div>
        <div class="section-body">
        <div class="form-group mb-4">
            <label>Problem/s Presented <span class="required">*</span></label>
            <textarea name="problem_presented" rows="3" class="form-control" required>{{ old('problem_presented') }}</textarea>
        </div>
        <div class="form-group mb-4">
            <label>Social Worker's Assessment</label>
            <textarea name="social_worker_assessment" rows="3" class="form-control">{{ old('social_worker_assessment') }}</textarea>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group"><label>Client Category</label>
                <select name="client_category" class="form-control">
                    <option value="">Select Category...</option>
                    @foreach(['Senior Citizen','Person with Disability','Solo Parent','Family Head','Women in Especially Difficult Circumstances','Children in Need of Special Protection','Youth in Need of Special Protection'] as $c)
                        <option value="{{ $c }}" {{ old('client_category') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select></div>
            <div class="form-group"><label>Sub Category</label>
                <input type="text" name="client_sub_category" class="form-control" value="{{ old('client_sub_category') }}"></div>
        </div>

        </div></div>{{-- end Section IV --}}

        <!-- V. Recommended Services -->
        <div class="section-card">
        <div class="section-header"><i class="fas fa-hand-holding-usd"></i> V. RECOMMENDED SERVICES AND ASSISTANCE</div>
        <div class="section-body">
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr 1fr;">
            <div class="form-group"><label>Nature of Service / Assistance <span class="required">*</span></label>
                <select name="assistance_type" class="form-control" id="assistanceType" onchange="toggleAssistanceSpecify(this)" required>
                    <option value="">Select...</option>
                    @foreach(['Counseling','Legal Assistance','Referral','Financial','Food Subsidy','Livelihood','Educational','Medical','Burial','Transportation','Others'] as $t)
                        <option value="{{ $t }}" {{ old('assistance_type') == $t ? 'selected' : '' }}>{{ $t }}{{ in_array($t, ['Referral','Others']) ? ' (Specify)' : '' }}</option>
                    @endforeach
                </select>
                <input type="text" name="assistance_type_specify" id="assistanceSpecifyInput" class="form-control mt-2" value="{{ old('assistance_type_specify') }}" placeholder="Specify details..." style="display:none;"></div>
            <div class="form-group"><label>Amount of Financial Assistance <span class="required">*</span></label>
                <div style="display:flex;">
                    <span style="background:#f1f5f9; padding:8px 12px; border-radius:4px 0 0 4px; font-weight:bold; color:#64748b; font-size:13px;">PHP</span>
                    <input type="number" step="0.01" name="amount_requested" class="form-control" value="{{ old('amount_requested') }}" placeholder="e.g. 5000.00" style="border-radius: 0 4px 4px 0;" required>
                </div></div>
            <div class="form-group"><label>Mode of Financial Assistance <span class="required">*</span></label>
                <select name="mode_of_financial_assistance" class="form-control" required>
                    @foreach(['Cash','Check','Guarantee Letter'] as $m)
                        <option value="{{ $m }}" {{ old('mode_of_financial_assistance') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select></div>
        </div>
        <div class="form-group mb-4" style="background: #f8fafc; padding: 12px; border-radius: 8px;">
            <label>Source of Assistance</label>
            <select name="source_of_assistance" class="form-control" id="sourceAssistance" onchange="toggleSourceSpecify(this)">
                <option value="">None / Not Applicable</option>
                @foreach(['Regular Funds','Donation','Priority Development Assistance Fund','Others'] as $s)
                    <option value="{{ $s }}" {{ old('source_of_assistance') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <input type="text" name="source_of_assistance_specify" id="sourceSpecifyInput" class="form-control mt-2" value="{{ old('source_of_assistance_specify') }}" placeholder="Specify..." style="display:none;">
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group"><label>Interviewed By: (Social Worker) <span class="required">*</span></label>
                <input type="text" name="interviewed_by" class="form-control" value="{{ old('interviewed_by') }}" required placeholder="Name of Social Worker"></div>
            <div class="form-group"><label>Reviewed and Approved By: (Unit Head) <span class="required">*</span></label>
                <input type="text" name="reviewed_approved_by" class="form-control" value="{{ old('reviewed_approved_by') }}" required placeholder="Name of Unit Head"></div>
        </div>
        </div></div>{{-- end Section V --}}
    </div>

    @if(!$isEligible)
    <div style="display:flex;justify-content:center;">
    <div class="section-card" style="border-color:#ef4444; max-width:600px; width:100%;">
        <div class="section-header" style="background:linear-gradient(135deg,#fef2f2,#fee2e2); border-bottom-color:#fecaca;">
            <i class="fas fa-shield-alt" style="color:#dc2626;"></i> <span style="color:#dc2626;">Override Justification Required</span>
        </div>
        <div class="section-body">
            <p style="margin:0 0 12px;font-size:13px;color:#7f1d1d;line-height:1.5;">A written justification is <strong>required</strong> to override the 3-month eligibility rule. Sections IV and V must also be completely filled out.</p>
            <textarea name="override_justification" id="overrideJustification" rows="3" class="form-control" required placeholder="Explain why this application should be allowed..." style="border:2px solid #fca5a5;">{{ old('override_justification') }}</textarea>
        </div>
    </div>
    </div>
    @endif

    <!-- Validation Errors Box (hidden by default) -->
    <div id="validationErrors" style="display:none; background:#fef2f2; border:2px solid #ef4444; border-radius:10px; padding:16px 20px; margin-bottom:20px;">
        <h4 style="margin:0 0 8px;font-size:14px;font-weight:800;color:#dc2626;"><i class="fas fa-exclamation-circle"></i> Please fix the following errors:</h4>
        <ul id="errorList" style="margin:0;padding-left:20px;font-size:13px;color:#7f1d1d;line-height:1.8;"></ul>
    </div>

    <div style="display:flex;justify-content:center;gap:16px;margin:32px 0 40px;">
        @if(!$isEligible)
            <button type="button" class="btn btn-primary" id="overrideSubmitBtn" style="padding:14px 36px;font-weight:800;border-radius:12px;font-size:15px;background:#dc2626;border-color:#dc2626;box-shadow:0 4px 15px rgba(220,38,38,.3);" onclick="validateAndShowOverride()"><i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i> Submit Override</button>
        @else
            <button type="submit" class="btn btn-primary" style="padding:14px 36px;font-weight:800;border-radius:12px;font-size:15px;background:#10b981;border-color:#047857;box-shadow:0 4px 15px rgba(16,185,129,.3);"><i class="fas fa-save" style="margin-right:8px;"></i> Submit Application</button>
        @endif
        <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="padding:14px 36px;font-weight:800;border-radius:12px;font-size:15px;">Cancel</a>
    </div>
</form>

{{-- Override Confirmation Modal --}}
@if(!$isEligible)
<div id="overrideModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(4px); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; max-width:460px; width:90%; border-radius:16px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,.25);">
        <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2); padding:28px 32px 20px; text-align:center; border-bottom:2px solid #fecaca;">
            <div style="width:64px; height:64px; border-radius:50%; background:#fee2e2; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <i class="fas fa-exclamation-triangle" style="font-size:28px; color:#dc2626;"></i>
            </div>
            <h3 style="margin:0 0 8px; font-size:20px; font-weight:800; color:#991b1b;">3-Month Rule Override</h3>
            <p style="margin:0; font-size:13px; color:#7f1d1d; line-height:1.5;">This will override the eligibility rule. This action is logged.</p>
        </div>
        <div style="padding:24px 32px; text-align:center;">
            <p style="margin:0 0 20px; font-size:14px; color:#475569;">Are you sure you want to proceed?</p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button type="button" class="btn btn-outline" style="padding:10px 28px; font-weight:bold;" onclick="document.getElementById('overrideModal').style.display='none'">Cancel</button>
                <button type="button" class="btn btn-primary" style="padding:10px 28px; font-weight:bold; background:#dc2626; border-color:#dc2626;" onclick="document.getElementById('overrideModal').style.display='none'; window._submitting=true; document.getElementById('aicsForm').submit();"><i class="fas fa-check"></i> Yes, Submit</button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
// ═══ DIRTY FORM TRACKER ═══
window._submitting = false;
var isDirty = false;
document.getElementById('aicsForm').addEventListener('input', function() { isDirty = true; });
document.getElementById('aicsForm').addEventListener('change', function() { isDirty = true; });
window.addEventListener('beforeunload', function(e) {
    if (isDirty && !window._submitting) {
        e.preventDefault();
        e.returnValue = '';
    }
});
document.getElementById('aicsForm').addEventListener('submit', function() { window._submitting = true; });

// ═══ LOCK TOGGLE ═══
function toggleLock() {
    var isChecked = document.getElementById('editLockToggle').checked;
    var section = document.getElementById('lockedSections');
    var field = document.getElementById('unlockEditField');
    field.value = isChecked ? '1' : '0';
    section.classList.toggle('unlocked', isChecked);

    var icon = document.getElementById('lockIcon');
    var label = document.getElementById('lockLabel');
    if (icon) icon.className = isChecked ? 'fas fa-lock-open' : 'fas fa-lock';
    if (label) label.textContent = isChecked ? 'UNLOCKED' : 'LOCKED';

    section.querySelectorAll('.locked-input').forEach(function(el) {
        if (el.tagName === 'SELECT') { el.disabled = !isChecked; }
        else { el.readOnly = !isChecked; }
    });
    section.querySelectorAll('.locked-hidden').forEach(function(el) { el.disabled = isChecked; });
}

// ═══ TOGGLE HELPERS ═══
function toggleAssistanceSpecify(sel) {
    document.getElementById('assistanceSpecifyInput').style.display = (sel.value === 'Referral' || sel.value === 'Others') ? 'block' : 'none';
}
function toggleSourceSpecify(sel) {
    var val = sel.value;
    var input = document.getElementById('sourceSpecifyInput');
    if (val === 'Priority Development Assistance Fund' || val === 'Others') {
        input.style.display = 'block';
        input.placeholder = val === 'Others' ? 'Specify source...' : 'Specify Legislator...';
    } else { input.style.display = 'none'; }
}

// ═══ DATE AUTO-FORMAT (MM/DD/YYYY) ═══
(function() {
    var dateInput = document.getElementById('dateInput');
    var dateRaw = document.getElementById('dateRaw');
    if (!dateInput) return;

    dateInput.addEventListener('input', function(e) {
        var v = this.value.replace(/[^0-9]/g, '');
        if (v.length > 8) v = v.substring(0, 8);
        var formatted = '';
        if (v.length >= 5) { formatted = v.substring(0,2) + '/' + v.substring(2,4) + '/' + v.substring(4); }
        else if (v.length >= 3) { formatted = v.substring(0,2) + '/' + v.substring(2); }
        else { formatted = v; }
        this.value = formatted;

        // Update hidden raw date (Y-m-d) for backend
        if (v.length === 8) {
            var mm = v.substring(0,2), dd = v.substring(2,4), yyyy = v.substring(4,8);
            if (dateRaw) dateRaw.value = yyyy + '-' + mm + '-' + dd;
        }
    });
})();

// ═══ OVERRIDE VALIDATION (Sections IV & V) ═══
function validateAndShowOverride() {
    var errors = [];
    var form = document.getElementById('aicsForm');

    // Clear previous red highlights
    form.querySelectorAll('.field-error').forEach(function(el) { el.classList.remove('field-error'); });

    // Check required fields
    var checks = [
        { name: 'problem_presented', label: 'Problem/s Presented (Section IV)' },
        { name: 'assistance_type', label: 'Nature of Assistance (Section V)' },
        { name: 'amount_requested', label: 'Amount of Financial Assistance (Section V)' },
        { name: 'interviewed_by', label: 'Interviewed By (Section V)' },
        { name: 'reviewed_approved_by', label: 'Reviewed and Approved By (Section V)' }
    ];

    var justification = document.getElementById('overrideJustification');
    if (justification && !justification.value.trim()) {
        errors.push('Override Justification is required');
        justification.style.borderColor = '#ef4444';
        justification.style.background = '#fef2f2';
    }

    checks.forEach(function(c) {
        var el = form.querySelector('[name="' + c.name + '"]');
        if (el && !el.value.trim()) {
            errors.push(c.label + ' is required');
            el.style.borderColor = '#ef4444';
            el.style.background = '#fef2f2';
            el.classList.add('field-error');
        }
    });

    var errBox = document.getElementById('validationErrors');
    var errList = document.getElementById('errorList');

    if (errors.length > 0) {
        errList.innerHTML = errors.map(function(e) { return '<li>' + e + '</li>'; }).join('');
        errBox.style.display = 'block';
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    errBox.style.display = 'none';
    document.getElementById('overrideModal').style.display = 'flex';
}

// Clear red highlight on input
document.addEventListener('input', function(e) {
    if (e.target.classList && e.target.classList.contains('field-error')) {
        e.target.style.borderColor = '';
        e.target.style.background = '';
        e.target.classList.remove('field-error');
    }
});
</script>
@endpush
@endsection
