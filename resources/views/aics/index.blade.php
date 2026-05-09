@extends('layouts.app')
@section('title', 'AICS')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div class="page-header-icon senior" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-hand-holding-medical" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">AICS Registry</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Assistance to Individuals in Crisis Situations</p>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('aics.logbook') }}" class="btn btn-outline" style="font-weight: bold; padding: 10px 20px; background: #fff;"><i class="fas fa-book"></i> AICS Logbook</a>
        <a href="{{ route('aics.create') }}" class="btn btn-primary" style="font-weight: bold; padding: 10px 20px; box-shadow: 0 4px 6px rgba(16,185,129,.3);"><i class="fas fa-plus"></i> New AICS Application</a>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Records</span>
        <form method="GET" id="filterForm" class="flex gap-2 items-center" style="margin-left:auto; flex-wrap:wrap; justify-content: flex-end;">
            <input type="text" name="search" class="form-control" placeholder="Search name..." value="{{ request('search') }}" style="width:160px" oninput="debounceSubmit()">
            
            <select name="status" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['Pending','Approved','Released','Rejected'] as $s)<option {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
            </select>
            
            <select name="barangay" class="form-control" style="width:130px" onchange="this.form.submit()">
                <option value="">All Barangay</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>

            <select name="assistance_type" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach(['Medical', 'Burial', 'Educational', 'Transportation', 'Food', 'Financial'] as $t)
                    <option {{ request('assistance_type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>

            <select name="amount_sort" class="form-control" style="width:130px" onchange="this.form.submit()">
                <option value="">Sort Amount</option>
                <option value="desc" {{ request('amount_sort') == 'desc' ? 'selected' : '' }}>Highest First</option>
                <option value="asc" {{ request('amount_sort') == 'asc' ? 'selected' : '' }}>Lowest First</option>
            </select>

            @if(request()->hasAny(['search', 'status', 'barangay', 'assistance_type', 'amount_sort']))
                <a href="{{ route('aics.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; height:38px; line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead><tr><th>#</th><th>Date</th><th>Client</th><th>Barangay</th><th>Latest Type</th><th>Amount</th><th>Status</th><th style="text-align:center;">Apps</th></tr></thead>
            <tbody>
            @forelse($records as $r)
                @php $count = $appCounts[$r->client_last_name . '|' . $r->client_first_name . '|' . $r->birthdate] ?? 1; @endphp
                <tr onclick="window.location='{{ route('aics.show', $r->aics_id) }}'" style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#ecfdf5'" onmouseout="this.style.background='transparent'">
                    <td>{{ $r->aics_id }}</td>
                    <td>{{ $r->date ? $r->date->format('M d, Y') : '—' }}</td>
                    <td><strong>{{ $r->client_full_name }}</strong></td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>{{ $r->assistance_type ?? '—' }}</td>
                    <td style="font-weight:600;color:#047857;">₱{{ number_format($r->amount ?? 0, 2) }}</td>
                    <td><span class="badge badge-{{ strtolower($r->status) }}">{{ $r->status }}</span></td>
                    <td style="text-align:center;">
                        @if($count > 1)
                            <span style="background:#ecfdf5;color:#047857;padding:4px 10px;border-radius:12px;font-weight:800;font-size:12px;border:1.5px solid #a7f3d0;">{{ $count }}</span>
                        @else
                            <span style="color:#94a3b8;font-size:12px;">1</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted" style="padding:24px">No records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>
@endsection

@push('scripts')
<script>
let timeout = null;
function debounceSubmit() {
    clearTimeout(timeout);
    timeout = setTimeout(function () {
        document.getElementById('filterForm').submit();
    }, 500);
}
</script>
@endpush
