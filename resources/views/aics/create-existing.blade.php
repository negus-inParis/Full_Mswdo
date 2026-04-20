@extends('layouts.app')
@section('title', 'New AICS Application')
@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
.osca-form-header { text-align: center; margin-bottom: 24px; font-family: 'Sora', sans-serif; }
.osca-form-header h2 { font-size: 18px; font-weight: 800; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 1px; }
.required-err { color: #dc2626; font-size: 11px; font-weight: 700; margin-left: 4px; background: #fee2e2; padding: 2px 6px; border-radius: 4px; }
.btn-remove-row { background: #fee2e2; color: #dc2626; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; font-size: 11px; font-weight: bold; }
.btn-remove-row:hover { background: #fca5a5; }
.beneficiary-section { background: #e0f2fe; border: 2px solid #38bdf8; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
.beneficiary-section h3 { color: #0369a1; }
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
<div class="flex items-center gap-4 w-full">
    <div style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
        <i class="fas fa-hand-holding-medical" style="font-size: 24px;"></i>
    </div>
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">New AICS Application</h2>
        <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">For existing citizen: {{ $record->client_full_name }}</p>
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
        <div class="osca-form-header">
            <div style="font-size: 10px; font-weight: bold; text-align: left; margin-bottom: 10px;">AICS Intake Form</div>
            <h2>GENERAL INTAKE SHEET</h2>
            <div style="display: flex; justify-content: space-between; align-items: flex-end; font-weight: 600; font-size: 14px; margin-top: 16px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="flex items-center gap-2" style="width: 250px;">
                        <label style="font-weight: bold; font-size: 13px; white-space: nowrap;">Date of Application:</label>
                        <div style="flex:1;">
                            <input type="date" name="date" max="9999-12-31" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div></div>
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 3px solid var(--text-primary);">

        {{-- ═══ LOCKED SECTIONS (I, II, III) ═══ --}}
        <div id="lockedSections" class="locked-section">

        <!-- I. Client Info -->
        <div style="margin-bottom: 20px;">
            <h3 style="font-size: 14px; font-weight: bold;">I. CLIENT'S IDENTIFYING INFORMATION:</h3>
        </div>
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

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- II. Beneficiary -->
        <div class="beneficiary-section">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 12px;"><i class="fas fa-user-tag"></i> II. BENEFICIARY'S IDENTIFYING INFORMATION:</h3>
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

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- III. Family Composition -->
        <div class="mt-4 mb-2"><h3 style="font-size: 13px; font-weight: bold;">III. FAMILY COMPOSITION:</h3></div>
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

        </div>{{-- end #lockedSections --}}

        <hr class="mb-4" style="border: none; border-top: 2px solid #10b981;">

        {{-- ═══ EDITABLE SECTIONS (IV, V) ═══ --}}

        <!-- IV. Assessment -->
        <div class="mt-4 mb-3"><h3 style="font-size: 14px; font-weight: bold;">IV. ASSESSMENT:</h3></div>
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

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- V. Recommended Services -->
        <div class="mt-4 mb-3"><h3 style="font-size: 14px; font-weight: bold;">V. RECOMMENDED SERVICES AND ASSISTANCE:</h3></div>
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
    </div>

    @if(!$isEligible)
    <div style="background: #fef2f2; border: 2px solid #ef4444; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
        <h4 style="margin: 0 0 8px; font-size: 15px; font-weight: 800; color: #dc2626;"><i class="fas fa-shield-alt"></i> Please Provide a Justification</h4>
        <p style="margin: 0 0 12px; font-size: 13px; color: #7f1d1d;">A justification is <strong>required</strong> before overriding the 3-month eligibility rule. Please explain why this application should be allowed.</p>
        <textarea name="override_justification" rows="3" class="form-control" required placeholder="Explain why this application is being allowed before the 3-month period expires..." style="border: 2px solid #fca5a5; background: #fff;">{{ old('override_justification') }}</textarea>
    </div>
    @endif

    <div class="flex gap-2 mb-8">
        @if(!$isEligible)
            <button type="button" class="btn btn-primary" style="font-size: 16px; padding: 12px 30px; font-weight: bold; background: #dc2626; border-color: #dc2626;" onclick="document.getElementById('overrideModal').style.display='flex'"><i class="fas fa-exclamation-triangle"></i> Submit (Override 3-Month Rule)</button>
        @else
            <button type="submit" class="btn btn-primary" style="font-size: 16px; padding: 12px 30px; font-weight: bold; background: #047857; border-color: #047857;"><i class="fas fa-save"></i> Submit New Application</button>
        @endif
        <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="padding: 12px 30px; font-weight: bold;">Cancel</a>
    </div>
</form>

{{-- Override Confirmation Modal --}}
@if(!$isEligible)
<div id="overrideModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; width:100%; max-width:520px; border-radius:16px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="background:#fef2f2; padding:28px 32px 20px; text-align:center; border-bottom:1px solid #fecaca;">
            <div style="width:64px; height:64px; border-radius:50%; background:#fee2e2; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <i class="fas fa-exclamation-triangle" style="font-size:28px; color:#dc2626;"></i>
            </div>
            <h3 style="margin:0 0 8px; font-size:20px; font-weight:800; color:#991b1b;">3-Month Rule Override</h3>
            <p style="margin:0; font-size:14px; color:#7f1d1d; line-height:1.5;">This citizen is still within the <strong>3-month block period</strong>. Submitting this application will override the eligibility rule.</p>
        </div>
        <div style="padding:24px 32px; text-align:center;">
            <p style="margin:0 0 20px; font-size:14px; color:#475569;">Are you sure you want to proceed with this override?</p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button type="button" class="btn btn-outline" style="padding:10px 28px; font-weight:bold; font-size:14px;" onclick="document.getElementById('overrideModal').style.display='none'">Cancel</button>
                <button type="button" class="btn btn-primary" style="padding:10px 28px; font-weight:bold; font-size:14px; background:#dc2626; border-color:#dc2626;" onclick="document.getElementById('overrideModal').style.display='none'; document.getElementById('aicsForm').submit();"><i class="fas fa-check"></i> Yes, Submit Override</button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function toggleLock() {
    const isChecked = document.getElementById('editLockToggle').checked;
    const section = document.getElementById('lockedSections');
    const field = document.getElementById('unlockEditField');

    field.value = isChecked ? '1' : '0';

    if (isChecked) {
        section.classList.add('unlocked');
    } else {
        section.classList.remove('unlocked');
    }

    section.querySelectorAll('.locked-input').forEach(el => {
        if (el.tagName === 'SELECT') {
            el.disabled = !isChecked;
        } else {
            el.readOnly = !isChecked;
        }
    });

    section.querySelectorAll('.locked-hidden').forEach(el => {
        el.disabled = isChecked;
    });
}

function toggleAssistanceSpecify(sel) {
    document.getElementById('assistanceSpecifyInput').style.display = (sel.value === 'Referral' || sel.value === 'Others') ? 'block' : 'none';
}
function toggleSourceSpecify(sel) {
    const val = sel.value;
    const input = document.getElementById('sourceSpecifyInput');
    if(val === 'Priority Development Assistance Fund' || val === 'Others') {
        input.style.display = 'block';
        input.placeholder = val === 'Others' ? 'Specify source...' : 'Specify Legislator...';
    } else { input.style.display = 'none'; }
}
</script>
@endpush
@endsection
