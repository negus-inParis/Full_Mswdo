@extends('layouts.app')
@section('title', 'Edit Family')
@section('page_title', 'FACED — Edit Family')

@section('content')
<div class="page-header">
    <div class="page-header-icon faced"><i class="fas fa-edit"></i></div>
    <div><h2>Edit Family Record</h2><p>{{ $family->full_name }}</p></div>
</div>

<form method="POST" action="{{ route('faced.update', $family->family_id) }}">
    @csrf @method('PUT')
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title">Personal Information</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Last Name <span class="required">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $family->last_name) }}" required></div>
                <div class="form-group"><label>First Name <span class="required">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $family->first_name) }}" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $family->middle_name) }}"></div>
                <div class="form-group"><label>Suffix</label><input type="text" name="suffix" class="form-control" value="{{ old('suffix', $family->suffix) }}"></div>
                <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $family->birthdate?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label>Sex</label><select name="sex" class="form-control"><option value="">--</option><option value="Male" {{ $family->sex=='Male'?'selected':'' }}>Male</option><option value="Female" {{ $family->sex=='Female'?'selected':'' }}>Female</option></select></div>
                <div class="form-group"><label>Civil Status</label><select name="civil_status" class="form-control"><option value="">--</option>@foreach(['Single','Married','Widowed','Separated','Live-in'] as $cs)<option {{ $family->civil_status==$cs?'selected':'' }}>{{ $cs }}</option>@endforeach</select></div>
                <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation', $family->occupation) }}"></div>
                <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01" value="{{ old('monthly_income', $family->monthly_income) }}"></div>
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="{{ old('religion', $family->religion) }}"></div>
                <div class="form-group"><label>Education</label><input type="text" name="education" class="form-control" value="{{ old('education', $family->education) }}"></div>
            </div>
        </div>
    </div>
    <div class="form-section">
        <div class="form-section-header"><span class="form-section-title">Contact & Address</span></div>
        <div class="form-section-body">
            <div class="form-grid">
                <div class="form-group"><label>Primary Contact</label><input type="text" name="contact_primary" class="form-control" value="{{ old('contact_primary', $family->contact_primary) }}"></div>
                <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options', ['selected' => old('barangay', $family->barangay)])</select></div>
                <div class="form-group"><label>Purok</label><input type="text" name="purok" class="form-control" value="{{ old('purok', $family->purok) }}"></div>
                <div class="form-group col-span-2"><label>Address</label><textarea name="address" class="form-control">{{ old('address', $family->address) }}</textarea></div>
            </div>
        </div>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn btn-indigo"><i class="fas fa-save"></i> Update</button>
        <a href="{{ route('faced.show', $family->family_id) }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endsection
