@extends('layouts.app')
@section('title', 'AICS Registration Form')
@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

.osca-form-header { text-align: center; margin-bottom: 24px; font-family: 'Sora', sans-serif; }
.osca-form-header h2 { font-size: 18px; font-weight: 800; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 1px; }
.required-err { color: #dc2626; font-size: 11px; font-weight: 700; margin-left: 4px; background: #fee2e2; padding: 2px 6px; border-radius: 4px; }
.dynamic-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
.dynamic-table th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; padding: 8px; border: 1px solid var(--border); }
.dynamic-table td { padding: 4px; border: 1px solid var(--border); }
.dynamic-table tr:last-child td { border-bottom: 1px solid var(--border); }
.dynamic-table input, .dynamic-table select { width: 100%; border: none; padding: 6px; background: transparent; outline: none; font-size: 13px; }
.dynamic-table input:focus, .dynamic-table select:focus { background: #fff; box-shadow: 0 0 0 2px var(--accent) inset; border-radius: 4px; }
.btn-remove-row { background: #fee2e2; color: #dc2626; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; transition: background 0.2s; font-size: 11px; font-weight: bold; }
.btn-remove-row:hover { background: #fca5a5; }

/* Beneficiary Highlighting */
.beneficiary-section {
    background: #e0f2fe;
    border: 2px solid #38bdf8;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 24px;
}
.beneficiary-section h3 {
    color: #0369a1;
}
</style>
@endpush

@section('page_title')
<div class="flex items-center gap-4 w-full">
    <div class="page-header-icon senior" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
        <i class="fas fa-hand-holding-medical" style="font-size: 24px;"></i>
    </div>
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">AICS Application Form</h2>
        <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Assistance to Individuals in Crisis Situation</p>
    </div>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('aics.store') }}" id="aicsForm">
    @csrf

    <div style="margin-bottom: 40px; margin-top: 10px;">
        <div class="osca-form-header">
            <div style="font-size: 10px; font-weight: bold; text-align: left; margin-bottom: 10px;">AICS Intake Form</div>
            <h2>GENERAL INTAKE SHEET</h2>
            <div style="display: flex; justify-content: space-between; align-items: flex-end; font-weight: 600; font-size: 14px; margin-top: 16px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="flex items-center gap-2" style="width: 250px;">
                        <label style="font-weight: bold; font-size: 13px; white-space: nowrap;">Date of Application:</label>
                        <div style="flex:1;">
                            <input type="date" name="date" max="9999-12-31" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')<div class="required-err">Required</div>@enderror
                        </div>
                    </div>
                </div>
                <div style="text-align: right; line-height: 1.4;">
                    <!-- Right side empty for now -->
                </div>
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 3px solid var(--text-primary);">

        <!-- I. Client Info -->
        <div style="margin-bottom: 20px;">
            <h3 style="font-size: 14px; font-weight: bold;">I. CLIENT'S IDENTIFYING INFORMATION:</h3>
        </div>

        <!-- 1-3. Name, Sex, DOB -->
        <div class="form-grid mb-4" style="grid-template-columns: 2fr 2fr 1.5fr 1fr 1fr 1.5fr;">
            <div class="form-group">
                <label>Family Name <span class="required">*</span> @error('client_last_name')<span class="required-err">Required</span>@enderror</label>
                <input type="text" name="client_last_name" class="form-control" value="{{ old('client_last_name') }}" required>
            </div>
            <div class="form-group">
                <label>First Name <span class="required">*</span> @error('client_first_name')<span class="required-err">Required</span>@enderror</label>
                <input type="text" name="client_first_name" class="form-control" value="{{ old('client_first_name') }}" required>
            </div>
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="client_middle_name" class="form-control" value="{{ old('client_middle_name') }}">
            </div>
            <div class="form-group">
                <label>Suffix</label>
                <input type="text" name="client_suffix" class="form-control" value="{{ old('client_suffix') }}" placeholder="Jr, Sr, etc.">
            </div>
            <div class="form-group">
                <label>Sex <span class="required">*</span></label>
                <select name="sex" class="form-control" required>
                    <option value="">--</option>
                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Date of Birth <span class="required">*</span></label>
                <input type="date" name="birthdate" max="9999-12-31" class="form-control" value="{{ old('birthdate') }}" required>
            </div>
        </div>

        <!-- 4. Present Address (Dynamic) -->
        <fieldset style="border: 2px solid #e2e8f0; border-radius: 10px; padding: 16px 20px 12px; margin-bottom: 20px; background: #f8fafc;">
            <legend style="font-size: 13px; font-weight: 800; color: #0f172a; padding: 0 8px; text-transform: uppercase; letter-spacing: 0.5px;">📍 Present Address</legend>
            <div class="form-grid" style="grid-template-columns: 1.5fr 1.5fr 1.5fr 1.5fr 2fr; gap: 12px;">
                <div class="form-group mb-0">
                    <label>Region <span class="required">*</span></label>
                    <select name="region" id="regionSelect" class="form-control" required>
                        <option value="">Loading...</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>Province <span class="required">*</span></label>
                    <select name="province" id="provinceSelect" class="form-control" required disabled>
                        <option value="">Select Region First</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>City/Municipality <span class="required">*</span></label>
                    <select name="municipality" id="citySelect" class="form-control" required disabled>
                        <option value="">Select Province First</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>Barangay <span class="required">*</span></label>
                    <select name="barangay" id="barangaySelect" class="form-control" required disabled>
                        <option value="">Select City First</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>No./Street/Purok <span class="required">*</span></label>
                    <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                </div>
            </div>
        </fieldset>

        <!-- Hidden inputs to store actual names of locations instead of PSGC codes -->
        <input type="hidden" name="region_name" id="regionName" value="{{ old('region_name') }}">
        <input type="hidden" name="province_name" id="provinceName" value="{{ old('province_name') }}">
        <input type="hidden" name="municipality_name" id="cityName" value="{{ old('municipality_name') }}">
        <input type="hidden" name="barangay_name" id="barangayName" value="{{ old('barangay_name') }}">

        <!-- 5-8. Relation, Civil Status, Religion, Nationality -->
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group">
                <label>Relationship to Beneficiary</label>
                <input type="text" name="relationship_to_beneficiary" class="form-control" value="{{ old('relationship_to_beneficiary') }}">
            </div>
            <div class="form-group">
                <label>Civil Status <span class="required">*</span></label>
                <div style="display:flex; gap:8px;">
                    <select name="civil_status" class="form-control" id="civilStatusSelect" required onchange="toggleCivilStatus(this)">
                        <option value="">--</option>
                        <option value="Single" {{ old('civil_status') == 'Single' ? 'selected' : '' }}>Single</option>
                        <option value="Married" {{ old('civil_status') == 'Married' ? 'selected' : '' }}>Married</option>
                        <option value="Other" {{ !in_array(old('civil_status'), ['Single', 'Married', '']) ? 'selected' : '' }}>Other (Specify)</option>
                    </select>
                    <input type="text" name="civil_status_specify" id="civilStatusSpecify" class="form-control" value="{{ old('civil_status_specify') }}" placeholder="Specify" style="display:{{ !in_array(old('civil_status'), ['Single', 'Married', '']) && old('civil_status') ? 'block' : 'none' }};">
                </div>
            </div>
            <div class="form-group">
                <label>Religion</label>
                <input type="text" name="religion" class="form-control" value="{{ old('religion') }}">
            </div>
            <div class="form-group">
                <label>Nationality</label>
                <input type="text" name="nationality" class="form-control" value="{{ old('nationality', 'Filipino') }}">
            </div>
        </div>

        <!-- 9-12. Education, Occupation, Income, PhilHealth -->
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group">
                <label>Highest Educational Attainment</label>
                <input type="text" name="educational_attainment" class="form-control" value="{{ old('educational_attainment') }}">
            </div>
            <div class="form-group">
                <label>Skills/Occupation</label>
                <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}">
            </div>
            <div class="form-group">
                <label>Est. Monthly Income</label>
                <input type="number" step="0.01" name="estimated_monthly_income" class="form-control" value="{{ old('estimated_monthly_income') }}">
            </div>
            <div class="form-group">
                <label>PhilHealth No.</label>
                <input type="text" name="philhealth_no" class="form-control" value="{{ old('philhealth_no') }}">
            </div>
        </div>

        <!-- 13-15. Admission, Referral, Contact -->
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr; background: #f8fafc; padding: 12px; border-radius: 8px;">
            <div class="form-group mb-0">
                <label>Mode of Admission <span class="required">*</span></label>
                <select name="mode_of_admission" class="form-control" id="modeAdmission" required onchange="toggleReferral(this)">
                    <option value="Walk-in" {{ old('mode_of_admission') == 'Walk-in' ? 'selected' : '' }}>Walk-in</option>
                    <option value="Referral" {{ old('mode_of_admission') == 'Referral' ? 'selected' : '' }}>Referral</option>
                </select>
            </div>
            <div class="form-group mb-0" id="refPartyDiv" style="display: {{ old('mode_of_admission') == 'Referral' ? 'block' : 'none' }}">
                <label>Referring Party</label>
                <input type="text" name="referring_party" class="form-control" value="{{ old('referring_party') }}">
            </div>
            <div class="form-group mb-0">
                <label>Contact # <span class="required">*</span></label>
                <input type="text" name="contact" class="form-control" value="{{ old('contact') }}" required>
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- II. Beneficiary Info (Highlighted) -->
        <div class="beneficiary-section">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 12px;"><i class="fas fa-user-tag"></i> II. BENEFICIARY'S IDENTIFYING INFORMATION: <span style="font-weight: normal; font-style: italic; color:#0c4a6e;">(Fill only if Beneficiary is NOT the Client above)</span></h3>
            
            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 0.5fr 0.5fr 1fr 1fr;">
                <div class="form-group mb-0">
                    <label>Last Name</label>
                    <input type="text" name="beneficiary_last_name" class="form-control" value="{{ old('beneficiary_last_name') }}">
                </div>
                <div class="form-group mb-0">
                    <label>First Name</label>
                    <input type="text" name="beneficiary_first_name" class="form-control" value="{{ old('beneficiary_first_name') }}">
                </div>
                <div class="form-group mb-0">
                    <label>Middle Name</label>
                    <input type="text" name="beneficiary_middle_name" class="form-control" value="{{ old('beneficiary_middle_name') }}">
                </div>
                <div class="form-group mb-0">
                    <label>Suffix</label>
                    <input type="text" name="beneficiary_suffix" class="form-control" value="{{ old('beneficiary_suffix') }}" placeholder="Jr, Sr">
                </div>
                <div class="form-group mb-0">
                    <label>Sex</label>
                    <select name="beneficiary_sex" class="form-control">
                        <option value="">--</option>
                        <option value="Male" {{ old('beneficiary_sex') == 'Male' ? 'selected' : '' }}>M</option>
                        <option value="Female" {{ old('beneficiary_sex') == 'Female' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>Date of Birth</label>
                    <input type="date" name="beneficiary_dob" max="9999-12-31" class="form-control" value="{{ old('beneficiary_dob') }}" onclick="this.showPicker()">
                </div>
                <div class="form-group mb-0">
                    <label>Place of Birth</label>
                    <input type="text" name="beneficiary_place_of_birth" class="form-control" value="{{ old('beneficiary_place_of_birth') }}">
                </div>
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- III. Family Composition -->
        <div class="mt-4 mb-2">
            <h3 style="font-size: 13px; font-weight: bold;">III. FAMILY COMPOSITION:</h3>
        </div>
        <div id="familyContainer">
            @for($i=0; $i<1; $i++)
            <div class="family-member-card" style="background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; padding: 16px; margin-bottom: 16px; position: relative;">
                <button type="button" class="btn-remove-row" style="position: absolute; top: 12px; right: 12px;" onclick="this.closest('.family-member-card').remove()"><i class="fas fa-times"></i> Remove</button>
                <h4 style="font-size: 12px; font-weight: 800; margin-bottom: 12px; color: var(--text-secondary); text-transform: uppercase;">Family Member</h4>
                
                <div class="form-grid mb-3" style="grid-template-columns: 2fr 2fr 1fr 1.5fr;">
                    <div class="form-group mb-0">
                        <label>Last Name</label>
                        <input type="text" name="family[{{$i}}][last_name]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>First Name</label>
                        <input type="text" name="family[{{$i}}][first_name]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Middle Name</label>
                        <input type="text" name="family[{{$i}}][middle_name]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Sex</label>
                        <select name="family[{{$i}}][sex]" class="form-control">
                            <option value=""></option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 1.5fr 1.5fr 1fr;">
                    <div class="form-group mb-0">
                        <label>Birthdate</label>
                        <input type="date" name="family[{{$i}}][birth_date]" max="9999-12-31" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Civil Status</label>
                        <select name="family[{{$i}}][civil_status]" class="form-control">
                            <option value=""></option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Widowed">Widowed</option>
                            <option value="Separated">Separated</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label>Relation</label>
                        <input type="text" name="family[{{$i}}][relationship]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Education</label>
                        <input type="text" name="family[{{$i}}][educational_attainment]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Occupation</label>
                        <input type="text" name="family[{{$i}}][occupation]" class="form-control">
                    </div>
                    <div class="form-group mb-0">
                        <label>Income</label>
                        <input type="number" step="0.01" name="family[{{$i}}][monthly_income]" class="form-control">
                    </div>
                </div>
            </div>
            @endfor
        </div>
        <button type="button" class="btn btn-outline btn-sm mb-6 mt-2" onclick="addFamilyRow()" style="font-weight: bold; width: 100%; border: 2px dashed #cbd5e1; color: #475569; background: transparent; padding: 12px;"><i class="fas fa-plus"></i> Add Another Family Member</button>

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- IV. Assessment -->
        <div class="mt-4 mb-3">
            <h3 style="font-size: 14px; font-weight: bold;">IV. ASSESSMENT:</h3>
        </div>
        <div class="form-group mb-4">
            <label>Problem/s Presented <span class="required">*</span></label>
            <textarea name="problem_presented" rows="3" class="form-control" required>{{ old('problem_presented') }}</textarea>
        </div>
        <div class="form-group mb-4">
            <label>Social Worker's Assessment</label>
            <textarea name="social_worker_assessment" rows="3" class="form-control">{{ old('social_worker_assessment') }}</textarea>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label>Client Category</label>
                <select name="client_category" class="form-control">
                    <option value="">Select Category...</option>
                    <option value="Senior Citizen">Senior Citizen</option>
                    <option value="Person with Disability">Person with Disability</option>
                    <option value="Solo Parent">Solo Parent</option>
                    <option value="Family Head">Family Head and Other Needy Adult</option>
                    <option value="Women in Especially Difficult Circumstances">Women in Especially Difficult Circumstances</option>
                    <option value="Children in Need of Special Protection">Children in Need of Special Protection</option>
                    <option value="Youth in Need of Special Protection">Youth in Need of Special Protection</option>
                </select>
            </div>
            <div class="form-group">
                <label>Sub Category</label>
                <input type="text" name="client_sub_category" class="form-control" value="{{ old('client_sub_category') }}">
            </div>
        </div>

        <hr class="mb-4" style="border: none; border-top: 1px solid var(--border);">

        <!-- V. Recommended Services -->
        <div class="mt-4 mb-3">
            <h3 style="font-size: 14px; font-weight: bold;">V. RECOMMENDED SERVICES AND ASSISTANCE:</h3>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr 1fr;">
            <div class="form-group">
                <label>Nature of Service / Assistance <span class="required">*</span></label>
                <select name="assistance_type" class="form-control" id="assistanceType" onchange="toggleAssistanceSpecify(this)" required>
                    <option value="">Select...</option>
                    <option value="Counseling">Counseling</option>
                    <option value="Legal Assistance">Legal Assistance</option>
                    <option value="Referral">Referral (Specify)</option>
                    <option value="Financial">Financial Assistance</option>
                    <option value="Food Subsidy">Food Subsidy</option>
                    <option value="Livelihood">Livelihood</option>
                    <option value="Educational">Educational</option>
                    <option value="Medical">Medical</option>
                    <option value="Burial">Burial</option>
                    <option value="Transportation">Transportation</option>
                    <option value="Others">Others (Specify)</option>
                </select>
                <input type="text" name="assistance_type_specify" id="assistanceSpecifyInput" class="form-control mt-2" placeholder="Specify details..." style="display:none;">
            </div>
            <div class="form-group">
                <label>Amount of Financial Assistance <span class="required">*</span></label>
                <div style="display:flex;">
                    <span style="background:#f1f5f9; padding:8px 12px; border-radius:4px 0 0 4px; font-weight:bold; color:#64748b; font-size:13px;">PHP</span>
                    <input type="number" step="0.01" name="amount_requested" class="form-control" placeholder="e.g. 5000.00" style="border-radius: 0 4px 4px 0;" required>
                </div>
            </div>
            <div class="form-group">
                <label>Mode of Financial Assistance <span class="required">*</span></label>
                <select name="mode_of_financial_assistance" class="form-control" required>
                    <option value="Cash">Cash</option>
                    <option value="Check">Check</option>
                    <option value="Guarantee Letter">Guarantee Letter</option>
                </select>
            </div>
        </div>

        <div class="form-group mb-4" style="background: #f8fafc; padding: 12px; border-radius: 8px;">
            <label>Source of Assistance</label>
            <select name="source_of_assistance" class="form-control" id="sourceAssistance" onchange="toggleSourceSpecify(this)">
                <option value="">None / Not Applicable</option>
                <option value="Regular Funds">Regular Funds</option>
                <option value="Donation">Donation</option>
                <option value="Priority Development Assistance Fund">Priority Development Assistance Fund (Specify Legislator)</option>
                <option value="Others">Others (Specify)</option>
            </select>
            <input type="text" name="source_of_assistance_specify" id="sourceSpecifyInput" class="form-control mt-2" placeholder="Specify legislator or other source..." style="display:none;">
        </div>

        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label>Interviewed By: (Social Worker) <span class="required">*</span></label>
                <input type="text" name="interviewed_by" class="form-control" value="{{ old('interviewed_by') }}" required placeholder="Name of Social Worker">
            </div>
            <div class="form-group">
                <label>Reviewed and Approved By: (Unit Head) <span class="required">*</span></label>
                <input type="text" name="reviewed_approved_by" class="form-control" value="{{ old('reviewed_approved_by') }}" required placeholder="Name of Unit Head">
            </div>
        </div>

    </div>

    <div class="flex gap-2 mb-8">
        <button type="submit" class="btn btn-primary" style="font-size: 16px; padding: 12px 30px; font-weight: bold; background: #047857; border-color: #047857;"><i class="fas fa-save"></i> Submit Single AICS Intake</button>
        <a href="{{ route('aics.index') }}" class="btn btn-outline" style="padding: 12px 30px; font-weight: bold;">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
let famCount = 1;
function addFamilyRow() {
    const container = document.getElementById('familyContainer');
    const card = document.createElement('div');
    card.className = 'family-member-card';
    card.style.cssText = 'background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; padding: 16px; margin-bottom: 16px; position: relative;';
    
    card.innerHTML = `
        <button type="button" class="btn-remove-row" style="position: absolute; top: 12px; right: 12px;" onclick="this.closest('.family-member-card').remove()"><i class="fas fa-times"></i> Remove</button>
        <h4 style="font-size: 12px; font-weight: 800; margin-bottom: 12px; color: var(--text-secondary); text-transform: uppercase;">Family Member</h4>
        
        <div class="form-grid mb-3" style="grid-template-columns: 2fr 2fr 1fr 1.5fr;">
            <div class="form-group mb-0">
                <label>Last Name</label>
                <input type="text" name="family[${famCount}][last_name]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>First Name</label>
                <input type="text" name="family[${famCount}][first_name]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>M.I.</label>
                <input type="text" name="family[${famCount}][middle_name]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>Sex</label>
                <select name="family[${famCount}][sex]" class="form-control">
                    <option value=""></option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
        </div>

        <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 1.5fr 1.5fr 1fr;">
            <div class="form-group mb-0">
                <label>Birthdate</label>
                <input type="date" name="family[${famCount}][birth_date]" max="9999-12-31" class="form-control" onclick="this.showPicker()">
            </div>
            <div class="form-group mb-0">
                <label>Civil Status</label>
                <select name="family[${famCount}][civil_status]" class="form-control">
                    <option value=""></option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                </select>
            </div>
            <div class="form-group mb-0">
                <label>Relation</label>
                <input type="text" name="family[${famCount}][relationship]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>Education</label>
                <input type="text" name="family[${famCount}][educational_attainment]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>Occupation</label>
                <input type="text" name="family[${famCount}][occupation]" class="form-control">
            </div>
            <div class="form-group mb-0">
                <label>Income</label>
                <input type="number" step="0.01" name="family[${famCount}][monthly_income]" class="form-control">
            </div>
        </div>
    `;
    container.appendChild(card);
    famCount++;
}

function toggleReferral(sel) {
    document.getElementById('refPartyDiv').style.display = sel.value === 'Referral' ? 'block' : 'none';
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
    } else {
        input.style.display = 'none';
    }
}

function toggleCivilStatus(sel) {
    document.getElementById('civilStatusSpecify').style.display = sel.value === 'Other' ? 'block' : 'none';
}

// PSGC PH Locations Dynamic Dropdown logic
document.addEventListener('DOMContentLoaded', async function() {
    const regionSelect = document.getElementById('regionSelect');
    const provinceSelect = document.getElementById('provinceSelect');
    const citySelect = document.getElementById('citySelect');
    const barangaySelect = document.getElementById('barangaySelect');
    
    const regName = document.getElementById('regionName');
    const provName = document.getElementById('provinceName');
    const cityName = document.getElementById('cityName');
    const brgyName = document.getElementById('barangayName');

    try {
        const res = await fetch('https://psgc.gitlab.io/api/regions/');
        const regions = await res.json();
        regionSelect.innerHTML = '<option value="">Select Region</option>';
        let defaultRegionCode = null;
        regions.forEach(r => {
            let opt = new Option(r.name, r.code);
            regionSelect.add(opt);
            if (r.name.toLowerCase().includes('central visayas') || r.name.includes('VII')) {
                defaultRegionCode = r.code;
            }
        });
        // Auto-select Central Visayas
        if (defaultRegionCode) {
            regionSelect.value = defaultRegionCode;
            regName.value = 'Central Visayas';
            regionSelect.dispatchEvent(new Event('change'));
        }
    } catch(e) {
        regionSelect.innerHTML = '<option value="">Failed to load regions</option>';
    }

    regionSelect.addEventListener('change', async function() {
        regName.value = this.options[this.selectedIndex].text;
        provinceSelect.innerHTML = '<option value="">Loading...</option>';
        provinceSelect.disabled = true;
        citySelect.innerHTML = '<option value="">Select Province First</option>';
        citySelect.disabled = true;
        barangaySelect.innerHTML = '<option value="">Select City First</option>';
        barangaySelect.disabled = true;

        if(!this.value) return;

        try {
            const res = await fetch(`https://psgc.gitlab.io/api/regions/${this.value}/provinces/`);
            const provinces = await res.json();
            provinceSelect.innerHTML = '<option value="">Select Province</option>';
            let defaultProvCode = null;
            provinces.forEach(p => {
                provinceSelect.add(new Option(p.name, p.code));
                if (p.name.toLowerCase().includes('bohol')) defaultProvCode = p.code;
            });
            provinceSelect.disabled = false;
            // Auto-select Bohol
            if (defaultProvCode) {
                provinceSelect.value = defaultProvCode;
                provName.value = 'Bohol';
                provinceSelect.dispatchEvent(new Event('change'));
            }
        } catch(e) {}
    });

    provinceSelect.addEventListener('change', async function() {
        provName.value = this.options[this.selectedIndex].text;
        citySelect.innerHTML = '<option value="">Loading...</option>';
        citySelect.disabled = true;
        barangaySelect.innerHTML = '<option value="">Select City First</option>';
        barangaySelect.disabled = true;

        if(!this.value) return;

        try {
            const res = await fetch(`https://psgc.gitlab.io/api/provinces/${this.value}/cities-municipalities/`);
            const cities = await res.json();
            citySelect.innerHTML = '<option value="">Select City/Municipality</option>';
            let defaultCityCode = null;
            cities.forEach(c => {
                citySelect.add(new Option(c.name, c.code));
                if (c.name.toLowerCase().includes('balilihan')) defaultCityCode = c.code;
            });
            citySelect.disabled = false;
            // Auto-select Balilihan
            if (defaultCityCode) {
                citySelect.value = defaultCityCode;
                cityName.value = 'Balilihan';
                citySelect.dispatchEvent(new Event('change'));
            }
        } catch(e) {}
    });

    citySelect.addEventListener('change', async function() {
        cityName.value = this.options[this.selectedIndex].text;
        barangaySelect.innerHTML = '<option value="">Loading...</option>';
        barangaySelect.disabled = true;

        if(!this.value) return;

        try {
            const res = await fetch(`https://psgc.gitlab.io/api/cities-municipalities/${this.value}/barangays/`);
            const brgys = await res.json();
            barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
            brgys.forEach(b => barangaySelect.add(new Option(b.name, b.code)));
            barangaySelect.disabled = false;
        } catch(e) {}
    });

    barangaySelect.addEventListener('change', function() {
        brgyName.value = this.options[this.selectedIndex].text;
    });
});
</script>
@endpush
@endsection
