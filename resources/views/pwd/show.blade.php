@extends('layouts.app')
@section('title', 'View PWD Record')

@section('page_title')
<div class="flex items-center gap-4 py-2 w-full">
    <a href="{{ route('pwd.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div id="themeIcon" class="page-header-icon" style="width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background-color: var(--pwd-primary); color: #fff; box-shadow: 0 4px 15px var(--pwd-shadow); transition: all 0.4s ease;">
        <i class="fas fa-eye" style="font-size: 28px;"></i>
    </div>
    <div style="flex: 1;">
        <h2 style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">View PWD Record</h2>
        <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Read-only view of PWD details</p>
    </div>
    <a href="{{ route('pwd.edit', $record->pwd_id) }}" class="btn btn-primary" style="padding: 12px 28px; font-weight: 700; border-radius: 10px; font-size: 15px; background: var(--pwd-primary); border-color: var(--pwd-dark); box-shadow: 0 4px 12px var(--pwd-shadow);">
        <i class="fas fa-edit" style="margin-right: 6px;"></i> Edit Record
    </a>
</div>
@endsection

@push('styles')
<style>
:root { --pwd-primary: #16a34a; --pwd-dark: #15803d; --pwd-light: #f0fdf4; --pwd-shadow: rgba(22,163,74,.25); }
body[data-theme="male"] { --pwd-primary: #3b82f6; --pwd-dark: #1d4ed8; --pwd-light: #eff6ff; --pwd-shadow: rgba(59,130,246,.25); }
body[data-theme="female"] { --pwd-primary: #ec4899; --pwd-dark: #be185d; --pwd-light: #fdf2f8; --pwd-shadow: rgba(236,72,153,.25); }
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

/* Profile Card */
.profile-card { background: #fff; border: 2px solid #e2e8f0; border-radius: 16px; padding: 28px; margin-bottom: 24px; display: flex; gap: 28px; align-items: center; }
.profile-avatar { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--pwd-primary), var(--pwd-dark)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 32px; font-weight: 800; flex-shrink: 0; }
.profile-info { flex: 1; }
.profile-name { font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 4px; }
.profile-sub { font-size: 14px; color: #64748b; margin: 0; }
.profile-badges { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
.p-badge { padding: 5px 14px; border-radius: 20px; font-weight: 700; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; }
.p-badge.type-new { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }
.p-badge.type-renewal { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
.p-badge.sex-male { background: #eff6ff; color: #1d4ed8; border: 1.5px solid #bfdbfe; }
.p-badge.sex-female { background: #fdf2f8; color: #be185d; border: 1.5px solid #fbcfe8; }

/* Data Rows */
.data-section { background: #fff; border: 2px solid #e2e8f0; border-radius: 14px; margin-bottom: 20px; overflow: hidden; }
.data-section-header { padding: 12px 20px; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: .6px; color: #475569; background: #f8fafc; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 8px; }
.data-section-header i { color: var(--pwd-primary); font-size: 14px; }
.data-row { display: flex; border-bottom: 1px solid #f1f5f9; }
.data-row:last-child { border-bottom: none; }
.data-cell { padding: 12px 20px; flex: 1; min-width: 0; }
.data-cell .lbl { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 2px; }
.data-cell .val { font-size: 14px; font-weight: 600; color: #1e293b; word-break: break-word; }
.data-cell .val.empty { color: #cbd5e1; font-style: italic; font-weight: 500; }
.tag { display: inline-block; padding: 3px 10px; border-radius: 6px; font-weight: 600; font-size: 12px; background: var(--pwd-light); color: var(--pwd-dark); border: 1px solid var(--pwd-primary); margin: 2px 3px 2px 0; }
</style>
@endpush

@section('content')
@php
    $v = fn($f) => $record->$f ?? null;
    $d = fn($f) => $record->$f ? \Carbon\Carbon::parse($record->$f)->format('m/d/Y') : null;
    $initials = strtoupper(substr($record->first_name ?? '', 0, 1) . substr($record->last_name ?? '', 0, 1));
    $isRenewal = strtolower($record->application_type ?? '') === 'renewal';
    $isMale = strtolower($record->sex ?? '') === 'male';
@endphp

@if($isMale)
    <script>document.body.setAttribute('data-theme','male');</script>
@elseif(strtolower($record->sex ?? '') === 'female')
    <script>document.body.setAttribute('data-theme','female');</script>
@endif

<!-- Profile Summary Card -->
<div class="profile-card">
    <div class="profile-avatar">{{ $initials }}</div>
    <div class="profile-info">
        <h3 class="profile-name">{{ $record->full_name }}</h3>
        <p class="profile-sub">PWD No: <strong>{{ $v('pwd_id_no') ?? '—' }}</strong> &nbsp;·&nbsp; Age: <strong>{{ $record->age ?? '—' }}</strong> &nbsp;·&nbsp; Applied: <strong>{{ $d('date_applied') ?? '—' }}</strong></p>
        <div class="profile-badges">
            <span class="p-badge {{ $isRenewal ? 'type-renewal' : 'type-new' }}"><i class="fas {{ $isRenewal ? 'fa-sync-alt' : 'fa-user-plus' }}"></i> {{ $v('application_type') ?? 'New' }}</span>
            <span class="p-badge {{ $isMale ? 'sex-male' : 'sex-female' }}"><i class="fas {{ $isMale ? 'fa-mars' : 'fa-venus' }}"></i> {{ $v('sex') ?? '—' }}</span>
            @if($v('civil_status'))
                <span class="p-badge" style="background:#f0fdf4;color:#166534;border:1.5px solid #bbf7d0;"><i class="fas fa-ring"></i> {{ $v('civil_status') }}</span>
            @endif
        </div>
    </div>
</div>

<!-- Personal Information -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-user"></i> Personal Information</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Last Name</div><div class="val">{{ $v('last_name') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">First Name</div><div class="val">{{ $v('first_name') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Middle Name</div><div class="val {{ !$v('middle_name') ? 'empty' : '' }}">{{ $v('middle_name') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Suffix</div><div class="val {{ !$v('suffix') ? 'empty' : '' }}">{{ $v('suffix') ?? '—' }}</div></div>
    </div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Date of Birth</div><div class="val">{{ $d('birthdate') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Age</div><div class="val">{{ $record->age ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Sex</div><div class="val">{{ $v('sex') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Civil Status</div><div class="val">{{ $v('civil_status') ?? '—' }}</div></div>
    </div>
</div>

<!-- Disability Information -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-heartbeat"></i> Disability Information</div>
    <div class="data-row">
        <div class="data-cell" style="flex:2;">
            <div class="lbl">Type of Disability</div>
            <div class="val">
                @if($v('disability_type'))
                    @foreach(explode(', ', $record->disability_type) as $dt) <span class="tag">{{ $dt }}</span> @endforeach
                @else <span class="empty">—</span> @endif
            </div>
        </div>
    </div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Cause Category</div><div class="val {{ !$v('cause_disability_category') ? 'empty' : '' }}">{{ $v('cause_disability_category') ?? '—' }}</div></div>
        <div class="data-cell">
            <div class="lbl">Cause Details</div>
            <div class="val">
                @if($v('cause_disability_details'))
                    @foreach(explode(', ', $record->cause_disability_details) as $cd) <span class="tag">{{ $cd }}</span> @endforeach
                @else <span class="empty">—</span> @endif
            </div>
        </div>
        <div class="data-cell"><div class="lbl">Specify</div><div class="val {{ !$v('cause_disability_specify') ? 'empty' : '' }}">{{ $v('cause_disability_specify') ?? '—' }}</div></div>
    </div>
</div>

<!-- Address -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-map-marker-alt"></i> Residence Address</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Region</div><div class="val {{ !$v('region') ? 'empty' : '' }}">{{ $v('region') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Province</div><div class="val {{ !$v('province') ? 'empty' : '' }}">{{ $v('province') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Municipality</div><div class="val {{ !$v('municipality') ? 'empty' : '' }}">{{ $v('municipality') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Barangay</div><div class="val">{{ $v('barangay') ?? '—' }}</div></div>
    </div>
    <div class="data-row">
        <div class="data-cell" style="flex:2;"><div class="lbl">House No. & Street</div><div class="val {{ !$v('house_street') ? 'empty' : '' }}">{{ $v('house_street') ?? '—' }}</div></div>
    </div>
</div>

<!-- Contact -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-phone-alt"></i> Contact Details</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Landline</div><div class="val {{ !$v('landline_no') ? 'empty' : '' }}">{{ $v('landline_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Mobile</div><div class="val {{ !$v('mobile_no') ? 'empty' : '' }}">{{ $v('mobile_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">E-mail</div><div class="val {{ !$v('email') ? 'empty' : '' }}">{{ $v('email') ?? '—' }}</div></div>
    </div>
</div>

<!-- Education & Employment -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-graduation-cap"></i> Education & Employment</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Education</div><div class="val">{{ $v('education') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Employment Status</div><div class="val">{{ $v('employment_status') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Category</div><div class="val {{ !$v('employment_category') ? 'empty' : '' }}">{{ $v('employment_category') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Type</div><div class="val {{ !$v('employment_type') ? 'empty' : '' }}">{{ $v('employment_type') ?? '—' }}</div></div>
    </div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Occupation</div><div class="val">{{ $v('occupation') ?? '—' }}</div></div>
    </div>
</div>

<!-- Organization -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-building"></i> Organization</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Organization Affiliated</div><div class="val {{ !$v('organization_affiliated') ? 'empty' : '' }}">{{ $v('organization_affiliated') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Contact Person</div><div class="val {{ !$v('org_contact_person') ? 'empty' : '' }}">{{ $v('org_contact_person') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Office Address</div><div class="val {{ !$v('org_office_address') ? 'empty' : '' }}">{{ $v('org_office_address') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Tel. No.</div><div class="val {{ !$v('org_tel_no') ? 'empty' : '' }}">{{ $v('org_tel_no') ?? '—' }}</div></div>
    </div>
</div>

<!-- ID References -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-id-badge"></i> ID Reference Numbers</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">SSS</div><div class="val {{ !$v('sss_no') ? 'empty' : '' }}">{{ $v('sss_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">GSIS</div><div class="val {{ !$v('gsis_no') ? 'empty' : '' }}">{{ $v('gsis_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">PAG-IBIG</div><div class="val {{ !$v('pagibig_no') ? 'empty' : '' }}">{{ $v('pagibig_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">PSN</div><div class="val {{ !$v('psn_no') ? 'empty' : '' }}">{{ $v('psn_no') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">PhilHealth</div><div class="val {{ !$v('philhealth_no') ? 'empty' : '' }}">{{ $v('philhealth_no') ?? '—' }}</div></div>
    </div>
</div>

<!-- Family Background -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-users"></i> Family Background</div>
    <div class="data-row">
        <div class="data-cell">
            <div class="lbl">Father</div>
            <div class="val {{ !$v('father_last_name') ? 'empty' : '' }}">
                {{ $v('father_last_name') ? $record->father_last_name . ', ' . $record->father_first_name . ' ' . $record->father_middle_name : '—' }}
                @if($v('father_contact')) <span style="font-size:12px;color:#64748b;display:block;margin-top:2px;"><i class="fas fa-phone-alt" style="font-size:10px;margin-right:2px;"></i> {{ $v('father_contact') }}</span> @endif
            </div>
        </div>
        <div class="data-cell">
            <div class="lbl">Mother</div>
            <div class="val {{ !$v('mother_last_name') ? 'empty' : '' }}">
                {{ $v('mother_last_name') ? $record->mother_last_name . ', ' . $record->mother_first_name . ' ' . $record->mother_middle_name : '—' }}
                @if($v('mother_contact')) <span style="font-size:12px;color:#64748b;display:block;margin-top:2px;"><i class="fas fa-phone-alt" style="font-size:10px;margin-right:2px;"></i> {{ $v('mother_contact') }}</span> @endif
            </div>
        </div>
        <div class="data-cell">
            <div class="lbl">Guardian</div>
            <div class="val {{ !$v('guardian_last_name') ? 'empty' : '' }}">
                {{ $v('guardian_last_name') ? $record->guardian_last_name . ', ' . $record->guardian_first_name . ' ' . $record->guardian_middle_name : '—' }}
                @if($v('guardian_contact')) <span style="font-size:12px;color:#64748b;display:block;margin-top:2px;"><i class="fas fa-phone-alt" style="font-size:10px;margin-right:2px;"></i> {{ $v('guardian_contact') }}</span> @endif
            </div>
        </div>
    </div>
</div>

<!-- Accomplished By -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-pen-fancy"></i> Accomplished By</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Type</div><div class="val">{{ $v('accomplished_by_type') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Name</div><div class="val">{{ $v('accomplished_by_last_name') ? $record->accomplished_by_last_name . ', ' . $record->accomplished_by_first_name . ' ' . $record->accomplished_by_middle_name : '—' }}</div></div>
    </div>
</div>

<!-- Certification & Processing -->
<div class="data-section">
    <div class="data-section-header"><i class="fas fa-user-md"></i> Certification & Processing</div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Certifying Physician</div><div class="val {{ !$v('physician_name') ? 'empty' : '' }}">{{ $v('physician_name') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">License No.</div><div class="val {{ !$v('physician_license_no') ? 'empty' : '' }}">{{ $v('physician_license_no') ?? '—' }}</div></div>
        <div class="data-cell"></div>
    </div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Processing Officer</div><div class="val">{{ $v('processing_officer') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Approving Officer</div><div class="val">{{ $v('approving_officer') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Encoder</div><div class="val">{{ $v('encoder') ?? '—' }}</div></div>
    </div>
    <div class="data-row">
        <div class="data-cell"><div class="lbl">Reporting Unit</div><div class="val">{{ $v('reporting_unit') ?? '—' }}</div></div>
        <div class="data-cell"><div class="lbl">Control No.</div><div class="val">{{ $v('control_no') ?? '—' }}</div></div>
        <div class="data-cell"></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sex = @json($record->sex ?? '');
    if (sex === 'Male') document.body.setAttribute('data-theme', 'male');
    else if (sex === 'Female') document.body.setAttribute('data-theme', 'female');
});
</script>
@endpush
