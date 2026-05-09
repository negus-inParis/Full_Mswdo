@extends('layouts.app')
@section('title', $record->full_name . ' — Senior Details')

@push('styles')
@include('senior._form_styles')
<style>
.form-group .form-control[readonly] { background: #f8fafc; cursor: default; color: #334155; font-weight: 600; }
</style>
@endpush

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route('senior.index') }}" class="btn btn-outline" style="border-radius:50%;width:50px;height:50px;display:flex;align-items:center;justify-content:center;font-size:20px;background:#fff;box-shadow:0 2px 4px rgba(0,0,0,.05);padding:0;" title="Back"><i class="fas fa-arrow-left"></i></a>
    <div style="width:64px;height:64px;display:flex;align-items:center;justify-content:center;border-radius:16px;background:linear-gradient(135deg,var(--sc-primary),#5b21b6);color:#fff;box-shadow:0 4px 15px var(--sc-shadow);">
        <i class="fas fa-id-badge" style="font-size:28px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:28px;font-weight:800;color:var(--text-primary);letter-spacing:-.5px;">{{ $record->full_name }}</h2>
        <p style="margin:0;font-size:16px;font-weight:600;color:var(--text-secondary);opacity:.8;">{{ $record->osca_id ?? 'No OSCA ID' }} · Senior #{{ $record->senior_id }}</p>
    </div>
    <a href="{{ route('senior.edit', $record->senior_id) }}" class="btn btn-primary" style="padding:12px 28px;font-weight:800;border-radius:12px;font-size:15px;background:var(--sc-primary);border-color:var(--sc-dark);box-shadow:0 4px 15px var(--sc-shadow);">
        <i class="fas fa-edit" style="margin-right:6px;"></i> Edit Record
    </a>
</div>
@endsection

@section('content')
@php
    $statusColor = match($record->status) { 'ALIVE'=>'#10b981','DECEASED'=>'#6b7280','MISSING'=>'#f59e0b',default=>'#94a3b8' };
    $statusBg = match($record->status) { 'ALIVE'=>'#ecfdf5','DECEASED'=>'#f3f4f6','MISSING'=>'#fffbeb',default=>'#f8fafc' };
@endphp
<div style="display:flex;align-items:center;gap:16px;padding:16px 24px;border-radius:14px;background:{{ $statusBg }};border:2px solid {{ $statusColor }}33;margin-bottom:24px;">
    <div style="width:48px;height:48px;border-radius:12px;background:{{ $statusColor }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;">
        @if($record->status==='ALIVE')<i class="fas fa-heartbeat"></i>@elseif($record->status==='DECEASED')<i class="fas fa-cross"></i>@else<i class="fas fa-question-circle"></i>@endif
    </div>
    <div><div style="font-weight:800;font-size:18px;color:{{ $statusColor }};">{{ $record->status }}</div><div style="font-size:13px;color:#64748b;">Registered: {{ $record->date_of_registration?->format('F d, Y') ?? '—' }}</div></div>
</div>

