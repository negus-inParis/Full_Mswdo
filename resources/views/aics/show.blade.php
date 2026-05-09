@extends('layouts.app')
@section('title', 'AICS View Record')

@push('styles')
@include('aics._form_styles')
<style>
.history-row { cursor: pointer; transition: background .2s; }
.history-row:hover { background: #ecfdf5 !important; }

/* Sticky Summary Modal */
.summary-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.5); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .25s ease; }
.summary-overlay.show { opacity: 1; pointer-events: auto; }
.summary-box { background: #fff; border-radius: 16px; max-width: 560px; width: 95%; max-height: 82vh; overflow-y: auto; box-shadow: 0 25px 60px rgba(0,0,0,.25); }
.summary-header { position: sticky; top: 0; z-index: 2; padding: 20px 24px 14px; border-bottom: 2px solid #e2e8f0; background: #fff; border-radius: 16px 16px 0 0; text-align: center; }
.summary-body { padding: 20px 24px 24px; }
.summary-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
.summary-item:last-child { border-bottom: none; }
.summary-label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .3px; }
.summary-value { font-size: 14px; font-weight: 600; color: #1e293b; text-align: right; max-width: 60%; }

/* Override theme */
.summary-box.override-theme .summary-header { background: linear-gradient(135deg, #fef2f2, #fee2e2); border-bottom-color: #fecaca; }
</style>
@endpush

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <a href="{{ route('aics.index') }}" class="btn btn-outline" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 0;" title="Back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-file-alt" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; line-height: 1.2;">AICS View Record</h2>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('aics.createExisting', $record->aics_id) }}" class="btn btn-primary" style="font-weight: bold; padding: 10px 24px; font-size: 14px; background: #10b981; border-color: #047857; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-plus" style="margin-right: 6px;"></i> New AICS Application
        </a>
    </div>
</div>
@endsection

@section('content')

<!-- Application Summary Modal -->
<div class="summary-overlay" id="summaryModal">
    <div class="summary-box" id="summaryBox">
        <div class="summary-header">
            <button onclick="document.getElementById('summaryModal').classList.remove('show')" style="position:absolute;top:16px;right:16px;background:none;border:none;cursor:pointer;font-size:18px;color:#94a3b8;padding:4px;"><i class="fas fa-times"></i></button>
            <h3 style="margin:0;font-size:18px;font-weight:800;color:#0f172a;">Application Summary</h3>
            <p style="margin:4px 0 0;font-size:12px;color:#64748b;" id="summaryRef"></p>
        </div>
        <div class="summary-body">
            <div id="summaryContent"></div>
            <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;">
                <a id="summaryViewBtn" href="#" class="btn btn-primary" style="padding:10px 24px;font-weight:700;border-radius:10px;font-size:13px;background:#10b981;border-color:#047857;text-decoration:none;"><i class="fas fa-file-alt" style="margin-right:6px;"></i> View Full Form</a>
                <button onclick="document.getElementById('summaryModal').classList.remove('show')" style="padding:10px 24px;border-radius:10px;border:2px solid #e2e8f0;background:#f8fafc;font-weight:700;cursor:pointer;color:#475569;font-size:13px;">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- I. Client's Identifying Information -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-user"></i> I. Client's Identifying Information</div>
    <div class="section-body">
        <div class="form-grid-4" style="margin-bottom:12px;">
            <div class="form-group mb-0"><label>Family Name</label><input type="text" class="form-control" readonly value="{{ $record->client_last_name }}"></div>
            <div class="form-group mb-0"><label>First Name</label><input type="text" class="form-control" readonly value="{{ $record->client_first_name }}"></div>
            <div class="form-group mb-0"><label>Middle Name</label><input type="text" class="form-control" readonly value="{{ $record->client_middle_name ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Suffix</label><input type="text" class="form-control" readonly value="{{ $record->client_suffix ?? '—' }}"></div>
        </div>
        <div class="form-grid-4" style="margin-bottom:12px;">
            <div class="form-group mb-0"><label>Date of Birth</label><input type="text" class="form-control" readonly value="{{ $record->birthdate?->format('M d, Y') ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Age</label><input type="text" class="form-control" readonly value="{{ $record->birthdate ? (int)$record->birthdate->age : '—' }}"></div>
            <div class="form-group mb-0"><label>Sex</label><input type="text" class="form-control" readonly value="{{ $record->sex ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Civil Status</label><input type="text" class="form-control" readonly value="{{ $record->civil_status ?? '—' }}"></div>
        </div>
        <div class="form-grid-4" style="margin-bottom:12px;">
            <div class="form-group mb-0"><label>Contact</label><input type="text" class="form-control" readonly value="{{ $record->contact ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Occupation</label><input type="text" class="form-control" readonly value="{{ $record->occupation ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Monthly Income</label><input type="text" class="form-control" readonly value="₱{{ number_format($record->estimated_monthly_income ?? 0, 2) }}"></div>
            <div class="form-group mb-0"><label>PhilHealth #</label><input type="text" class="form-control" readonly value="{{ $record->philhealth_no ?? '—' }}"></div>
        </div>
        <div class="form-grid-4">
            <div class="form-group mb-0"><label>Religion</label><input type="text" class="form-control" readonly value="{{ $record->religion ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Nationality</label><input type="text" class="form-control" readonly value="{{ $record->nationality ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Education</label><input type="text" class="form-control" readonly value="{{ $record->educational_attainment ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Mode of Admission</label><input type="text" class="form-control" readonly value="{{ $record->mode_of_admission ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- Address -->
<div class="section-card">
    <div class="section-header"><i class="fas fa-map-marker-alt"></i> Present Address</div>
    <div class="section-body">
        <div class="form-grid" style="grid-template-columns: 1.5fr 1.5fr 1.5fr 1.5fr 2fr;">
            <div class="form-group mb-0"><label>Region</label><input type="text" class="form-control" readonly value="{{ $record->region ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Province</label><input type="text" class="form-control" readonly value="{{ $record->province ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Municipality</label><input type="text" class="form-control" readonly value="{{ $record->municipality ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Barangay</label><input type="text" class="form-control" readonly value="{{ $record->barangay ?? '—' }}"></div>
            <div class="form-group mb-0"><label>No./Street/Purok</label><input type="text" class="form-control" readonly value="{{ $record->address ?? '—' }}"></div>
        </div>
    </div>
</div>

<!-- II. Beneficiary Info -->
@if($record->beneficiary_last_name || $record->beneficiary_first_name)
<div class="section-card" style="border-color:#38bdf8;">
    <div class="section-header" style="background:linear-gradient(135deg,#f0f9ff,#e0f2fe);"><i class="fas fa-user-tag" style="color:#0369a1;"></i> <span style="color:#0369a1;">II. Beneficiary's Identifying Information</span></div>
    <div class="section-body">
        <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 0.5fr 0.5fr 1fr 1fr;">
            <div class="form-group mb-0"><label>Last Name</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_last_name }}"></div>
            <div class="form-group mb-0"><label>First Name</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_first_name }}"></div>
            <div class="form-group mb-0"><label>Middle Name</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_middle_name ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Suffix</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_suffix ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Sex</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_sex ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Date of Birth</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_dob?->format('M d, Y') ?? '—' }}"></div>
            <div class="form-group mb-0"><label>Place of Birth</label><input type="text" class="form-control" readonly value="{{ $record->beneficiary_place_of_birth ?? '—' }}"></div>
        </div>
    </div>
</div>
@endif

<!-- III. Family Composition -->
@if($record->familyCompositions->count())
<div class="section-card">
    <div class="section-header"><i class="fas fa-users"></i> III. Family Composition</div>
    <div class="section-body" style="padding:0;">
        <table class="dynamic-table">
            <thead><tr><th style="width:25%">Full Name</th><th style="width:15%">Relationship</th><th style="width:8%">Sex</th><th style="width:15%">Birthdate</th><th style="width:6%">Age</th><th style="width:15%">Occupation</th><th style="width:16%">Education</th></tr></thead>
            <tbody>
            @foreach($record->familyCompositions as $fc)
                <tr>
                    <td style="padding:10px 12px;">{{ $fc->first_name }} {{ $fc->middle_name }} {{ $fc->last_name }}</td>
                    <td style="padding:10px 12px;">{{ $fc->relationship ?? '—' }}</td>
                    <td style="padding:10px 12px;">{{ $fc->sex ?? '—' }}</td>
                    <td style="padding:10px 12px;">{{ $fc->birth_date ? \Carbon\Carbon::parse($fc->birth_date)->format('M d, Y') : '—' }}</td>
                    <td style="padding:10px 12px;">{{ $fc->birth_date ? (int)\Carbon\Carbon::parse($fc->birth_date)->age : '—' }}</td>
                    <td style="padding:10px 12px;">{{ $fc->occupation ?? '—' }}</td>
                    <td style="padding:10px 12px;">{{ $fc->educational_attainment ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Beneficiary History -->
<div class="section-card" style="border-color:#10b981;">
    <div class="section-header" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);"><i class="fas fa-history" style="color:#047857;"></i> <span style="color:#047857;">Beneficiary History</span>
        <span style="margin-left:auto;background:#047857;color:#fff;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:800;">{{ $history->count() }} {{ Str::plural('Application', $history->count()) }}</span>
    </div>
    <div class="section-body" style="padding:0;">
        <table class="dynamic-table" style="table-layout:auto;">
            <thead><tr><th>Ref #</th><th>Date Applied</th><th>Assistance</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($history as $h)
                @php
                    $isOverridden = str_contains($h->social_worker_assessment ?? '', '[ADMIN OVERRIDE JUSTIFICATION');
                    $statusColor = match($h->status) { 'Approved'=>'#10b981','Released'=>'#3b82f6','Pending'=>'#f59e0b','Rejected'=>'#ef4444','Cancelled'=>'#6b7280',default=>'#94a3b8' };
                @endphp
                <tr class="history-row" onclick="showSummary({{ $h->aics_id }}, '{{ $h->intake_reference_no ?? 'AICS-'.$h->aics_id }}', '{{ $h->date?->format('M d, Y') ?? '—' }}', '{{ addslashes($h->assistance_type ?? '—') }}', '{{ addslashes($h->assistance_type_specify ?? '') }}', '₱{{ number_format($h->amount ?? 0, 2) }}', '{{ $h->status }}', '{{ addslashes($h->problem_presented ?? '—') }}', '{{ $h->mode_of_financial_assistance ?? '—' }}', '{{ addslashes($h->source_of_assistance ?? '—') }}', '{{ $h->date_granted?->format('M d, Y') ?? 'Not yet' }}', '{{ addslashes($h->interviewed_by ?? '—') }}', '{{ $isOverridden ? '1' : '0' }}')" style="{{ $isOverridden ? 'background:#fffafa;' : '' }}">
                    <td style="padding:12px 14px;">
                        <div style="font-weight:700;font-size:13px;font-family:monospace;">{{ $h->intake_reference_no ?? 'AICS-'.$h->aics_id }}</div>
                        @if($isOverridden)<span style="font-size:10px;font-weight:800;color:#dc2626;background:#fee2e2;border:1px solid #fca5a5;padding:2px 6px;border-radius:4px;display:inline-block;margin-top:4px;"><i class="fas fa-exclamation-triangle"></i> OVERRIDDEN</span>@endif
                    </td>
                    <td style="padding:12px 14px;font-size:13px;color:#475569;">{{ $h->date?->format('M d, Y') ?? '—' }}</td>
                    <td style="padding:12px 14px;font-size:13px;">{{ $h->assistance_type }} @if($h->assistance_type_specify)<span style="color:#64748b;">({{ $h->assistance_type_specify }})</span>@endif</td>
                    <td style="padding:12px 14px;font-size:14px;font-weight:700;color:#047857;">₱{{ number_format($h->amount ?? 0, 2) }}</td>
                    <td style="padding:12px 14px;"><span style="display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-weight:700;font-size:12px;color:{{ $statusColor }};background:{{ $statusColor }}15;border:1.5px solid {{ $statusColor }}40;">{{ $h->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:24px;text-align:center;color:#64748b;"><i class="fas fa-inbox" style="font-size:20px;display:block;margin-bottom:8px;color:#cbd5e1;"></i>No history records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showSummary(id, ref, dateApplied, type, typeSpec, amount, status, problem, mode, source, dateGranted, interviewer, overridden) {
    document.getElementById('summaryRef').textContent = ref;
    var box = document.getElementById('summaryBox');
    var statusColor = {'Approved':'#10b981','Released':'#3b82f6','Pending':'#f59e0b','Rejected':'#ef4444','Cancelled':'#6b7280'}[status] || '#94a3b8';

    // Red theme if overridden
    if (overridden === '1') {
        box.classList.add('override-theme');
    } else {
        box.classList.remove('override-theme');
    }

    var html = '';
    html += '<div class="summary-item"><span class="summary-label">Date Applied</span><span class="summary-value">' + dateApplied + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Assistance Type</span><span class="summary-value">' + type + (typeSpec ? ' (' + typeSpec + ')' : '') + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Amount</span><span class="summary-value" style="color:#047857;font-size:17px;font-weight:800;">' + amount + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Mode</span><span class="summary-value">' + mode + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Source</span><span class="summary-value">' + source + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Status</span><span class="summary-value"><span style="padding:4px 12px;border-radius:20px;font-weight:700;font-size:12px;color:' + statusColor + ';background:' + statusColor + '15;border:1.5px solid ' + statusColor + '40;">' + status + '</span></span></div>';
    html += '<div class="summary-item"><span class="summary-label">Date Granted</span><span class="summary-value">' + dateGranted + '</span></div>';
    html += '<div class="summary-item"><span class="summary-label">Interviewed By</span><span class="summary-value">' + interviewer + '</span></div>';
    if (overridden === '1') {
        html += '<div style="margin-top:12px;padding:10px 14px;background:#fef2f2;border:1.5px solid #fecaca;border-radius:8px;text-align:center;"><span style="font-weight:800;font-size:12px;color:#dc2626;"><i class="fas fa-exclamation-triangle"></i> 3-Month Rule Override Applied</span></div>';
    }
    html += '<div style="margin-top:12px;padding:12px 14px;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;"><div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#64748b;margin-bottom:6px;">Problem Presented</div><div style="font-size:13px;color:#334155;line-height:1.5;">' + problem + '</div></div>';
    document.getElementById('summaryContent').innerHTML = html;
    document.getElementById('summaryViewBtn').href = '/aics/' + id + '/view-form';
    document.getElementById('summaryModal').classList.add('show');
}
</script>
@endpush
