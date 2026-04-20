@extends('layouts.app')
@section('title', 'Solo Parent Details')
@section('content')
<div class="card mb-4"><div class="card-header"><span class="card-title">{{ $record->full_name }}</span><a href="{{ route('solo-parent.edit', $record->solo_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></div>
<div class="card-body"><div class="form-grid">
    <div><label>Name</label><div><strong>{{ $record->full_name }}</strong></div></div>
    <div><label>Age</label><div>{{ $record->age ?? '—' }}</div></div>
    <div><label>Barangay</label><div>{{ $record->barangay ?? '—' }}</div></div>
    <div><label>Children</label><div>{{ $record->number_of_children ?? '—' }}</div></div>
    <div><label>Category</label><div>{{ $record->category ?? '—' }}</div></div>
    <div><label>Income</label><div>₱{{ number_format($record->monthly_income ?? 0, 2) }}</div></div>
</div></div></div>
<a href="{{ route('solo-parent.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
