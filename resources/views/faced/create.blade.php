@extends('layouts.app')
@section('title', 'Add Family')
@section('page_title', 'FACED — Add Family')

@section('content')
<div class="page-header">
    <div class="page-header-icon faced"><i class="fas fa-plus"></i></div>
    <div><h2>Add New Family</h2><p>FACED Registration Form</p></div>
</div>

<form method="POST" action="{{ route('faced.store') }}">
    @csrf
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title">Personal Information</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Last Name <span class="required">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required></div>
                <div class="form-group"><label>First Name <span class="required">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" value="{{ old('suffix') }}" placeholder="Jr., Sr., III"></div>
                <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}"></div>
                <div class="form-group"><label>Sex</label><select name="sex" class="form-control"><option value="">--</option><option value="Male">Male</option><option value="Female">Female</option></select></div>
                <div class="form-group"><label>Civil Status</label><select name="civil_status" class="form-control"><option value="">--</option><option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option><option>Live-in</option></select></div>
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="{{ old('religion') }}"></div>
                <div class="form-group"><label>Education</label><input type="text" name="education" class="form-control" value="{{ old('education') }}"></div>
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}"></div>
                <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01" value="{{ old('monthly_income') }}"></div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title">Contact & Address</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Primary Contact</label><input type="text" name="contact_primary" class="form-control" value="{{ old('contact_primary') }}"></div>
                <div class="form-group"><label>Secondary Contact</label><input type="text" name="contact_secondary" class="form-control" value="{{ old('contact_secondary') }}"></div>
                <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options', ['selected' => old('barangay')])</select></div>
                <div class="form-group"><label>Purok</label><input type="text" name="purok" class="form-control" value="{{ old('purok') }}"></div>
                <div class="form-group col-span-2"><label>Full Address</label><textarea name="address" class="form-control">{{ old('address') }}</textarea></div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title">IDs & Notes</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>ID Type</label><input type="text" name="id_type" class="form-control" value="{{ old('id_type') }}"></div>
                <div class="form-group"><label>ID Number</label><input type="text" name="id_number" class="form-control" value="{{ old('id_number') }}"></div>
                <div class="form-group"><label>PhilHealth No.</label><input type="text" name="philhealth_no" class="form-control" value="{{ old('philhealth_no') }}"></div>
                <div class="form-group"><label>4Ps No.</label><input type="text" name="fourps_no" class="form-control" value="{{ old('fourps_no') }}"></div>
                <div class="form-group col-full"><label>Remarks</label><textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea></div>
            </div>
        </div>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-indigo"><i class="fas fa-save"></i> Save Family</button>
        <a href="{{ route('faced.index') }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endsection
