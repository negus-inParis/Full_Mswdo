@extends('layouts.app')
@section('title', $program->name . ' — Program Details')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('programs.index') }}" style="width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:rgba(245,158,11,.08);color:#f59e0b;text-decoration:none;transition:all .25s;border:1.5px solid rgba(245,158,11,.15);" onmouseover="this.style.background='rgba(245,158,11,.15)';this.style.transform='translateX(-2px)'" onmouseout="this.style.background='rgba(245,158,11,.08)';this.style.transform='none'">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,{{ $program->color ?? '#f59e0b' }},{{ $program->color ?? '#d97706' }}cc);color:#fff;box-shadow:0 4px 10px rgba(0,0,0,.15);">
        <i class="{{ $program->icon ?? 'fas fa-calendar-alt' }}" style="font-size:20px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">{{ $program->name }}</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;">{{ $program->program_type ?? 'Program' }} — {{ ucfirst($program->status) }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('programs.edit', $program) }}" class="pgm-btn pgm-btn-secondary" style="font-size:12px;padding:8px 16px;">
                <i class="fas fa-pen"></i> Edit
            </a>
        @endif
        <a href="{{ route('programs.beneficiaries.export', $program) }}" class="pgm-btn pgm-btn-secondary" style="font-size:12px;padding:8px 16px;">
            <i class="fas fa-download"></i> Export CSV
        </a>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/programs.css') }}">
@endpush

@section('content')

{{-- ── PROGRAM HEADER CARD ── --}}
<div class="pgm-show-header">
    <div class="pgm-show-banner" @if($program->color) style="background:linear-gradient(135deg, {{ $program->color }}33, {{ $program->color }}11);" @endif>
        @if($program->banner_url)
            <img src="{{ $program->banner_url }}" alt="{{ $program->name }}">
        @endif
    </div>
    <div class="pgm-show-info">
        <div class="pgm-show-icon" @if($program->color) style="background:{{ $program->color }}18;color:{{ $program->color }};" @endif>
            <i class="{{ $program->icon ?? 'fas fa-calendar-alt' }}"></i>
        </div>
        <div class="pgm-show-details">
            @if($program->program_type)
                <div class="pgm-show-type" @if($program->color) style="color:{{ $program->color }};" @endif>{{ $program->program_type }}</div>
            @endif
            <h1 class="pgm-show-title">{{ $program->name }}</h1>
            <div class="pgm-show-badges">
                @php
                    $statusColors = ['active' => 'green', 'draft' => 'blue', 'closed' => 'red', 'archived' => 'gray'];
                @endphp
                <span class="pgm-badge {{ $statusColors[$program->status] ?? 'gray' }}">
                    <i class="fas fa-circle" style="font-size:6px;"></i> {{ ucfirst($program->status) }}
                </span>
                <span class="pgm-badge yellow">
                    <i class="fas fa-{{ $program->assistance_mode === 'household' ? 'home' : 'user' }}"></i>
                    {{ ucfirst($program->assistance_mode) }} Mode
                </span>
                <span class="pgm-badge blue">
                    <i class="fas fa-users"></i> {{ $program->beneficiaries_count ?? 0 }} Beneficiaries
                </span>
                @if($program->start_date)
                    <span class="pgm-badge gray">
                        <i class="fas fa-calendar"></i> {{ $program->start_date->format('m/d/Y') }}
                        @if($program->end_date) — {{ $program->end_date->format('m/d/Y') }} @endif
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── TABS ── --}}
<div class="pgm-tabs">
    <button type="button" class="pgm-tab active" onclick="switchPgmTab('overview')" id="tab_overview">
        <i class="fas fa-info-circle"></i> Overview
    </button>
    <button type="button" class="pgm-tab" onclick="switchPgmTab('beneficiaries')" id="tab_beneficiaries">
        <i class="fas fa-users"></i> Beneficiaries
    </button>
    <button type="button" class="pgm-tab" onclick="switchPgmTab('activity')" id="tab_activity">
        <i class="fas fa-history"></i> Activity Log
    </button>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     TAB 1: OVERVIEW
     ═══════════════════════════════════════════════════════════════ --}}
