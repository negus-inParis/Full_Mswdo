@extends('layouts.app')
@section('title', 'Solo Parent Record')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <a href="{{ route('solo-parent.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="page-header-icon" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px;">
            <i class="fas fa-user-friends" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">Solo Parent Record</h2>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('solo-parent.edit', $record->solo_id) }}" class="btn btn-theme" style="font-weight: bold; padding: 10px 24px; font-size: 14px;">
            <i class="fas fa-edit" style="margin-right: 6px;"></i> Edit Record
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
@php
    $themeLight = '#ec4899'; $themeDark = '#be185d'; $themeBg = '#fdf2f8'; $themeBorder = '#fbcfe8'; $themeShadow = 'rgba(190, 24, 93, 0.3)';
    if (strtolower($record->sex) == 'male') {
        $themeLight = '#3b82f6'; $themeDark = '#1d4ed8'; $themeBg = '#eff6ff'; $themeBorder = '#bfdbfe'; $themeShadow = 'rgba(29, 78, 216, 0.3)';
    } elseif (strtolower($record->sex) == 'others') {
        $themeLight = '#475569'; $themeDark = '#0f172a'; $themeBg = '#f8fafc'; $themeBorder = '#e2e8f0'; $themeShadow = 'rgba(15, 23, 42, 0.3)';
    }
@endphp
:root {
    --theme-light: {{ $themeLight }};
    --theme-dark: {{ $themeDark }};
    --theme-bg: {{ $themeBg }};
    --theme-border: {{ $themeBorder }};
    --theme-shadow: {{ $themeShadow }};
}

