@extends('layouts.app')
@section('title', 'View AICS Form — ' . ($record->intake_reference_no ?? 'AICS-'.$record->aics_id))

@push('styles')
@include('aics._form_styles')
<style>
.form-control[readonly] { background: #f8fafc !important; cursor: default; }
</style>
@endpush

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-file-alt" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">View AICS Form</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">{{ $record->intake_reference_no ?? 'AICS-'.$record->aics_id }} · Historical snapshot of this application</p>
        </div>
    </div>
    <div class="flex gap-2">
        @php $statusColor = match($record->status) { 'Approved'=>'#10b981','Released'=>'#3b82f6','Pending'=>'#f59e0b','Rejected'=>'#ef4444','Cancelled'=>'#6b7280',default=>'#94a3b8' }; @endphp
        <span style="display: flex; align-items: center; padding: 6px 16px; border-radius: 20px; font-weight: 700; font-size: 13px; color: {{ $statusColor }}; background: {{ $statusColor }}15; border: 1.5px solid {{ $statusColor }}40;">
            {{ $record->status }}
        </span>
    </div>
</div>
@endsection

@section('content')

<!-- Date of Application -->
<div class="section-card" style="border-color:#10b981;">
    <div class="section-header" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);"><i class="fas fa-calendar-alt" style="color:#047857;"></i> <span style="color:#047857;">Application Date</span></div>
    <div class="section-body">
        <div style="max-width:280px;"><label>Date of Application</label><input type="text" class="form-control" value="{{ $record->date?->format('M d, Y') ?? '—' }}" readonly></div>
    </div>
</div>

