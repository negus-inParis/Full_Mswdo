@extends('layouts.app')
@section('title', 'Add PWD')
@section('content')
<form method="POST" action="{{ route('pwd.store') }}">@csrf
<div class="form-section"><div class="form-section-header"><span class="form-section-title">New PWD Record</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Last Name*</label><input type="text" name="last_name" class="form-control" required></div>
    <div class="form-group"><label>First Name*</label><input type="text" name="first_name" class="form-control" required></div>
    <div class="form-group"><label>PWD ID No.</label><input type="text" name="pwd_id_no" class="form-control"></div>
    <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control"></div>
    <div class="form-group"><label>Sex</label><select name="sex" class="form-control"><option value="">--</option><option>Male</option><option>Female</option></select></div>
    <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options')</select></div>
    <div class="form-group"><label>Disability Type</label><select name="disability_type" class="form-control"><option value="">--</option><option>Physical</option><option>Visual</option><option>Hearing</option><option>Speech</option><option>Intellectual</option><option>Psychosocial</option><option>Learning</option><option>Multiple</option></select></div>
    <div class="form-group"><label>Cause of Disability</label><select name="cause_of_disability" class="form-control"><option value="">--</option><option>Congenital</option><option>Illness</option><option>Accident</option><option>Others</option></select></div>
    <div class="form-group"><label>Application Type</label><select name="application_type" class="form-control"><option>New</option><option>Renewal</option></select></div>
    <div class="form-group"><label>Status</label><select name="status" class="form-control"><option>Active</option><option>Inactive</option></select></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-danger"><i class="fas fa-save"></i> Save</button><a href="{{ route('pwd.index') }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