<div id="pgmTabOverview">
    {{-- Claim statistics --}}
    <div class="pgm-stats" style="margin-bottom:20px;">
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon" style="background:rgba(245,158,11,.12);color:#f59e0b;"><i class="fas fa-clock"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $claimStats['pending'] ?? 0 }}</div>
                <div class="pgm-stat-label">Pending</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon" style="background:rgba(16,185,129,.12);color:#10b981;"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $claimStats['received'] ?? 0 }}</div>
                <div class="pgm-stat-label">Received</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon" style="background:rgba(59,130,246,.12);color:#3b82f6;"><i class="fas fa-question-circle"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $claimStats['not_claimed'] ?? 0 }}</div>
                <div class="pgm-stat-label">Not Claimed</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon" style="background:rgba(239,68,68,.12);color:#ef4444;"><i class="fas fa-ban"></i></div>
            <div>
                <div class="pgm-stat-value">{{ ($claimStats['cancelled'] ?? 0) + ($claimStats['disqualified'] ?? 0) }}</div>
                <div class="pgm-stat-label">Cancelled / DQ</div>
            </div>
        </div>
    </div>

    {{-- Program details --}}
    <div class="pgm-section">
        <div class="pgm-section-head">
            <span class="pgm-section-title">Program Details</span>
        </div>
        <div style="padding:20px 24px;">
            <div class="pgm-form-grid">
                <div class="pgm-form-group">
                    <div class="pgm-form-label">Description</div>
                    <p style="font-size:13px;color:var(--text-primary);margin:4px 0 0;line-height:1.6;">{{ $program->description ?? '—' }}</p>
                </div>
                <div class="pgm-form-group">
                    <div class="pgm-form-label">Budget</div>
                    <p style="font-size:13px;color:var(--text-primary);margin:4px 0 0;font-weight:700;">
                        {{ $program->budget ? '₱ ' . number_format($program->budget, 2) : '—' }}
                    </p>
                </div>
                <div class="pgm-form-group">
                    <div class="pgm-form-label">Supplier / Donor</div>
                    <p style="font-size:13px;color:var(--text-primary);margin:4px 0 0;">{{ $program->supplier ?? '—' }}</p>
                </div>
                @if($program->registration_start || $program->registration_end)
                <div class="pgm-form-group">
                    <div class="pgm-form-label">Registration Period</div>
                    <p style="font-size:13px;color:var(--text-primary);margin:4px 0 0;">
                        {{ $program->registration_start ? $program->registration_start->format('m/d/Y') : '—' }}
                        —
                        {{ $program->registration_end ? $program->registration_end->format('m/d/Y') : '—' }}
                    </p>
                </div>
                @endif
                <div class="pgm-form-group">
                    <div class="pgm-form-label">Created By</div>
                    <p style="font-size:13px;color:var(--text-primary);margin:4px 0 0;">
                        {{ $program->creator->name ?? '—' }}
                        · {{ $program->created_at->format('m/d/Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     TAB 2: BENEFICIARIES
     ═══════════════════════════════════════════════════════════════ --}}
<div id="pgmTabBeneficiaries" style="display:none;">
    <div class="pgm-section">
        <div class="pgm-section-head">
            <span class="pgm-section-title">Beneficiaries</span>
            <div style="display:flex;gap:8px;align-items:center;">
                <span class="pgm-section-count">{{ $program->beneficiaries_count ?? 0 }} enrolled</span>
                <a href="{{ route('programs.workspace', $program) }}" class="pgm-btn pgm-btn-primary" style="font-size:11px;padding:7px 14px;text-decoration:none;">
                    <i class="fas fa-users-cog"></i> Open Workspace
                </a>
            </div>
        </div>
        <div class="table-wrapper" style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:rgba(248,250,252,.8);">
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Family ID</th>
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Recipient</th>
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Role</th>
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Barangay</th>
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Status</th>
                        <th style="padding:12px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Claimed</th>
                        <th style="padding:12px 16px;text-align:center;font-size:11px;text-transform:uppercase;color:#475569;font-weight:800;">Actions</th>
                    </tr>
                </thead>
                <tbody id="beneficiariesTableBody">
                </tbody>
            </table>
        </div>
        <div id="beneficiariesEmpty" style="text-align:center;padding:40px;color:var(--text-muted);font-size:13px;">
            <i class="fas fa-users" style="font-size:28px;margin-bottom:10px;display:block;opacity:.3;"></i>
            No beneficiaries enrolled yet.
            <div style="margin-top:12px;">
                <a href="{{ route('programs.workspace', $program) }}" class="pgm-btn pgm-btn-primary" style="font-size:12px;padding:8px 18px;text-decoration:none;">
                    <i class="fas fa-users-cog"></i> Open Beneficiary Workspace
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     TAB 3: ACTIVITY LOG
     ═══════════════════════════════════════════════════════════════ --}}
