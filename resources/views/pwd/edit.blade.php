@extends('layouts.app')
@section('title', 'Edit PWD')
@section('content')
<form method="POST" action="{{ route('pwd.update', $record->pwd_id) }}">@csrf @method('PUT')
<div class="form-section"><div class="form-section-header"><span class="form-section-title">Edit PWD #{{ $record->pwd_id }}</span></div><div class="form-section-body"><div class="form-grid">
    <div class="form-group"><label>Last Name</label><input type="text" name="last_name" class="form-control" value="{{ $record->last_name }}" required></div>
    <div class="form-group"><label>First Name</label><input type="text" name="first_name" class="form-control" value="{{ $record->first_name }}" required></div>
    <div class="form-group"><label>PWD ID No.</label><input type="text" name="pwd_id_no" class="form-control" value="{{ $record->pwd_id_no }}"></div>
    <div class="form-group"><label>Barangay</label><select name="barangay" class="form-control">@include('partials.barangay_options', ['selected' => $record->barangay])</select></div>
    <div class="form-group"><label>Disability</label><select name="disability_type" class="form-control">@foreach(['Physical','Visual','Hearing','Speech','Intellectual','Psychosocial','Learning','Multiple'] as $d)<option {{ $record->disability_type==$d?'selected':'' }}>{{ $d }}</option>@endforeach</select></div>
    <div class="form-group"><label>Status</label><select name="status" class="form-control"><option {{ $record->status=='Active'?'selected':'' }}>Active</option><option {{ $record->status=='Inactive'?'selected':'' }}>Inactive</option></select></div>
</div></div></div>
<div class="flex gap-2"><button type="submit" class="btn btn-danger"><i class="fas fa-save"></i> Update</button><a href="{{ route('pwd.show', $record->pwd_id) }}" class="btn btn-outline">Cancel</a></div>
</form>
@endsection
