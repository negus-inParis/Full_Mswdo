@extends('layouts.app')
@section('title', 'Edit Solo Parent')
@section('content')
<form method="POST" action="{{ route('solo-parent.update', $record->solo_id) }}">@csrf @method('PUT')
<div class="form-section"><div class="form-section-header"><span class="form-section-title">Edit Solo Parent #{{ $record->solo_id }}</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Last Name</label><input type="text" name="last_name" class="form-control" value="{{ $record->last_name }}" required></div>
    <div class="form-group"><label>First Name</label><input type="text" name="first_name" class="form-control" value="{{ $record->first_name }}" required></div>
    <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options', ['selected' => $record->barangay])</select></div>
    <div class="form-group"><label>No. of Children</label><input type="number" name="number_of_children" class="form-control" value="{{ $record->number_of_children }}"></div>
    <div class="form-group"><label>Category</label><select name="category" class="form-control">@foreach(['Unmarried','Separated','Widowed','Abandoned'] as $c)<option {{ $record->category==$c?'selected':'' }}>{{ $c }}</option>@endforeach</select></div>
    <div class="form-group"><label>Monthly Income</label><input type="number" name="monthly_income" class="form-control" step="0.01" value="{{ $record->monthly_income }}"></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Update</button><a href="{{ route('solo-parent.show', $record->solo_id) }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
