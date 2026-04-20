@extends('layouts.app')
@section('title', 'Senior Details')
@section('content')
<div class="page-header"><div class="page-header-icon senior"><i class="fas fa-id-badge"></i></div><div><h2>{{ $record->full_name }}</h2><p>Senior #{{ $record->senior_id }} &bull; {{ $record->osca_id ?? 'No OSCA ID' }}</p></div>
<div class="page-header-actions"><a href="{{ route('senior.edit', $record->senior_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a></div></div>
<div class="card mb-4"><div class="card-body"><div class="form-grid">
    <div><label>Name</label><div><strong>{{ $record->full_name }}</strong></div></div>
    <div><label>Age</label><div>{{ $record->age ?? '—' }}</div></div>
    <div><label>Barangay</label><div>{{ $record->barangay ?? '—' }}</div></div>
    <div><label>Status</label><div><span class="badge badge-{{ strtolower($record->status) }}">{{ $record->status }}</span></div></div>
    <div><label>Pension</label><div>{{ $record->pension_type ?? '—' }} — ₱{{ number_format($record->pension_amount ?? 0, 2) }}</div></div>
    <div><label>Contact</label><div>{{ $record->contact ?? '—' }}</div></div>
</div></div></div>
<a href="{{ route('senior.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
