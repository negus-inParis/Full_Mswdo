@extends('layouts.app')
@section('title', 'New FACED Card')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('faced.index') }}" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#f1f5f9;color:#64748b;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 4px 10px rgba(79,70,229,.3);">
        <i class="fas fa-plus" style="font-size:20px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">New FACED Card</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;">Family Assessment for Community Empowerment & Development</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}

/* Member repeater */
.member-entry {
    background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;
    margin-bottom:12px;position:relative;
}
.member-entry .remove-member {
    position:absolute;top:10px;right:10px;width:28px;height:28px;border-radius:8px;
    background:#fef2f2;color:#ef4444;border:1px solid #fee2e2;cursor:pointer;
    display:flex;align-items:center;justify-content:center;font-size:12px;transition:all .2s;
}
.member-entry .remove-member:hover { background:#ef4444;color:#fff; }
.member-number {
    font-size:11px;font-weight:800;color:#6366f1;text-transform:uppercase;
    letter-spacing:.5px;margin-bottom:10px;
}
</style>
@endpush

@section('content')
@if($errors->any())
<div style="background:#fef2f2;border:1px solid #fee2e2;border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#b91c1c;font-size:13px;">
    <strong><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>Please fix the following:</strong>
    <ul style="margin:6px 0 0;padding-left:20px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('faced.store') }}" id="facedForm">
    @csrf

    {{-- ── SECTION I: FAMILY HEAD ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-user" style="color:#6366f1;margin-right:8px;"></i>Section I — Family Head</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Last Name <span class="required">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required></div>
                <div class="form-group"><label>First Name <span class="required">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" value="{{ old('suffix') }}" placeholder="Jr., Sr., III"></div>
                <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}"></div>
                <div class="form-group">
                    <label>Sex</label>
                    <select name="sex" class="form-control">
                        <option value="">-- Select --</option>
                        <option {{ old('sex')=='Male'?'selected':'' }}>Male</option>
                        <option {{ old('sex')=='Female'?'selected':'' }}>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Civil Status</label>
                    <select name="civil_status" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach(['Single','Married','Widowed','Separated','Live-in'] as $cs)
                        <option {{ old('civil_status')==$cs?'selected':'' }}>{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="{{ old('religion') }}"></div>
                <div class="form-group"><label>Education</label><input type="text" name="education" class="form-control" value="{{ old('education') }}"></div>
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}"></div>
                <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01" value="{{ old('monthly_income') }}" placeholder="0.00"></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION II: CONTACT & ADDRESS ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-map-marker-alt" style="color:#6366f1;margin-right:8px;"></i>Section II — Contact & Address</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Primary Contact</label><input type="text" name="contact_primary" class="form-control" value="{{ old('contact_primary') }}" placeholder="09XX-XXX-XXXX"></div>
                <div class="form-group"><label>Secondary Contact</label><input type="text" name="contact_secondary" class="form-control" value="{{ old('contact_secondary') }}"></div>
                <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control"><option value="">-- Select --</option>@include('partials.barangay_options', ['selected' => old('barangay')])</select></div>
                <div class="form-group"><label>Purok</label><input type="text" name="purok" class="form-control" value="{{ old('purok') }}"></div>
                <div class="form-group col-span-2"><label>Full Address</label><textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION III: IDs & NOTES ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-id-card" style="color:#6366f1;margin-right:8px;"></i>Section III — IDs & Notes</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>ID Type</label><input type="text" name="id_type" class="form-control" value="{{ old('id_type') }}" placeholder="e.g. PhilSys, Voter's"></div>
                <div class="form-group"><label>ID Number</label><input type="text" name="id_number" class="form-control" value="{{ old('id_number') }}"></div>
                <div class="form-group"><label>PhilHealth No.</label><input type="text" name="philhealth_no" class="form-control" value="{{ old('philhealth_no') }}"></div>
                <div class="form-group"><label>4Ps No.</label><input type="text" name="fourps_no" class="form-control" value="{{ old('fourps_no') }}"></div>
                <div class="form-group col-full"><label>Remarks</label><textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION IV: FAMILY MEMBERS (REPEATER) ── --}}
    <div class="form-section">
        <div class="form-section-header">
            <span class="form-section-title"><i class="fas fa-users" style="color:#6366f1;margin-right:8px;"></i>Section IV — Family Members</span>
            <button type="button" id="addMemberBtn" class="btn btn-outline btn-sm" style="margin-left:auto;font-weight:700;color:#6366f1;border-color:#c7d2fe;">
                <i class="fas fa-plus" style="margin-right:4px;"></i> Add Member
            </button>
        </div>
        <div class="form-section-body" id="membersContainer">
            <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px;" id="noMembersMsg">
                <i class="fas fa-user-plus" style="font-size:20px;margin-bottom:6px;display:block;opacity:.5;"></i>
                Click "Add Member" to add family members.
            </div>
        </div>
    </div>

    {{-- ── SUBMIT ── --}}
    <div class="flex gap-2" style="margin-top:8px;">
        <button type="submit" class="btn btn-primary" style="font-weight:bold;padding:12px 28px;background:linear-gradient(135deg,#4f46e5,#6366f1);border:none;box-shadow:0 4px 10px rgba(79,70,229,.3);border-radius:10px;">
            <i class="fas fa-save" style="margin-right:6px;"></i> Save Card
        </button>
        <a href="{{ route('faced.index') }}" class="btn btn-outline" style="padding:12px 20px;">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