<!-- Section: Application Details -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-clipboard-list"></i> Application Details</div>
    <div class="section-body">
        <div class="form-grid-3">
            <div class="form-group"><label>OSCA ID</label><input type="text" class="form-control" readonly value="{{ $record->osca_id ?? '—' }}"></div>
            <div class="form-group"><label>Date of Registration</label><input type="text" class="form-control" readonly value="{{ $record->date_of_registration?->format('m/d/Y') ?? '—' }}"></div>
            <div class="form-group"><label>Contact No.</label><input type="text" class="form-control" readonly value="{{ $record->contact ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Section: Personal Information -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-user"></i> Personal Information</div>
    <div class="section-body">
        <div class="form-grid-4">
            <div class="form-group"><label>Last Name</label><input type="text" class="form-control" readonly value="{{ $record->last_name }}"></div>
            <div class="form-group"><label>First Name</label><input type="text" class="form-control" readonly value="{{ $record->first_name }}"></div>
            <div class="form-group"><label>Middle Name</label><input type="text" class="form-control" readonly value="{{ $record->middle_name ?? '—' }}"></div>
            <div class="form-group"><label>Suffix</label><input type="text" class="form-control" readonly value="{{ $record->suffix ?? '—' }}"></div>
        </div>
        <div class="form-grid-4">
            <div class="form-group"><label>Date of Birth</label><input type="text" class="form-control" readonly value="{{ $record->birthdate?->format('m/d/Y') ?? '—' }}"></div>
            <div class="form-group"><label>Age</label><input type="text" class="form-control" readonly value="{{ $record->age ?? '—' }}"></div>
            <div class="form-group"><label>Sex</label><input type="text" class="form-control" readonly value="{{ $record->sex ?? '—' }}"></div>
            <div class="form-group"><label>Civil Status</label><input type="text" class="form-control" readonly value="{{ $record->civil_status ?? '—' }}"></div>
        </div>
        <div class="form-grid-4">
            <div class="form-group"><label>Height</label><input type="text" class="form-control" readonly value="{{ $record->height ?? '—' }}"></div>
            <div class="form-group"><label>Weight</label><input type="text" class="form-control" readonly value="{{ $record->weight ?? '—' }}"></div>
            <div class="form-group"><label>Citizenship</label><input type="text" class="form-control" readonly value="{{ $record->citizenship ?? '—' }}"></div>
            <div class="form-group"><label>Place of Birth</label><input type="text" class="form-control" readonly value="{{ $record->place_of_birth ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Section: Address -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-map-marker-alt"></i> Present Address</div>
    <div class="section-body">
        <div class="form-grid">
            <div class="form-group"><label>Full Address</label><input type="text" class="form-control" readonly value="{{ $record->address ?? '—' }}"></div>
            <div class="form-group"><label>Barangay</label><input type="text" class="form-control" readonly value="{{ $record->barangay ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Section: Education & Employment -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-graduation-cap"></i> Education & Employment</div>
    <div class="section-body">
        <div class="form-grid-4">
            <div class="form-group"><label>Educational Attainment</label><input type="text" class="form-control" readonly value="{{ $record->educational_attainment ?? '—' }}"></div>
            <div class="form-group"><label>Skills</label><input type="text" class="form-control" readonly value="{{ $record->skills ?? '—' }}"></div>
            <div class="form-group"><label>Occupation</label><input type="text" class="form-control" readonly value="{{ $record->occupation ?? '—' }}"></div>
            <div class="form-group"><label>Annual Income</label><input type="text" class="form-control" readonly value="{{ $record->annual_income ?? '—' }}"></div>
        </div>
        <div class="form-grid">
            <div class="form-group"><label>TIN</label><input type="text" class="form-control" readonly value="{{ $record->tin ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Section: Spouse -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-heart"></i> Spouse Information</div>
    <div class="section-body">
        <div class="form-grid-3">
            <div class="form-group"><label>Name of Spouse</label><input type="text" class="form-control" readonly value="{{ $record->spouse_name ?? '—' }}"></div>
            <div class="form-group"><label>Spouse Occupation</label><input type="text" class="form-control" readonly value="{{ $record->spouse_occupation ?? '—' }}"></div>
            <div class="form-group"><label>Spouse Address</label><input type="text" class="form-control" readonly value="{{ $record->spouse_address ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Family Composition -->
@if($record->familyCompositions->count())
<div class="section-card">
    <div class="section-header"><i class="fas fa-users"></i> Family Composition</div>
    <div class="section-body" style="padding:0;">
        <table class="dynamic-table">
            <thead><tr><th>Name</th><th style="width:60px">Age</th><th style="width:70px">Sex</th><th>Status</th><th>Relationship</th><th>Education</th></tr></thead>
            <tbody>
            @foreach($record->familyCompositions as $f)
                <tr><td style="padding:10px 12px;">{{ $f->name }}</td><td style="padding:10px 12px;">{{ $f->age ?? '—' }}</td><td style="padding:10px 12px;">{{ $f->sex ?? '—' }}</td><td style="padding:10px 12px;">{{ $f->status ?? '—' }}</td><td style="padding:10px 12px;">{{ $f->relationship ?? '—' }}</td><td style="padding:10px 12px;">{{ $f->education ?? '—' }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Organizations -->
@if($record->organizations->count())
<div class="section-card">
    <div class="section-header"><i class="fas fa-building"></i> Membership in Organization / Club / Association</div>
    <div class="section-body" style="padding:0;">
        <table class="dynamic-table">
            <thead><tr><th>Organization</th><th>Position</th><th>Period</th></tr></thead>
            <tbody>
            @foreach($record->organizations as $o)
                <tr><td style="padding:10px 12px;">{{ $o->name }}</td><td style="padding:10px 12px;">{{ $o->position ?? '—' }}</td><td style="padding:10px 12px;">{{ $o->period ?? '—' }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
