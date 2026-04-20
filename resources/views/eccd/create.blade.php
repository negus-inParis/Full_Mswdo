@extends('layouts.app')
@section('title', 'Add ECCD')
@section('content')
<form method="POST" action="{{ route('eccd.store') }}">@csrf
<div class="form-section"><div class="form-section-header"><span class="form-section-title">New ECCD Record</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Child Last Name*</label><input type="text" name="child_last_name" class="form-control" required></div>
    <div class="form-group"><label>Child First Name*</label><input type="text" name="child_first_name" class="form-control" required></div>
    <div class="form-group"><label>Birthdate</label><input type="date" name="child_birthdate" class="form-control"></div>
    <div class="form-group"><label>Sex</label><select name="child_sex" class="form-control"><option value="">--</option><option>Male</option><option>Female</option></select></div>
    <div class="form-group"><label>Barangay</label><select name="child_barangay" class="form-control">@include('partials.barangay_options')</select></div>
    <div class="form-group"><label>Mother's Name</label><input type="text" name="mother_name" class="form-control"></div>
    <div class="form-group"><label>Father's Name</label><input type="text" name="father_name" class="form-control"></div>
    <div class="form-group"><label>Day Care Center</label><input type="text" name="center_name" class="form-control"></div>
    <div class="form-group"><label>Nutritional Status</label><select name="nutritional_status" class="form-control"><option value="">--</option><option>Normal</option><option>Underweight</option><option>Overweight</option><option>Severely Underweight</option><option>Wasted</option><option>Stunted</option></select></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Save</button><a href="{{ route('eccd.index') }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
