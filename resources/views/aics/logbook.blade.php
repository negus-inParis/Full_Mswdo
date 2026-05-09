@extends('layouts.app')
@section('title', 'AICS Logbook Report')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #10b981, #047857); color: #fff; box-shadow: 0 4px 6px rgba(16,185,129,.2);">
            <i class="fas fa-book" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">AICS Logbook Report</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Released Assistance Records</p>
        </div>
    </div>
    <a href="{{ route('aics.index') }}" class="btn btn-outline" style="font-weight: bold; padding: 10px 20px;"><i class="fas fa-arrow-left"></i> Back to AICS</a>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
</style>
@endpush

@section('content')

<div class="card mb-4" style="background: linear-gradient(to right, #10b981, #047857); color: white; border: none; border-radius: 12px;">
    <div class="card-body flex justify-between items-center" style="padding: 24px;">
        <div>
            <h3 style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; opacity: 0.9;">Total Cash Granted (Filtered)</h3>
            <div style="font-size: 32px; font-weight: 800;">₱{{ number_format($totalGranted, 2) }}</div>
        </div>
        <i class="fas fa-money-bill-wave" style="font-size: 48px; opacity: 0.2;"></i>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Approved & Released Records</span>
        <form method="GET" id="filterForm" class="flex gap-2 items-center" style="margin-left:auto; flex-wrap:wrap; justify-content: flex-end;">
            <input type="text" name="search" class="form-control" placeholder="Search name..." value="{{ request('search') }}" style="width:140px" oninput="debounceSubmit()">

            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" style="width:130px" onchange="this.form.submit()">
            <span style="font-size:12px; color:#64748b; font-weight:bold;">TO</span>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" style="width:130px" onchange="this.form.submit()">
            
            <select name="barangay" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Barangay</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>

            <select name="assistance_type" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach(['Medical', 'Burial', 'Educational', 'Transportation', 'Food', 'Financial'] as $t)
                    <option {{ request('assistance_type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>

            <select name="amount_sort" class="form-control" style="width:120px" onchange="this.form.submit()">
                <option value="">Sort Amount</option>
                <option value="desc" {{ request('amount_sort') == 'desc' ? 'selected' : '' }}>Highest First</option>
                <option value="asc" {{ request('amount_sort') == 'asc' ? 'selected' : '' }}>Lowest First</option>
            </select>

            @if(request()->hasAny(['search', 'start_date', 'end_date', 'barangay', 'assistance_type', 'amount_sort']))
                <a href="{{ route('aics.logbook') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; height:38px; line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Ref #</th>
                    <th>Date Granted</th>
                    <th>Client Name</th>
                    <th>Barangay</th>
                    <th>Type</th>
                    <th>Amount Granted</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                <tr>
                    <td>{{ $r->intake_reference_no ?? 'AICS-'.$r->aics_id }}</td>
                    <td>{{ $r->date_granted ? \Carbon\Carbon::parse($r->date_granted)->format('M d, Y') : '—' }}</td>
                    <td><strong>{{ $r->client_full_name }}</strong></td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>{{ $r->assistance_type ?? '—' }}</td>
                    <td style="font-weight: bold; color: #047857;">₱{{ number_format($r->amount ?? 0, 2) }}</td>
                    <td><span class="badge badge-{{ strtolower($r->status) }}">{{ $r->status }}</span></td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="{{ route('aics.process', $r->aics_id) }}" class="btn btn-sm" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:bold; text-decoration:none; margin-right:4px;"><i class="fas fa-eye"></i> View</a>
                        @if(strtolower(auth()->user()->role) === 'admin')
                        <button type="button" class="btn btn-sm" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; font-weight:bold;" onclick="openAmountEdit({{ $r->aics_id }}, {{ $r->amount ?? 0 }})"><i class="fas fa-edit"></i> Fix Amount</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted" style="padding:24px">No approved/released records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>

{{-- Admin Amount Edit Modal --}}
@if(strtolower(auth()->user()->role) === 'admin')
<div id="amountEditModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; width:100%; max-width:440px; border-radius:16px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="background:#fffbeb; padding:24px 28px 16px; border-bottom:1px solid #fde68a;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
                <div style="width:40px; height:40px; border-radius:50%; background:#fef3c7; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-edit" style="font-size:16px; color:#92400e;"></i>
                </div>
                <h3 style="margin:0; font-size:18px; font-weight:800; color:#78350f;">Override Released Amount</h3>
            </div>
            <p style="margin:0; font-size:13px; color:#92400e;">Admin-only: Correct the released amount for this record.</p>
        </div>
        <form id="amountEditForm" method="POST" style="padding:24px 28px;">
            @csrf
            @method('PUT')
            <div style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:6px;">Corrected Amount (₱)</div>
                <input type="number" step="0.01" name="amount" id="editAmountInput" class="form-control" style="font-size:18px; font-weight:bold; color:#047857; padding:12px;" required>
            </div>
            <div style="display:flex; gap:12px; justify-content:flex-end;">
                <button type="button" class="btn btn-outline" style="padding:10px 24px; font-weight:bold;" onclick="document.getElementById('amountEditModal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding:10px 24px; font-weight:bold; background:#d97706; border-color:#d97706;"><i class="fas fa-save"></i> Save Correction</button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
let timeout = null;
function debounceSubmit() {
    clearTimeout(timeout);
    timeout = setTimeout(function () {
        document.getElementById('filterForm').submit();
    }, 500);
}

function openAmountEdit(id, currentAmount) {
    document.getElementById('editAmountInput').value = currentAmount;
    document.getElementById('amountEditForm').action = '/aics/' + id + '/fix-amount';
    document.getElementById('amountEditModal').style.display = 'flex';
}
</script>
@endpush
@endsection
