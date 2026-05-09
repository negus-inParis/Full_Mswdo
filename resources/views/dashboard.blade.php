@extends('layouts.app')
@section('title', 'Dashboard')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;" id="dashHeader">
    <div style="width:46px;height:46px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;box-shadow:0 4px 12px rgba(99,102,241,.35);flex-shrink:0;">
        <i class="fas fa-th-large" style="font-size:19px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:21px;font-weight:800;color:#0f172a;letter-spacing:-.5px;line-height:1.2;" id="greetingText">Dashboard</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;" id="greetingDate">Municipality of Balilihan, Bohol</p>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ── Topbar sizing ── */
.topbar{height:auto!important;min-height:68px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}

/* ── Fade-in keyframe ── */
@keyframes fadeUp {
    from { opacity:0; transform:translateY(18px); }
    to   { opacity:1; transform:translateY(0); }
}
.fade-up { opacity:0; animation: fadeUp .5s ease forwards; }
.fade-up:nth-child(1){animation-delay:.05s}
.fade-up:nth-child(2){animation-delay:.1s}
.fade-up:nth-child(3){animation-delay:.15s}
.fade-up:nth-child(4){animation-delay:.2s}
.fade-up:nth-child(5){animation-delay:.25s}
.fade-up:nth-child(6){animation-delay:.3s}
.fade-up:nth-child(7){animation-delay:.35s}

@keyframes countUp {
    from { opacity:0; transform:scale(.85); }
    to   { opacity:1; transform:scale(1); }
}

/* ── Grid ── */
.dg { display:grid; gap:14px; margin-bottom:18px; }
.dg-7 { grid-template-columns: repeat(7,1fr); }
.dg-2 { grid-template-columns: 1fr 1fr; }
.dg-4 { grid-template-columns: repeat(4,1fr); }
.dg-2c { grid-template-columns: 3fr 2fr; }
@media(max-width:1300px){ .dg-7{grid-template-columns:repeat(4,1fr);} }
@media(max-width:900px){
    .dg-7,.dg-4{grid-template-columns:repeat(2,1fr);}
    .dg-2,.dg-2c{grid-template-columns:1fr;}
}

/* ── Stat cards ── */
.scard {
    position:relative; overflow:hidden; border-radius:16px; padding:20px 18px;
    cursor:pointer; text-decoration:none!important; display:block;
    transition:transform .2s, box-shadow .2s;
    color:#fff!important;
}
.scard:hover { transform:translateY(-4px) scale(1.02); box-shadow:0 16px 32px rgba(0,0,0,.18); }
.scard .sc-bg { position:absolute; right:-14px; bottom:-14px; font-size:72px; opacity:.12; }
.scard .sc-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.7px; opacity:.88; margin-bottom:10px; }
.scard .sc-num { font-size:34px; font-weight:900; line-height:1; letter-spacing:-1.5px; }
.scard .sc-sub { font-size:11px; opacity:.75; margin-top:4px; }