<div id="pgmTabActivity" style="display:none;">
    <div class="pgm-section">
        <div class="pgm-section-head">
            <span class="pgm-section-title">Activity Log</span>
            <span class="pgm-section-count">{{ $recentActivity->count() }} recent entries</span>
        </div>
        @if($recentActivity->count() > 0)
            <div class="pgm-timeline">
                @foreach($recentActivity as $log)
                    <div class="pgm-timeline-item">
                        <div class="pgm-timeline-dot"></div>
                        <div class="pgm-timeline-content">
                            <div class="pgm-timeline-action">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </div>
                            @if($log->details)
                                <div class="pgm-timeline-details">{{ $log->details }}</div>
                            @endif
                            <div class="pgm-timeline-details" style="margin-top:4px;">
                                <i class="fas fa-user" style="font-size:10px;"></i>
                                {{ $log->user->name ?? 'System' }}
                            </div>
                        </div>
                        <div class="pgm-timeline-time">
                            {{ $log->performed_at->format('m/d/Y') }}<br>
                            <span style="font-size:10px;">{{ $log->performed_at->format('h:i A') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center;padding:40px;color:var(--text-muted);font-size:13px;">
                <i class="fas fa-history" style="font-size:28px;margin-bottom:10px;display:block;opacity:.3;"></i>
                No activity recorded yet.
            </div>
        @endif
    </div>
</div>



@endsection

@push('scripts')
<script>
// ============================================================
// TAB SWITCHING
// ============================================================
function switchPgmTab(tab) {
    // Hide all tab content
    document.getElementById('pgmTabOverview').style.display = 'none';
    document.getElementById('pgmTabBeneficiaries').style.display = 'none';
    document.getElementById('pgmTabActivity').style.display = 'none';
    // Deactivate all tabs
    document.getElementById('tab_overview').classList.remove('active');
    document.getElementById('tab_beneficiaries').classList.remove('active');
    document.getElementById('tab_activity').classList.remove('active');

    // Show selected
    if (tab === 'overview') {
        document.getElementById('pgmTabOverview').style.display = 'block';
        document.getElementById('tab_overview').classList.add('active');
    } else if (tab === 'beneficiaries') {
        document.getElementById('pgmTabBeneficiaries').style.display = 'block';
        document.getElementById('tab_beneficiaries').classList.add('active');
        loadBeneficiaries();
    } else if (tab === 'activity') {
        document.getElementById('pgmTabActivity').style.display = 'block';
        document.getElementById('tab_activity').classList.add('active');
    }
}

// ============================================================
// BENEFICIARIES TABLE (loaded via fetch for the current program)
// ============================================================
var beneficiariesLoaded = false;

function loadBeneficiaries() {
    if (beneficiariesLoaded) return;
    beneficiariesLoaded = true;

    var programId = {{ $program->id }};
    fetch('/programs/' + programId + '/beneficiaries/search?q=', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(json) {
        // This endpoint returns FACED records NOT enrolled.
        // For the table, we load enrolled beneficiaries via a separate mechanism.
        // For now, we'll use server-rendered data on next page load.
    })
    .catch(function() {});

    // For the MVP, beneficiaries are loaded via server-side when the page renders.
    // We'll enhance this with AJAX pagination in Phase 8.
    renderBeneficiariesFromServer();
}

function renderBeneficiariesFromServer() {
    @php
        $enrolledBeneficiaries = $program->beneficiaries()
            ->with(['family:family_id,last_name,first_name,middle_name,barangay,purok,contact_primary', 'member', 'processor:id,name'])
            ->get();

        $beneficiaryData = $enrolledBeneficiaries->map(function($b) {
            return [
                'id' => $b->id,
                'family_id' => $b->family_id,
                'recipient_name' => $b->recipient_name,
                'is_head' => $b->is_head_of_family,
                'barangay' => $b->family->barangay ?? '—',
                'claim_status' => $b->claim_status,
                'status_label' => $b->status_label,
                'claimed_at' => $b->claimed_at ? $b->claimed_at->format('m/d/Y') : null,
                'processor' => $b->processor->name ?? null,
                'amount' => $b->amount_received,
            ];
        })->values();
    @endphp

    var beneficiaries = @json($beneficiaryData);

    var tbody = document.getElementById('beneficiariesTableBody');
    var emptyEl = document.getElementById('beneficiariesEmpty');

    if (beneficiaries.length === 0) {
        tbody.innerHTML = '';
        emptyEl.style.display = 'block';
        return;
    }
    emptyEl.style.display = 'none';

    var html = '';
    beneficiaries.forEach(function(b) {
        var statusClass = b.claim_status.replace(' ', '_');
        html += '<tr style="border-bottom:1px solid var(--border);">' +
            '<td style="padding:12px 16px;font-size:13px;font-weight:700;color:var(--programs);">#' + b.family_id + '</td>' +
            '<td style="padding:12px 16px;font-size:13px;font-weight:600;">' + b.recipient_name + '</td>' +
            '<td style="padding:12px 16px;font-size:12px;">' + (b.is_head ? '<span class="pgm-badge yellow"><i class="fas fa-crown" style="font-size:9px;"></i> Head</span>' : '<span class="pgm-badge gray">Member</span>') + '</td>' +
            '<td style="padding:12px 16px;font-size:13px;">' + b.barangay + '</td>' +
            '<td style="padding:12px 16px;"><span class="claim-badge ' + statusClass + '">' + b.status_label + '</span></td>' +
            '<td style="padding:12px 16px;font-size:12px;color:var(--text-muted);">' + (b.claimed_at || '—') + '</td>' +
            '<td style="padding:12px 16px;text-align:center;">' +
                '<div style="display:flex;gap:4px;justify-content:center;">';

        // Mark as Received button (if pending)
        if (b.claim_status === 'pending') {
            html += '<form method="POST" action="/programs/{{ $program->id }}/beneficiaries/' + b.id + '/claim" style="display:inline;">' +
                '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                '<input type="hidden" name="_method" value="PUT">' +
                '<input type="hidden" name="claim_status" value="received">' +
                '<button type="submit" class="pgm-card-action primary" style="font-size:10px;padding:4px 10px;" title="Mark as Received">' +
                '<i class="fas fa-check"></i></button></form>';
        }

        // Remove button
        html += '<form method="POST" action="/programs/{{ $program->id }}/beneficiaries/' + b.id + '" style="display:inline;" onsubmit="return confirm(\'Remove this beneficiary?\')">' +
            '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
            '<input type="hidden" name="_method" value="DELETE">' +
            '<button type="submit" class="pgm-card-action" style="font-size:10px;padding:4px 10px;color:#ef4444;" title="Remove">' +
            '<i class="fas fa-trash"></i></button></form>';

        html += '</div></td></tr>';
    });

    tbody.innerHTML = html;
}

// Init beneficiaries table on page load if tab is active
document.addEventListener('DOMContentLoaded', function() {
    renderBeneficiariesFromServer();
    var urlParams = new URLSearchParams(window.location.search);
    var tab = urlParams.get('tab');
    if (tab && ['overview', 'beneficiaries', 'activity'].includes(tab)) {
        switchPgmTab(tab);
    }
});
</script>
@endpush
