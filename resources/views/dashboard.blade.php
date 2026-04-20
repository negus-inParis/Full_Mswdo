@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="page-header">
    <div class="page-header-icon dashboard"><i class="fas fa-chart-bar"></i></div>
    <div>
        <h2>Dashboard</h2>
        <p>Overview of all welfare programs &mdash; Municipality of Balilihan</p>
    </div>
</div>

<!-- STATS ROW 1 -->
<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon indigo"><i class="fas fa-folder-open"></i></div>
        <div><div class="stat-value">{{ $totalFamilies }}</div><div class="stat-label">Total Families (FACED)</div></div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
        <div><div class="stat-value">{{ $totalAics }}</div><div class="stat-label">AICS Records</div></div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon purple"><i class="fas fa-id-badge"></i></div>
        <div><div class="stat-value">{{ $totalSenior }}</div><div class="stat-label">Senior Citizens</div></div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green"><i class="fas fa-file"></i></div>
        <div><div class="stat-value">{{ $totalSolo }}</div><div class="stat-label">Solo Parents</div></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="fas fa-cube"></i></div>
        <div><div class="stat-value">{{ $totalEccd }}</div><div class="stat-label">ECCD Children</div></div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon red"><i class="fas fa-wheelchair"></i></div>
        <div><div class="stat-value">{{ $totalPwd }}</div><div class="stat-label">PWD Records</div></div>
    </div>
    <div class="stat-card slate">
        <div class="stat-icon slate"><i class="fas fa-cross"></i></div>
        <div><div class="stat-value">{{ $totalDeceased }}</div><div class="stat-label">Deceased Seniors</div></div>
    </div>
</div>

<!-- STATS ROW 2: Status -->
<div class="stats-grid" style="grid-template-columns: repeat(4,1fr); margin-bottom: 24px;">
    <div class="stat-card" style="border-left-color:var(--pending)">
        <div class="stat-icon" style="background:rgba(245,158,11,.1);color:var(--pending)"><i class="fas fa-clock"></i></div>
        <div><div class="stat-value">{{ $totalPending }}</div><div class="stat-label">Pending Requests</div></div>
    </div>
    <div class="stat-card" style="border-left-color:var(--approved)">
        <div class="stat-icon" style="background:rgba(16,185,129,.1);color:var(--approved)"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $totalApproved }}</div><div class="stat-label">Approved</div></div>
    </div>
    <div class="stat-card" style="border-left-color:var(--released)">
        <div class="stat-icon" style="background:rgba(59,130,246,.1);color:var(--released)"><i class="fas fa-paper-plane"></i></div>
        <div><div class="stat-value">{{ $totalReleased }}</div><div class="stat-label">Released</div></div>
    </div>
    <div class="stat-card" style="border-left-color:var(--rejected)">
        <div class="stat-icon" style="background:rgba(239,68,68,.1);color:var(--rejected)"><i class="fas fa-times-circle"></i></div>
        <div><div class="stat-value">{{ $totalRejected }}</div><div class="stat-label">Rejected</div></div>
    </div>
</div>

<!-- Recent AICS + Barangay -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent AICS Entries</span>
            <a href="{{ route('aics.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Date</th><th>Client</th><th>Assistance</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentAics as $a)
                    <tr>
                        <td>{{ $a->date ? $a->date->format('M d, Y') : '—' }}</td>
                        <td>{{ $a->client_full_name }}</td>
                        <td>{{ $a->assistance_type ?? '—' }}</td>
                        <td>₱{{ number_format($a->amount ?? 0, 2) }}</td>
                        <td><span class="badge badge-{{ strtolower($a->status ?? 'pending') }}">{{ $a->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted" style="padding:24px">No records</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Top Barangays</span></div>
        <div class="card-body">
            @forelse($barangayStats as $b)
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:4px">
                    <span style="font-weight:600">{{ $b->barangay }}</span>
                    <span class="text-muted">{{ $b->families }} families</span>
                </div>
                <div style="background:var(--border);border-radius:20px;height:8px;overflow:hidden">
                    <div style="background:var(--accent);width:{{ $barangayStats->max('families') > 0 ? round($b->families / $barangayStats->max('families') * 100) : 0 }}%;height:100%;border-radius:20px;transition:width .4s"></div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted">No data</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
