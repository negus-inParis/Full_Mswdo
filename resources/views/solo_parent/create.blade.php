@extends('layouts.app')
@section('title', 'Add Solo Parent')
@section('content')
<form method="POST" action="{{ route('solo-parent.store') }}">@csrf
<div class="form-section"><div class="form-section-header"><span class="form-section-title">New Solo Parent</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Last Name*</label><input type="text" name="last_name" class="form-control" required></div>
    <div class="form-group"><label>First Name*</label><input type="text" name="first_name" class="form-control" required></div>
    <div class="form-group"><label>Birthdate</label><input type="date" name="birthdate" class="form-control"></div>
    <div class="form-group"><label>Sex</label><select name="sex" class="form-control"><option value="">--</option><option>Male</option><option>Female</option></select></div>
    <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options')</select></div>
    <div class="form-group"><label>No. of Children</label><input type="number" name="number_of_children" class="form-control"></div>
    <div class="form-group"><label>Category</label><select name="category" class="form-control"><option value="">--</option><option>Unmarried</option><option>Separated</option><option>Widowed</option><option>Abandoned</option></select></div>
    <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control"></div>
    <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01"></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Save</button><a href="{{ route('solo-parent.index') }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
