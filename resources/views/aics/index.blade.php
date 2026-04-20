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
        <form method="GET" class="flex gap-2 items-center" style="margin-left:auto">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="width:180px">
            <select name="status" class="form-control" style="width:140px">
                <option value="">All Status</option>
                @foreach(['Pending','Approved','Released','Rejected'] as $s)<option {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
            </select>
            <button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead><tr><th>#</th><th>Date</th><th>Client</th><th>Barangay</th><th>Type</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($records as $r)
                <tr onclick="window.location='{{ route('aics.show', $r->aics_id) }}'" style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <td>{{ $r->aics_id }}</td>
                    <td>{{ $r->date ? $r->date->format('M d, Y') : '—' }}</td>
                    <td><strong>{{ $r->client_full_name }}</strong></td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>{{ $r->assistance_type ?? '—' }}</td>
                    <td>₱{{ number_format($r->amount ?? 0, 2) }}</td>
                    <td><span class="badge badge-{{ strtolower($r->status) }}">{{ $r->status }}</span></td>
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
