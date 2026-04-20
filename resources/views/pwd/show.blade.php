@extends('layouts.app')
@section('title', 'PWD Details')
@section('content')
<div class="card mb-4"><div class="card-header"><span class="card-title">{{ $record->full_name }}</span><a href="{{ route('pwd.edit', $record->pwd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></div>
<div class="card-body"><div class="form-grid">
    <div><label>Name</label><div><strong>{{ $record->full_name }}</strong></div></div>
    <div><label>PWD ID</label><div>{{ $record->pwd_id_no ?? '—' }}</div></div>
    <div><label>Age</label><div>{{ $record->age ?? '—' }}</div></div>
    <div><label>Barangay</label><div>{{ $record->barangay ?? '—' }}</div></div>
    <div><label>Disability</label><div>{{ $record->disability_type ?? '—' }}</div></div>
    <div><label>Cause</label><div>{{ $record->cause_of_disability ?? '—' }}</div></div>
    <div><label>Status</label><div><span class="badge badge-{{ strtolower($record->status ?? 'active') }}">{{ $record->status }}</span></div></div>
    <div><label>Application</label><div>{{ $record->application_type ?? '—' }}</div></div>
</div></div></div>
<a href="{{ route('pwd.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
