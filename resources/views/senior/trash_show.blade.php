@extends('layouts.app')
@section('title', $record->full_name . ' — Trashed Record')

@push('styles')
@include('senior._form_styles')
<style>
:root { --sc-primary: #dc2626; --sc-dark: #991b1b; --sc-light: #fef2f2; --sc-shadow: rgba(220,38,38,.25); }
.form-group .form-control[readonly] { background: #f8fafc; cursor: default; color: #334155; font-weight: 600; opacity: .6; }
.section-card { opacity: .7; pointer-events: none; }
.restore-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.restore-overlay.show { opacity: 1; pointer-events: auto; }
.restore-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.2); }
</style>
@endpush

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route('senior.trash') }}" class="btn btn-outline" style="border-radius:50%;width:50px;height:50px;display:flex;align-items:center;justify-content:center;font-size:20px;background:#fff;box-shadow:0 2px 4px rgba(0,0,0,.05);padding:0;" title="Back to Trash"><i class="fas fa-arrow-left"></i></a>
    <div style="width:64px;height:64px;display:flex;align-items:center;justify-content:center;border-radius:16px;background:linear-gradient(135deg,#dc2626,#991b1b);color:#fff;box-shadow:0 4px 15px rgba(220,38,38,.25);">
        <i class="fas fa-user-slash" style="font-size:28px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:28px;font-weight:800;color:var(--text-primary);letter-spacing:-.5px;">{{ $record->full_name }}</h2>
        <p style="margin:0;font-size:16px;font-weight:600;color:#dc2626;">⚫ DECEASED · {{ $record->days_until_purge }} days until permanent deletion</p>
    </div>
</div>
@endsection

@section('content')
<!-- Restore Confirmation Modal -->
<div class="restore-overlay" id="restoreModal">
    <div class="restore-box">
        <div style="font-size:56px;margin-bottom:16px;">🔄</div>
        <h3 style="font-size:20px;font-weight:800;color:#059669;margin:0 0 12px;">Restore this Record?</h3>
        <p style="font-size:14px;color:#64748b;margin:0 0 24px;line-height:1.5;">This will set <strong>{{ $record->full_name }}</strong>'s status back to <strong>ALIVE</strong> and remove them from the trash.</p>
        <div style="display:flex;gap:12px;justify-content:center;">
            <button onclick="document.getElementById('restoreModal').classList.remove('show')" style="padding:12px 28px;border-radius:10px;border:2px solid #e2e8f0;background:#f8fafc;font-weight:700;cursor:pointer;color:#475569;font-size:14px;">Cancel</button>
            <form method="POST" action="{{ route('senior.restore', $record->senior_id) }}" style="display:inline;">@csrf @method('PUT')
                <button type="submit" style="padding:12px 28px;border-radius:10px;border:none;background:#059669;color:#fff;font-weight:800;cursor:pointer;font-size:14px;box-shadow:0 4px 12px rgba(5,150,105,.3);"><i class="fas fa-undo" style="margin-right:6px;"></i> Yes, Restore</button>
            </form>
        </div>
    </div>
</div>

<!-- Warning Banner + Restore Button -->
<div style="display:flex;align-items:center;gap:16px;padding:20px 24px;border-radius:14px;background:#fef2f2;border:2px solid #fecaca;margin-bottom:24px;">
    <div style="width:48px;height:48px;border-radius:12px;background:#dc2626;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;flex-shrink:0;"><i class="fas fa-skull-crossbones"></i></div>
    <div style="flex:1;">
        <div style="font-weight:800;font-size:16px;color:#dc2626;">This record is in the Trash</div>
        <div style="font-size:13px;color:#991b1b;">Trashed on {{ $record->trashed_at?->format('F d, Y \a\t g:i A') }}. Will be permanently deleted in <strong>{{ $record->days_until_purge }} days</strong>.</div>
    </div>
    <button type="button" onclick="document.getElementById('restoreModal').classList.add('show')" class="btn btn-primary" style="padding:14px 32px;font-weight:800;border-radius:12px;font-size:16px;background:#059669;border-color:#047857;box-shadow:0 4px 15px rgba(5,150,105,.3);white-space:nowrap;">
        <i class="fas fa-undo" style="margin-right:8px;"></i> Restore Record
    </button>
</div>

<!-- Mirrored Form Layout (read-only, dimmed) -->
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

<div class="section-card">
    <div class="section-header"><i class="fas fa-map-marker-alt"></i> Present Address</div>
    <div class="section-body">
        <div class="form-grid">
            <div class="form-group"><label>Full Address</label><input type="text" class="form-control" readonly value="{{ $record->address ?? '—' }}"></div>
            <div class="form-group"><label>Barangay</label><input type="text" class="form-control" readonly value="{{ $record->barangay ?? '—' }}"></div>
        </div>
    </div>
</div>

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