.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
.section-card { border: 2px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
.section-header { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 16px 24px; font-weight: 800; color: #334155; font-size: 15px; letter-spacing: 0.5px; text-transform: uppercase; }
.section-body { padding: 24px; }
.data-label { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px; }
.data-value { font-size: 15px; color: #0f172a; font-weight: 500; }
.grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px 24px; margin-bottom: 24px; }
.grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px 24px; margin-bottom: 24px; }

.theme-icon-text { color: var(--theme-dark); }
.page-header-icon { background: var(--theme-dark) !important; color: #fff; box-shadow: 0 4px 15px var(--theme-shadow); }
.btn-theme { background: var(--theme-dark) !important; border-color: var(--theme-dark) !important; color: #fff; box-shadow: 0 4px 6px var(--theme-shadow); }
.btn-theme:hover { background: var(--theme-light) !important; border-color: var(--theme-light) !important; color: #fff; }
</style>
@endpush

@section('content')

<!-- CASE NUMBER & SPD STATUS BANNER -->
<div style="background: var(--theme-dark); color: #fff; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 15px var(--theme-shadow); position: relative; overflow: hidden;">
    <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1; font-size: 150px;">
        <i class="fas fa-file-signature"></i>
    </div>
    <div style="position: relative; z-index: 10;">
        <div style="font-size: 13px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; margin-bottom: 4px;">Case Number</div>
        <div style="font-size: 32px; font-weight: 900; letter-spacing: 1px; line-height: 1.2; margin-bottom: 20px;">{{ $record->case_number ?? 'NOT ASSIGNED' }}</div>
        
        @if($record->spd_status)
            <div style="display: flex; gap: 40px; background: rgba(255,255,255,0.1); padding: 16px 20px; border-radius: 8px; backdrop-filter: blur(10px);">
                <div>
                    <div style="font-size: 11px; font-weight: bold; text-transform: uppercase; opacity: 0.7; margin-bottom: 4px;">SPD/SPO Status</div>
                    <div style="font-size: 18px; font-weight: bold;">
                        @if($record->spd_status == 'APPROVED') <i class="fas fa-check-circle" style="color: #4ade80;"></i>
                        @elseif($record->spd_status == 'DISAPPROVED') <i class="fas fa-times-circle" style="color: #f87171;"></i>
                        @else <i class="fas fa-star" style="color: #fbbf24;"></i>
                        @endif
                        {{ $record->spd_status }}
                    </div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: bold; text-transform: uppercase; opacity: 0.7; margin-bottom: 4px;">ID Number</div>
                    <div style="font-size: 18px; font-weight: bold;">{{ $record->solo_parent_id_no ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: bold; text-transform: uppercase; opacity: 0.7; margin-bottom: 4px;">Category</div>
                    <div style="font-size: 18px; font-weight: bold;">{{ $record->solo_parent_category ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: bold; text-transform: uppercase; opacity: 0.7; margin-bottom: 4px;">Date Issuance</div>
                    <div style="font-size: 18px; font-weight: bold;">{{ $record->date_issuance ? $record->date_issuance->format('M d, Y') : '—' }}</div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.info-row { display: flex; border-bottom: 1px solid #f1f5f9; padding: 14px 0; }
.info-row:last-child { border-bottom: none; }
.info-label { width: 35%; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px; padding-right: 16px; }
.info-value { width: 65%; font-size: 15px; color: #0f172a; font-weight: 500; }
.info-value.highlight { color: var(--theme-dark); font-weight: 800; font-size: 18px; }
</style>

<div class="section-card">
    <div class="section-header"><i class="fas fa-id-card theme-icon-text"></i> I. Identifying Information</div>
    <div class="section-body" style="background: #fff; padding: 24px 32px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px;">
            <div>
                <div class="info-row"><div class="info-label">Full Name</div><div class="info-value highlight">{{ $record->full_name }}</div></div>
                <div class="info-row"><div class="info-label">Date of Birth</div><div class="info-value">{{ $record->birthdate ? $record->birthdate->format('F d, Y') : '—' }} <span style="color: #64748b; font-size: 13px;">({{ $record->age ?? '—' }} yrs)</span></div></div>
                <div class="info-row"><div class="info-label">Sex</div><div class="info-value">{{ $record->sex ?? '—' }}</div></div>
                <div class="info-row"><div class="info-label">Place of Birth</div><div class="info-value">{{ $record->place_of_birth ?? '—' }}</div></div>
                <div class="info-row"><div class="info-label">Civil Status</div><div class="info-value">{{ $record->civil_status ?? '—' }}</div></div>
                <div class="info-row"><div class="info-label">Religion</div><div class="info-value">{{ $record->religion ?? '—' }}</div></div>
            </div>
            <div>
                <div class="info-row"><div class="info-label">Complete Address</div><div class="info-value" style="line-height: 1.5;">{{ collect([$record->purok, $record->barangay, $record->municipality, $record->province, $record->region])->filter()->implode(', ') ?: '—' }}</div></div>
                <div class="info-row"><div class="info-label">Educ. Attainment</div><div class="info-value">{{ $record->educational_attainment ?? '—' }}</div></div>
                <div class="info-row"><div class="info-label">Occupation</div><div class="info-value">{{ $record->occupation ?? '—' }}</div></div>
                <div class="info-row"><div class="info-label">Monthly Income</div><div class="info-value">₱{{ number_format($record->monthly_income ?? 0, 2) }}</div></div>
                <div class="info-row"><div class="info-label">Contact Numbers</div><div class="info-value">@if($record->contact_numbers && is_array($record->contact_numbers)){{ implode(', ', $record->contact_numbers) }}@else—@endif</div></div>
                <div class="info-row"><div class="info-label">Email Address</div><div class="info-value">{{ $record->email_address ?? '—' }}</div></div>
            </div>
        </div>
    </div>
</div>

<div class="section-card">
    <div class="section-header"><i class="fas fa-users theme-icon-text"></i> II. Family Composition</div>
    <div class="section-body" style="padding: 0; overflow-x: auto;">
        <table style="width: 100%; min-width: 800px; border-collapse: collapse;">
            <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <tr>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Full Name</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Relationship</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Birthday (Age)</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Civil Status</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Educ. Attainment</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Occupation</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b;">Income</th>
                </tr>
            </thead>
            <tbody>
                @forelse($record->familyCompositions as $fc)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 12px 16px; font-weight: 500; font-size: 14px;">{{ $fc->first_name }} {{ $fc->middle_name }} {{ $fc->last_name }}</td>
                    <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->relationship ?? '—' }}</td>
                    <td style="padding: 12px 16px; font-size: 14px;">
                        {{ $fc->birth_date ? \Carbon\Carbon::parse($fc->birth_date)->format('M d, Y') : '—' }} 
                        @if($fc->birth_date) ({{ \Carbon\Carbon::parse($fc->birth_date)->age }} yrs) @endif
                    </td>
                    <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->civil_status ?? '—' }}</td>
                    <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->educational_attainment ?? '—' }}</td>
                    <td style="padding: 12px 16px; font-size: 14px;">{{ $fc->occupation ?? '—' }}</td>
                    <td style="padding: 12px 16px; font-size: 14px;">₱{{ number_format($fc->monthly_income ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="padding: 24px; text-align: center; color: #64748b;">No family members listed.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="grid-3" style="grid-template-columns: 1fr 1fr; margin-bottom: 0;">
    <div class="section-card" style="margin-bottom: 0;">
        <div class="section-header"><i class="fas fa-question-circle theme-icon-text"></i> III. Circumstances</div>
        <div class="section-body">
            <div style="font-size: 14px; color: #334155; line-height: 1.6; white-space: pre-wrap;">{{ $record->circumstances_of_being_solo_parent ?? '—' }}</div>
        </div>
    </div>
    
    <div class="section-card" style="margin-bottom: 0;">
        <div class="section-header"><i class="fas fa-exclamation-circle theme-icon-text"></i> IV. Needs / Problems</div>
        <div class="section-body">
            <div style="font-size: 14px; color: #334155; line-height: 1.6; white-space: pre-wrap;">{{ $record->needs_problems_of_solo_parent ?? '—' }}</div>
        </div>
    </div>
</div>

<div class="section-card" style="margin-top: 24px; border-color: #fca5a5;">
    <div class="section-header" style="background: #fef2f2; color: #b91c1c; border-bottom: 2px solid #fca5a5;"><i class="fas fa-ambulance"></i> V. In Case of Emergency</div>
    <div class="section-body">
        <div class="grid-4" style="margin-bottom: 0;">
            <div><div class="data-label">Name</div><div class="data-value">{{ $record->emergency_name ?? '—' }}</div></div>
            <div><div class="data-label">Relationship</div><div class="data-value">{{ $record->emergency_relationship ?? '—' }}</div></div>
            <div><div class="data-label">Address</div><div class="data-value">{{ $record->emergency_address ?? '—' }}</div></div>
            <div>
                <div class="data-label">Contact Number/s</div>
                <div class="data-value">
                    @if($record->emergency_contact_numbers && is_array($record->emergency_contact_numbers))
                        {{ implode(', ', $record->emergency_contact_numbers) }}
                    @else
                        —
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div style="margin-top: 60px; text-align: center; padding-bottom: 40px; border-top: 1px dashed #cbd5e1; padding-top: 40px;">
    <button onclick="document.getElementById('deleteModal').style.display='flex'" class="btn" style="background-color: #ef4444; color: white; padding: 16px 48px; font-size: 18px; font-weight: 800; border-radius: 8px; border: none; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4); transition: all 0.3s ease; width: 100%; max-width: 400px; cursor: pointer;">
        <i class="fas fa-trash-alt" style="margin-right: 8px;"></i> PERMANENTLY DELETE RECORD
    </button>
</div>

<!-- Custom Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: #fff; padding: 32px; border-radius: 16px; width: 100%; max-width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center;">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 style="margin: 0 0 12px 0; font-size: 20px; font-weight: 800; color: #0f172a;">Delete Record?</h3>
        <p style="margin: 0 0 24px 0; font-size: 15px; color: #475569; line-height: 1.5;">Are you sure you want to permanently delete this Solo Parent Record? This action cannot be undone.</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button onclick="document.getElementById('deleteModal').style.display='none'" class="btn btn-outline" style="padding: 12px 24px; font-weight: bold; flex: 1; border-color: #cbd5e1; color: #475569;">Cancel</button>
            <form method="POST" action="{{ route('solo-parent.destroy', $record->solo_id) }}" style="flex: 1; margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn" style="background: #dc2626; color: white; border: none; padding: 12px 24px; font-weight: bold; width: 100%; border-radius: 8px;">Delete</button>
            </form>
        </div>
    </div>
</div>

@endsection