<!-- I. Client Info -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-user"></i> I. CLIENT'S IDENTIFYING INFORMATION</div>
    <div class="section-body">
        <div class="form-grid mb-4" style="grid-template-columns: 2fr 2fr 1.5fr 1fr 1fr 1.5fr;">
            <div class="form-group"><label>Family Name</label><input type="text" class="form-control" value="{{ $record->client_last_name }}" readonly></div>
            <div class="form-group"><label>First Name</label><input type="text" class="form-control" value="{{ $record->client_first_name }}" readonly></div>
            <div class="form-group"><label>Middle Name</label><input type="text" class="form-control" value="{{ $record->client_middle_name ?? '' }}" readonly></div>
            <div class="form-group"><label>Suffix</label><input type="text" class="form-control" value="{{ $record->client_suffix ?? '' }}" readonly></div>
            <div class="form-group"><label>Sex</label><input type="text" class="form-control" value="{{ $record->sex ?? '' }}" readonly></div>
            <div class="form-group"><label>Date of Birth</label><input type="text" class="form-control" value="{{ $record->birthdate?->format('M d, Y') ?? '' }}" readonly></div>
        </div>
        <fieldset style="border:2px solid #e2e8f0;border-radius:10px;padding:16px 20px 12px;margin-bottom:16px;background:#f8fafc;">
            <legend style="font-size:13px;font-weight:800;color:#0f172a;padding:0 8px;text-transform:uppercase;">📍 Present Address</legend>
            <div class="form-grid" style="grid-template-columns: 1.5fr 1.5fr 1.5fr 1.5fr 2fr; gap:12px;">
                <div class="form-group mb-0"><label>Region</label><input type="text" class="form-control" value="{{ $record->region ?? '' }}" readonly></div>
                <div class="form-group mb-0"><label>Province</label><input type="text" class="form-control" value="{{ $record->province ?? '' }}" readonly></div>
                <div class="form-group mb-0"><label>City/Municipality</label><input type="text" class="form-control" value="{{ $record->municipality ?? '' }}" readonly></div>
                <div class="form-group mb-0"><label>Barangay</label><input type="text" class="form-control" value="{{ $record->barangay ?? '' }}" readonly></div>
                <div class="form-group mb-0"><label>No./Street/Purok</label><input type="text" class="form-control" value="{{ $record->address ?? '' }}" readonly></div>
            </div>
        </fieldset>
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group"><label>Relationship to Beneficiary</label><input type="text" class="form-control" value="{{ $record->relationship_to_beneficiary ?? '' }}" readonly></div>
            <div class="form-group"><label>Civil Status</label><input type="text" class="form-control" value="{{ $record->civil_status ?? '' }}" readonly></div>
            <div class="form-group"><label>Religion</label><input type="text" class="form-control" value="{{ $record->religion ?? '' }}" readonly></div>
            <div class="form-group"><label>Nationality</label><input type="text" class="form-control" value="{{ $record->nationality ?? '' }}" readonly></div>
        </div>
        <div class="form-grid mb-4" style="grid-template-columns: 1.5fr 1.5fr 1fr 1fr;">
            <div class="form-group"><label>Education</label><input type="text" class="form-control" value="{{ $record->educational_attainment ?? '' }}" readonly></div>
            <div class="form-group"><label>Occupation</label><input type="text" class="form-control" value="{{ $record->occupation ?? '' }}" readonly></div>
            <div class="form-group"><label>Est. Monthly Income</label><input type="text" class="form-control" value="{{ $record->estimated_monthly_income ? '₱'.number_format($record->estimated_monthly_income,2) : '' }}" readonly></div>
            <div class="form-group"><label>PhilHealth No.</label><input type="text" class="form-control" value="{{ $record->philhealth_no ?? '' }}" readonly></div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1.5fr 1.5fr 1fr;">
            <div class="form-group mb-0"><label>Mode of Admission</label><input type="text" class="form-control" value="{{ $record->mode_of_admission ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Referring Party</label><input type="text" class="form-control" value="{{ $record->referring_party ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Contact #</label><input type="text" class="form-control" value="{{ $record->contact ?? '' }}" readonly></div>
        </div>
    </div>
</div>

<!-- II. Beneficiary -->
<div class="section-card" style="border-color:#38bdf8;">
    <div class="section-header" style="background:linear-gradient(135deg,#f0f9ff,#e0f2fe);"><i class="fas fa-user-tag" style="color:#0369a1;"></i> <span style="color:#0369a1;">II. BENEFICIARY'S IDENTIFYING INFORMATION</span></div>
    <div class="section-body">
        <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 0.5fr 0.5fr 1fr 1fr;">
            <div class="form-group mb-0"><label>Last Name</label><input type="text" class="form-control" value="{{ $record->beneficiary_last_name ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>First Name</label><input type="text" class="form-control" value="{{ $record->beneficiary_first_name ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Middle Name</label><input type="text" class="form-control" value="{{ $record->beneficiary_middle_name ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Suffix</label><input type="text" class="form-control" value="{{ $record->beneficiary_suffix ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Sex</label><input type="text" class="form-control" value="{{ $record->beneficiary_sex ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Date of Birth</label><input type="text" class="form-control" value="{{ $record->beneficiary_dob?->format('M d, Y') ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Place of Birth</label><input type="text" class="form-control" value="{{ $record->beneficiary_place_of_birth ?? '' }}" readonly></div>
        </div>
    </div>
</div>

<!-- III. Family Composition -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-users"></i> III. FAMILY COMPOSITION</div>
    <div class="section-body" style="padding:0;">
        @if($record->familyCompositions->count())
        <table class="dynamic-table">
            <thead><tr><th>Last Name</th><th>First Name</th><th>M.I.</th><th>Sex</th><th>Birthdate</th><th>Age</th><th>Civil Status</th><th>Relation</th><th>Occupation</th></tr></thead>
            <tbody>
            @foreach($record->familyCompositions as $fc)
                <tr>
                    <td style="padding:8px;">{{ $fc->last_name ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->first_name ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->middle_name ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->sex ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->birth_date ? \Carbon\Carbon::parse($fc->birth_date)->format('M d, Y') : '' }}</td>
                    <td style="padding:8px;">{{ $fc->birth_date ? (int)\Carbon\Carbon::parse($fc->birth_date)->age : '' }}</td>
                    <td style="padding:8px;">{{ $fc->civil_status ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->relationship ?? '' }}</td>
                    <td style="padding:8px;">{{ $fc->occupation ?? '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-size:13px;padding:20px;text-align:center;">No family members recorded.</p>
        @endif
    </div>
</div>

<!-- IV. Assessment -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-clipboard-check"></i> IV. ASSESSMENT</div>
    <div class="section-body">
        <div class="form-group" style="margin-bottom:12px;"><label>Problem/s Presented</label><textarea class="form-control" rows="3" readonly>{{ $record->problem_presented ?? '' }}</textarea></div>
        <div class="form-group" style="margin-bottom:12px;">
            <label>Social Worker's Assessment</label>
            @php
                $assessment = $record->social_worker_assessment ?? '';
                $overrideText = null;
                if (str_contains($assessment, '[ADMIN OVERRIDE JUSTIFICATION - 3-Month Rule]:')) {
                    $parts = explode('[ADMIN OVERRIDE JUSTIFICATION - 3-Month Rule]:', $assessment);
                    $assessment = trim($parts[0]);
                    $overrideText = trim($parts[1]);
                }
            @endphp
            <textarea class="form-control" rows="3" readonly>{{ $assessment }}</textarea>
            @if($overrideText)
            <div style="margin-top:8px;background:#fef2f2;border:1.5px solid #fca5a5;padding:10px;border-radius:8px;">
                <div style="font-size:11px;font-weight:800;color:#dc2626;text-transform:uppercase;margin-bottom:4px;"><i class="fas fa-exclamation-triangle"></i> Admin Override (3-Month Rule)</div>
                <div style="font-size:13px;color:#991b1b;font-style:italic;">"{{ $overrideText }}"</div>
            </div>
            @endif
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group mb-0"><label>Client Category</label><input type="text" class="form-control" value="{{ $record->client_category ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Sub Category</label><input type="text" class="form-control" value="{{ $record->client_sub_category ?? '' }}" readonly></div>
        </div>
    </div>
</div>

<!-- V. Recommended Services -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-hand-holding-usd"></i> V. RECOMMENDED SERVICES AND ASSISTANCE</div>
    <div class="section-body">
        <div class="form-grid mb-4" style="grid-template-columns: 1fr 1fr 1fr;">
            <div class="form-group"><label>Nature of Service / Assistance</label><input type="text" class="form-control" value="{{ $record->assistance_type ?? '' }}{{ $record->assistance_type_specify ? ' — '.$record->assistance_type_specify : '' }}" readonly></div>
            <div class="form-group"><label>Amount</label>
                <div style="display:flex;"><span style="background:#ecfdf5;padding:8px 12px;border-radius:8px 0 0 8px;font-weight:800;color:#047857;font-size:13px;border:2px solid #e2e8f0;border-right:none;">PHP</span><input type="text" class="form-control" value="{{ number_format($record->amount ?? 0, 2) }}" readonly style="border-radius:0 8px 8px 0;"></div>
            </div>
            <div class="form-group"><label>Mode</label><input type="text" class="form-control" value="{{ $record->mode_of_financial_assistance ?? '' }}" readonly></div>
        </div>
        <div class="form-group mb-4"><label>Source of Assistance</label><input type="text" class="form-control" value="{{ $record->source_of_assistance ?? 'None / Not Applicable' }}{{ $record->source_of_assistance_specify ? ' — '.$record->source_of_assistance_specify : '' }}" readonly></div>
        <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group mb-0"><label>Interviewed By (Social Worker)</label><input type="text" class="form-control" value="{{ $record->interviewed_by ?? '' }}" readonly></div>
            <div class="form-group mb-0"><label>Reviewed and Approved By (Unit Head)</label><input type="text" class="form-control" value="{{ $record->reviewed_approved_by ?? '' }}" readonly></div>
        </div>
        @if($record->date_granted)
        <div class="form-grid" style="grid-template-columns: 1fr 1fr;margin-top:12px;">
            <div class="form-group mb-0"><label>Date Granted</label><input type="text" class="form-control" value="{{ $record->date_granted->format('M d, Y') }}" readonly></div>
            <div class="form-group mb-0"><label>Status</label><input type="text" class="form-control" value="{{ $record->status }}" readonly></div>
        </div>
        @endif
    </div>
</div>

<!-- Bottom Actions -->
<div style="display:flex;justify-content:center;gap:16px;margin-top:32px;padding-top:24px;border-top:3px solid #e2e8f0;">
    <a href="{{ route('aics.show', $record->aics_id) }}" class="btn btn-outline" style="padding:14px 36px;font-weight:800;border-radius:12px;font-size:15px;"><i class="fas fa-arrow-left" style="margin-right:8px;"></i> Back to Record</a>
    <a href="{{ route('aics.process', $record->aics_id) }}" class="btn btn-primary" style="padding:14px 36px;font-weight:800;border-radius:12px;font-size:15px;background:#10b981;border-color:#047857;box-shadow:0 4px 15px rgba(16,185,129,.3);"><i class="fas fa-cog" style="margin-right:8px;"></i> Process Application</a>
</div>

@endsection
