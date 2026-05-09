@extends('layouts.app')
@section('title', 'Edit — ' . $family->full_name)

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('faced.show', $family->family_id) }}" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#f1f5f9;color:#64748b;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 4px 10px rgba(79,70,229,.3);">
        <i class="fas fa-edit" style="font-size:20px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">Edit Card</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;">{{ $family->full_name }} — Family ID #{{ $family->family_id }}</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}
</style>
@endpush

@section('content')
@if($errors->any())
<div style="background:#fef2f2;border:1px solid #fee2e2;border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#b91c1c;font-size:13px;">
    <strong><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>Please fix the following:</strong>
    <ul style="margin:6px 0 0;padding-left:20px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('faced.update', $family->family_id) }}" id="facedEditForm">
    @csrf @method('PUT')

    {{-- ── SECTION I: FAMILY HEAD ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-user" style="color:#6366f1;margin-right:8px;"></i>Section I — Family Head</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Last Name <span class="required">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $family->last_name) }}" required></div>
                <div class="form-group"><label>First Name <span class="required">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $family->first_name) }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $family->middle_name) }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" value="{{ old('suffix', $family->suffix) }}" placeholder="Jr., Sr., III"></div>
                <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $family->birthdate?->format('Y-m-d')) }}"></div>
                <div class="form-group">
                    <label>Sex</label>
                    <select name="sex" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach(['Male','Female'] as $s)<option {{ old('sex', $family->sex)==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Civil Status</label>
                    <select name="civil_status" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach(['Single','Married','Widowed','Separated','Live-in'] as $cs)
                        <option {{ old('civil_status', $family->civil_status)==$cs?'selected':'' }}>{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="{{ old('religion', $family->religion) }}"></div>
                <div class="form-group"><label>Education</label><input type="text" name="education" class="form-control" value="{{ old('education', $family->education) }}"></div>
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation', $family->occupation) }}"></div>
                <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01" value="{{ old('monthly_income', $family->monthly_income) }}"></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION II: CONTACT & ADDRESS ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-map-marker-alt" style="color:#6366f1;margin-right:8px;"></i>Section II — Contact & Address</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Primary Contact</label><input type="text" name="contact_primary" class="form-control" value="{{ old('contact_primary', $family->contact_primary) }}"></div>
                <div class="form-group"><label>Secondary Contact</label><input type="text" name="contact_secondary" class="form-control" value="{{ old('contact_secondary', $family->contact_secondary) }}"></div>
                <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control"><option value="">-- Select --</option>@include('partials.barangay_options', ['selected' => old('barangay', $family->barangay)])</select></div>
                <div class="form-group"><label>Purok</label><input type="text" name="purok" class="form-control" value="{{ old('purok', $family->purok) }}"></div>
                <div class="form-group col-span-2"><label>Full Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $family->address) }}</textarea></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION III: IDs & NOTES ── --}}
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title"><i class="fas fa-id-card" style="color:#6366f1;margin-right:8px;"></i>Section III — IDs & Notes</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>ID Type</label><input type="text" name="id_type" class="form-control" value="{{ old('id_type', $family->id_type) }}"></div>
                <div class="form-group"><label>ID Number</label><input type="text" name="id_number" class="form-control" value="{{ old('id_number', $family->id_number) }}"></div>
                <div class="form-group"><label>PhilHealth No.</label><input type="text" name="philhealth_no" class="form-control" value="{{ old('philhealth_no', $family->philhealth_no) }}"></div>
                <div class="form-group"><label>4Ps No.</label><input type="text" name="fourps_no" class="form-control" value="{{ old('fourps_no', $family->fourps_no) }}"></div>
                <div class="form-group col-full"><label>Remarks</label><textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $family->remarks) }}</textarea></div>
            </div>
        </div>
    </div>

    {{-- ── SUBMIT ── --}}
    <div class="flex gap-2" style="margin-top:8px;">
        <button type="submit" class="btn btn-primary" style="font-weight:bold;padding:12px 28px;background:linear-gradient(135deg,#4f46e5,#6366f1);border:none;box-shadow:0 4px 10px rgba(79,70,229,.3);border-radius:10px;">
            <i class="fas fa-save" style="margin-right:6px;"></i> Update Card
        </button>
        <a href="{{ route('faced.show', $family->family_id) }}" class="btn btn-outline" style="padding:12px 20px;">Cancel</a>
        <form method="POST" action="{{ route('faced.destroy', $family->family_id) }}" onsubmit="return confirm('Are you sure? This will soft-delete this family record.')" style="margin-left:auto;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#fee2e2;background:#fef2f2;padding:12px 20px;font-weight:700;">
                <i class="fas fa-trash" style="margin-right:6px;"></i> Delete
            </button>
        </form>
    </div>
</form>
@endsection

@push('scripts')
<script>
var isDirty = false;
document.getElementById('facedEditForm').addEventListener('input', function() { isDirty = true; });
window.addEventListener('beforeunload', function(e) { if (isDirty) { e.preventDefault(); e.returnValue = ''; } });
document.getElementById('facedEditForm').addEventListener('submit', function() { isDirty = false; });
</script>
@endpush
