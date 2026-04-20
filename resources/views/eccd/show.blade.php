@extends('layouts.app')
@section('title', 'ECCD Details')
@section('content')
<div class="card mb-4"><div class="card-header"><span class="card-title">{{ $record->full_name }}</span><a href="{{ route('eccd.edit', $record->eccd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></div>
<div class="card-body"><div class="form-grid">
    <div><label>Child Name</label><div><strong>{{ $record->full_name }}</strong></div></div>
    <div><label>Age</label><div>{{ $record->child_age ?? '—' }}</div></div>
    <div><label>Sex</label><div>{{ $record->child_sex ?? '—' }}</div></div>
    <div><label>Barangay</label><div>{{ $record->child_barangay ?? '—' }}</div></div>
    <div><label>Mother</label><div>{{ $record->mother_name ?? '—' }}</div></div>
    <div><label>Father</label><div>{{ $record->father_name ?? '—' }}</div></div>
    <div><label>Center</label><div>{{ $record->center_name ?? '—' }}</div></div>
    <div><label>Nutrition</label><div>{{ $record->nutritional_status ?? '—' }}</div></div>
</div></div></div>
<a href="{{ route('eccd.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