.c-indigo  { background:linear-gradient(135deg,#4f46e5,#6366f1); box-shadow:0 6px 18px rgba(79,70,229,.3); }
.c-sky     { background:linear-gradient(135deg,#0284c7,#38bdf8); box-shadow:0 6px 18px rgba(2,132,199,.3); }
.c-purple  { background:linear-gradient(135deg,#7c3aed,#a78bfa); box-shadow:0 6px 18px rgba(124,58,237,.3); }
.c-teal    { background:linear-gradient(135deg,#0f766e,#2dd4bf); box-shadow:0 6px 18px rgba(15,118,110,.3); }
.c-amber   { background:linear-gradient(135deg,#b45309,#fbbf24); box-shadow:0 6px 18px rgba(180,83,9,.3); }
.c-rose    { background:linear-gradient(135deg,#be123c,#fb7185); box-shadow:0 6px 18px rgba(190,18,60,.3); }
.c-slate   { background:linear-gradient(135deg,#334155,#64748b); box-shadow:0 6px 18px rgba(51,65,85,.3); }

/* ── Summary banner ── */
.sbanner {
    background:linear-gradient(120deg,#0f172a,#1e293b);
    border-radius:16px; padding:22px 26px; color:#fff; position:relative; overflow:hidden;
}
.sbanner::before {
    content:''; position:absolute; top:-60px; right:-60px; width:220px; height:220px;
    background:radial-gradient(circle, rgba(99,102,241,.18) 0%, transparent 70%);
    border-radius:50%;
}
.sbanner-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
.sb-item .sb-lbl { font-size:11px; font-weight:600; opacity:.65; text-transform:uppercase; letter-spacing:.5px; }
.sb-item .sb-val { font-size:26px; font-weight:900; letter-spacing:-1px; margin:4px 0 2px; }
.sb-item .sb-money { font-size:11px; opacity:.7; }

/* ── Chart card ── */
.ccard {
    background:#fff; border-radius:16px; border:1px solid #e2e8f0;
    overflow:hidden; transition:box-shadow .2s;
}
.ccard:hover { box-shadow:0 8px 24px rgba(0,0,0,.07); }
.ccard-head {
    padding:14px 20px; border-bottom:1px solid #f1f5f9;
    display:flex; justify-content:space-between; align-items:center;
}
.ccard-title { font-size:14px; font-weight:800; color:#0f172a; }
.ccard-body { padding:18px 20px; }
.chart-hint { font-size:11px; color:#94a3b8; }

/* ── Table ── */
.tcard { background:#fff; border-radius:16px; border:1px solid #e2e8f0; overflow:hidden; }
.tcard table { width:100%; border-collapse:collapse; }
.tcard th { padding:10px 14px; font-size:10px; text-transform:uppercase; letter-spacing:.5px; font-weight:700; color:#94a3b8; background:#f8fafc; }
.tcard td { padding:12px 14px; font-size:13px; border-top:1px solid #f1f5f9; color:#334155; }
.tcard tbody tr { cursor:pointer; transition:background .15s; }
.tcard tbody tr:hover { background:#f8fafc; }
.bdg { padding:3px 9px; border-radius:20px; font-size:10px; font-weight:700; display:inline-block; }

/* ── Greeting banner ── */
.greet-banner {
    background:linear-gradient(120deg,#ede9fe,#dbeafe); border-radius:16px;
    padding:20px 26px; margin-bottom:18px; display:flex; align-items:center; gap:18px;
    border:1px solid #c4b5fd;
}
.greet-emoji { font-size:48px; line-height:1; }
.greet-text h1 { font-size:22px; font-weight:900; color:#3730a3; margin:0 0 3px; }
.greet-text p  { font-size:13px; color:#4f46e5; margin:0; opacity:.85; }
</style>
@endpush

@section('content')

{{-- ── GREETING BANNER ── --}}
<div class="greet-banner fade-up" id="greetBanner">
    <div class="greet-emoji" id="greetEmoji">👋</div>
    <div class="greet-text">
        <h1 id="greetMsg">Hello, {{ auth()->user()->name }}!</h1>
        <p id="greetSub">{{ now()->setTimezone('Asia/Manila')->format('l, F j, Y — g:i A') }} · Municipality of Balilihan, Bohol</p>
    </div>
</div>

{{-- ── REGISTRY STAT CARDS ── --}}
<div class="dg dg-7">
    <a href="{{ route('faced.index') }}" class="scard c-indigo fade-up">
        <div class="sc-label">FACED</div>
        <div class="sc-num" data-count="{{ $totalFamilies }}">0</div>
        <div class="sc-sub">Family records</div>
        <div class="sc-bg"><i class="fas fa-folder-open"></i></div>
    </a>
    <a href="{{ route('aics.index') }}" class="scard c-sky fade-up">
        <div class="sc-label">AICS</div>
        <div class="sc-num" data-count="{{ $totalAics }}">0</div>
        <div class="sc-sub">Applications</div>
        <div class="sc-bg"><i class="fas fa-hand-holding-medical"></i></div>
    </a>
    <a href="{{ route('senior.index') }}" class="scard c-purple fade-up">
        <div class="sc-label">Senior</div>
        <div class="sc-num" data-count="{{ $totalSenior }}">0</div>
        <div class="sc-sub">Active seniors</div>
        <div class="sc-bg"><i class="fas fa-id-badge"></i></div>
    </a>
    <a href="{{ route('solo-parent.index') }}" class="scard c-teal fade-up">
        <div class="sc-label">Solo Parent</div>
        <div class="sc-num" data-count="{{ $totalSolo }}">0</div>
        <div class="sc-sub">Registered</div>
        <div class="sc-bg"><i class="fas fa-user-friends"></i></div>
    </a>
    <a href="{{ route('eccd.index') }}" class="scard c-amber fade-up">
        <div class="sc-label">ECCD</div>
        <div class="sc-num" data-count="{{ $totalEccd }}">0</div>
        <div class="sc-sub">Children</div>
        <div class="sc-bg"><i class="fas fa-baby"></i></div>
    </a>
    <a href="{{ route('pwd.index') }}" class="scard c-rose fade-up">
        <div class="sc-label">PWD</div>
        <div class="sc-num" data-count="{{ $totalPwd }}">0</div>
        <div class="sc-sub">Records</div>
        <div class="sc-bg"><i class="fas fa-wheelchair"></i></div>
    </a>
    <div class="scard c-slate fade-up">
        <div class="sc-label">Deceased</div>
        <div class="sc-num" data-count="{{ $totalDeceased }}">0</div>
        <div class="sc-sub">Senior records</div>
        <div class="sc-bg"><i class="fas fa-cross"></i></div>
    </div>
</div>

{{-- ── AICS STATUS SUMMARY BANNER ── --}}
<div class="sbanner fade-up" style="margin-bottom:18px;">
    <div style="font-size:12px;font-weight:700;letter-spacing:.5px;opacity:.6;text-transform:uppercase;margin-bottom:14px;">AICS Financial & Status Overview</div>
    <div class="sbanner-grid">
        <div class="sb-item">
            <div class="sb-lbl">⏳ Pending</div>
            <div class="sb-val" data-count="{{ $totalPending }}">0</div>
            <div class="sb-money">₱{{ number_format($totalAmountPending, 2) }} at stake</div>
        </div>
        <div class="sb-item">
            <div class="sb-lbl">✅ Approved</div>
            <div class="sb-val" data-count="{{ $totalApproved }}">0</div>
            <div class="sb-money">Awaiting release</div>
        </div>
        <div class="sb-item">
            <div class="sb-lbl">💸 Released</div>
            <div class="sb-val" data-count="{{ $totalReleased }}">0</div>
            <div class="sb-money">₱{{ number_format($totalAmountReleased, 2) }} total</div>
        </div>
        <div class="sb-item">
            <div class="sb-lbl">❌ Rejected</div>
            <div class="sb-val" data-count="{{ $totalRejected }}">0</div>
            <div class="sb-money">Denied applications</div>
        </div>
    </div>
</div>

{{-- ── CHARTS ROW ── --}}
<div class="dg dg-2" style="margin-bottom:18px;">
    {{-- Monthly Bar Chart --}}
    <div class="ccard fade-up">
        <div class="ccard-head">
            <span class="ccard-title"><i class="fas fa-chart-bar" style="color:#6366f1;margin-right:7px;"></i>Monthly Applications</span>
            <span class="chart-hint">Last 6 months · click bars for details</span>
        </div>
        <div class="ccard-body">
            <canvas id="monthlyChart" height="200"></canvas>
        </div>
    </div>

    {{-- Doughnut Chart --}}
    <div class="ccard fade-up">
        <div class="ccard-head">
            <span class="ccard-title"><i class="fas fa-chart-pie" style="color:#0f766e;margin-right:7px;"></i>Assistance Types</span>
            <span class="chart-hint">Click segments to filter</span>
        </div>
        <div class="ccard-body" style="display:flex;align-items:center;gap:20px;">
            <div style="width:180px;height:180px;flex-shrink:0;">
                <canvas id="assistChart"></canvas>
            </div>
            <div id="assistLegend" style="flex:1;font-size:12px;"></div>
        </div>
    </div>
</div>

{{-- ── RECENT APPLICATIONS TABLE ── --}}
<div class="tcard fade-up">
    <div class="ccard-head">
        <span class="ccard-title"><i class="fas fa-history" style="color:#0284c7;margin-right:7px;"></i>Recent AICS Applications</span>
        <a href="{{ route('aics.index') }}" style="font-size:12px;font-weight:700;color:#6366f1;text-decoration:none;">View all →</a>
    </div>
    <table>
        <thead>
            <tr><th>Date</th><th>Client</th><th>Barangay</th><th>Type</th><th>Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse($recentAics as $a)
        <tr onclick="location.href='{{ route('aics.show', $a->aics_id) }}'">
            <td style="font-weight:600;">{{ $a->date ? $a->date->format('M d, Y') : '—' }}</td>
            <td><strong>{{ $a->client_full_name }}</strong></td>
            <td>{{ $a->barangay ?? '—' }}</td>
            <td>{{ $a->assistance_type ?? '—' }}</td>
            <td style="font-weight:700;">₱{{ number_format($a->amount ?? 0, 2) }}</td>
            <td>
                @php
                    $bc = match($a->status) {
                        'Pending'  => ['#f59e0b','#fffbeb'],
                        'Approved' => ['#10b981','#ecfdf5'],
                        'Released' => ['#3b82f6','#eff6ff'],
                        'Rejected' => ['#ef4444','#fef2f2'],
                        default    => ['#64748b','#f8fafc'],
                    };
                @endphp
                <span class="bdg" style="color:{{ $bc[0] }};background:{{ $bc[1] }};">{{ $a->status }}</span>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:28px;color:#94a3b8;">No recent applications</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
{{-- Local Chart.js — works fully offline --}}
<script src="{{ asset('js/chart.min.js') }}"></script>
<script>
// ══════════════════════════════════════════════════════════════
// GREETING — Philippine Standard Time (UTC+8)
// ══════════════════════════════════════════════════════════════
(function() {
    var now = new Date();
    var ph = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
    var h = ph.getHours();
    var greeting, emoji, bg1, bg2, tc;

    if (h >= 5 && h < 12) {
        greeting = 'Good Morning'; emoji = '☀️';
        bg1 = '#fef9c3'; bg2 = '#fef3c7'; tc = '#92400e';
        document.querySelector('.greet-banner').style.background = 'linear-gradient(120deg,#fef9c3,#fed7aa)';
        document.querySelector('.greet-banner').style.borderColor = '#fbbf24';
        document.querySelector('.greet-text h1').style.color = '#92400e';
        document.querySelector('.greet-text p').style.color = '#b45309';
    } else if (h >= 12 && h < 18) {
        greeting = 'Good Afternoon'; emoji = '⛅';
        document.querySelector('.greet-banner').style.background = 'linear-gradient(120deg,#dbeafe,#bfdbfe)';
        document.querySelector('.greet-banner').style.borderColor = '#93c5fd';
        document.querySelector('.greet-text h1').style.color = '#1e40af';
        document.querySelector('.greet-text p').style.color = '#1d4ed8';
    } else {
        greeting = 'Good Evening'; emoji = '🌙';
        document.querySelector('.greet-banner').style.background = 'linear-gradient(120deg,#1e1b4b,#312e81)';
        document.querySelector('.greet-banner').style.borderColor = '#4338ca';
        document.querySelector('.greet-text h1').style.color = '#e0e7ff';
        document.querySelector('.greet-text p').style.color = '#a5b4fc';
    }

    document.getElementById('greetEmoji').textContent = emoji;
    document.getElementById('greetMsg').textContent = greeting + ', {{ auth()->user()->name }}!';
})();

// ══════════════════════════════════════════════════════════════
// COUNT-UP ANIMATION
// ══════════════════════════════════════════════════════════════
function animateCount(el) {
    var target = parseInt(el.getAttribute('data-count')) || 0;
    var duration = 900;
    var start = null;
    function step(ts) {
        if (!start) start = ts;
        var progress = Math.min((ts - start) / duration, 1);
        var ease = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(ease * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}
document.querySelectorAll('[data-count]').forEach(function(el) {
    setTimeout(function() { animateCount(el); }, 300);
});

// ══════════════════════════════════════════════════════════════
// MONTHLY BAR CHART
// ══════════════════════════════════════════════════════════════
var monthlyLabels = @json(array_column($monthlyData, 'short'));
var monthlyVals   = @json(array_column($monthlyData, 'applications'));
var monthlyFull   = @json(array_column($monthlyData, 'label'));

var barColors = monthlyVals.map(function(v, i) {
    var palette = ['#6366f1','#8b5cf6','#0284c7','#0f766e','#f59e0b','#ef4444'];
    return palette[i % palette.length];
});

var monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
var monthlyChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Applications',
            data: monthlyVals,
            backgroundColor: barColors,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: 900, easing: 'easeOutQuart' },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    title: function(items) { return monthlyFull[items[0].dataIndex]; },
                    label: function(item) { return '  ' + item.raw + ' applications'; }
                },
                backgroundColor: '#0f172a',
                titleColor: '#94a3b8',
                bodyColor: '#fff',
                padding: 10,
                cornerRadius: 8,
            }
        },
        scales: {
            x: { grid: { display:false }, ticks: { color:'#64748b', font:{ weight:'700', size:11 } } },
            y: { grid: { color:'#f1f5f9' }, ticks: { color:'#94a3b8', stepSize:1 }, beginAtZero:true }
        },
        onClick: function(evt, items) {
            if (items.length > 0) {
                var idx = items[0].index;
                window.location.href = '{{ route('aics.index') }}';
            }
        },
        onHover: function(evt, items) {
            evt.native.target.style.cursor = items.length > 0 ? 'pointer' : 'default';
        }
    }
});

// ══════════════════════════════════════════════════════════════
// ASSISTANCE TYPE DOUGHNUT
// ══════════════════════════════════════════════════════════════
@php
    $atLabels = $assistanceTypes->pluck('assistance_type')->toArray();
    $atCounts = $assistanceTypes->pluck('count')->toArray();
@endphp
var atLabels = @json($atLabels);
var atCounts = @json($atCounts);
var dColors  = ['#6366f1','#0284c7','#0f766e','#f59e0b','#ef4444','#a855f7','#ec4899','#14b8a6'];

var assistCtx = document.getElementById('assistChart').getContext('2d');
var assistChart = new Chart(assistCtx, {
    type: 'doughnut',
    data: {
        labels: atLabels,
        datasets: [{
            data: atCounts,
            backgroundColor: dColors.slice(0, atLabels.length),
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 10,
        }]
    },
    options: {
        cutout: '68%',
        animation: { duration: 1000, easing: 'easeOutBounce' },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                titleColor: '#94a3b8',
                bodyColor: '#fff',
                padding: 10,
                cornerRadius: 8,
            }
        },
        onClick: function(evt, items) {
            if (items.length > 0) {
                window.location.href = '{{ route('aics.index') }}?assistance_type=' + encodeURIComponent(atLabels[items[0].index]);
            }
        },
        onHover: function(evt, items) {
            evt.native.target.style.cursor = items.length > 0 ? 'pointer' : 'default';
        }
    }
});

// Build custom legend
var legendEl = document.getElementById('assistLegend');
atLabels.forEach(function(lbl, i) {
    var total = atCounts.reduce(function(a,b){return a+b;}, 0) || 1;
    var pct = Math.round(atCounts[i]/total*100);
    legendEl.innerHTML += '<div style="display:flex;align-items:center;gap:8px;margin-bottom:7px;cursor:pointer;" onclick="window.location=\'{{ route('aics.index') }}?assistance_type=\'+encodeURIComponent(atLabels['+i+'])">'
        + '<div style="width:10px;height:10px;border-radius:50%;background:'+dColors[i % dColors.length]+';flex-shrink:0;"></div>'
        + '<span style="color:#475569;flex:1;">' + lbl + '</span>'
        + '<strong style="color:#0f172a;">' + atCounts[i] + '</strong>'
        + '<span style="color:#94a3b8;font-size:10px;">(' + pct + '%)</span>'
        + '</div>';
});
if (!atLabels.length) {
    legendEl.innerHTML = '<div style="color:#94a3b8;padding:20px 0;">No data yet</div>';
}
</script>
@endpush