var memberIndex = 0;
var container = document.getElementById('membersContainer');
var noMsg = document.getElementById('noMembersMsg');

document.getElementById('addMemberBtn').addEventListener('click', function() {
    noMsg.style.display = 'none';
    memberIndex++;
    var div = document.createElement('div');
    div.className = 'member-entry';
    div.innerHTML = '<div class="member-number">Member #' + memberIndex + '</div>'
        + '<button type="button" class="remove-member" onclick="this.parentElement.remove();checkEmpty();"><i class="fas fa-times"></i></button>'
        + '<div class="form-grid">'
        + '<div class="form-group"><label>Last Name</label><input type="text" name="members['+memberIndex+'][last_name]" class="form-control"></div>'
        + '<div class="form-group"><label>First Name</label><input type="text" name="members['+memberIndex+'][first_name]" class="form-control"></div>'
        + '<div class="form-group"><label>Middle Name</label><input type="text" name="members['+memberIndex+'][middle_name]" class="form-control"></div>'
        + '<div class="form-group"><label>Suffix</label><input type="text" name="members['+memberIndex+'][suffix]" class="form-control"></div>'
        + '<div class="form-group"><label>Relationship</label>'
        + '<select name="members['+memberIndex+'][relationship]" class="form-control">'
        + '<option value="">-- Select --</option>'
        + '<option>Spouse</option><option>Son</option><option>Daughter</option>'
        + '<option>Father</option><option>Mother</option><option>Brother</option>'
        + '<option>Sister</option><option>Grandchild</option><option>Relative</option><option>Other</option>'
        + '</select></div>'
        + '<div class="form-group"><label>Birthdate</label><input type="date" name="members['+memberIndex+'][birthdate]" class="form-control"></div>'
        + '<div class="form-group"><label>Sex</label><select name="members['+memberIndex+'][sex]" class="form-control"><option value="">--</option><option>Male</option><option>Female</option></select></div>'
        + '<div class="form-group"><label>Civil Status</label><select name="members['+memberIndex+'][civil_status]" class="form-control"><option value="">--</option><option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option></select></div>'
        + '<div class="form-group"><label>Education</label><input type="text" name="members['+memberIndex+'][education]" class="form-control"></div>'
        + '<div class="form-group"><label>Occupation</label><input type="text" name="members['+memberIndex+'][occupation]" class="form-control"></div>'
        + '<div class="form-group"><label>Monthly Income</label><input type="number" name="members['+memberIndex+'][monthly_income]" class="form-control" step="0.01"></div>'
        + '</div>';
    container.appendChild(div);
});

function checkEmpty() {
    if (container.querySelectorAll('.member-entry').length === 0) {
        noMsg.style.display = 'block';
    }
}

// Dirty form tracker
var isDirty = false;
document.getElementById('facedForm').addEventListener('input', function() { isDirty = true; });
window.addEventListener('beforeunload', function(e) {
    if (isDirty) { e.preventDefault(); e.returnValue = ''; }
});
document.getElementById('facedForm').addEventListener('submit', function() { isDirty = false; });
</script>
@endpush
