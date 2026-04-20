@extends('layouts.app')
@section('title', 'Edit ECCD')
@section('content')
<form method="POST" action="{{ route('eccd.update', $record->eccd_id) }}">@csrf @method('PUT')
<div class="form-section"><div class="form-section-header"><span class="form-section-title">Edit ECCD #{{ $record->eccd_id }}</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Last Name</label><input type="text" name="child_last_name" class="form-control" value="{{ $record->child_last_name }}" required></div>
    <div class="form-group"><label>First Name</label><input type="text" name="child_first_name" class="form-control" value="{{ $record->child_first_name }}" required></div>
    <div class="form-group"><label>Birthdate</label><input type="date" name="child_birthdate" class="form-control" value="{{ $record->child_birthdate?->format('Y-m-d') }}"></div>
    <div class="form-group"><label>Barangay</label><select name="child_barangay" class="form-control">@include('partials.barangay_options', ['selected' => $record->child_barangay])</select></div>
    <div class="form-group"><label>Center</label><input type="text" name="center_name" class="form-control" value="{{ $record->center_name }}"></div>
    <div class="form-group"><label>Nutrition</label><select name="nutritional_status" class="form-control">@foreach(['Normal','Underweight','Overweight','Severely Underweight','Wasted','Stunted'] as $n)<option {{ $record->nutritional_status==$n?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Update</button><a href="{{ route('eccd.show', $record->eccd_id) }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
