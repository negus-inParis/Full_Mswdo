@extends('layouts.app')
@section('title', 'ECCD Registry')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div class="page-header-icon" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #f97316, #ea580c); color: #fff; box-shadow: 0 4px 6px rgba(249,115,22,.2);">
            <i class="fas fa-cube" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">ECCD Registry</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Early Childhood Care & Development</p>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('eccd.create') }}" class="btn btn-primary" style="font-weight: bold; padding: 12px 24px; background: #ea580c; border-color: #ea580c; box-shadow: 0 4px 6px rgba(234,88,12,.3);">
            <i class="fas fa-plus" style="margin-right: 6px;"></i> Registration Form
        </a>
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
            <input type="text" name="search" class="form-control" placeholder="Search child name..." value="{{ request('search') }}" style="width:180px" oninput="debounceSubmit()">
            
            <select name="barangay" class="form-control" style="width:140px" onchange="this.form.submit()">
                <option value="">All Barangay</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>

            <select name="sort" class="form-control" style="width:140px" onchange="this.form.submit()">
                <option value="">Sort By</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                <option value="age_asc" {{ request('sort') == 'age_asc' ? 'selected' : '' }}>Age (Youngest)</option>
                <option value="age_desc" {{ request('sort') == 'age_desc' ? 'selected' : '' }}>Age (Oldest)</option>
                <option value="reg_yes" {{ request('sort') == 'reg_yes' ? 'selected' : '' }}>Registered First</option>
                <option value="reg_no" {{ request('sort') == 'reg_no' ? 'selected' : '' }}>Unregistered First</option>
            </select>

            @if(request()->hasAny(['search', 'barangay', 'sort']))
                <a href="{{ route('eccd.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; height:38px; line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Child Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Barangay</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                @php
                    $hoverColor = '#fff7ed'; // Orange default
                    $textColor = '#ea580c';
                    if(strtolower($r->child_sex) == 'male') { $hoverColor = '#eff6ff'; $textColor = '#1d4ed8'; }
                    elseif(strtolower($r->child_sex) == 'female') { $hoverColor = '#fdf2f8'; $textColor = '#be185d'; }
                @endphp
                <tr style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='{{ $hoverColor }}'" onmouseout="this.style.background='transparent'" onclick="window.location='{{ route('eccd.show', $r->eccd_id) }}'">
                    <td style="font-weight: bold; color: {{ $textColor }};">{{ $r->eccd_id }}</td>
                    <td><strong>{{ $r->child_last_name }}, {{ $r->child_first_name }}{{ $r->child_middle_name ? ' ' . substr($r->child_middle_name, 0, 1) . '.' : '' }}</strong></td>
                    <td>{{ $r->child_age ?? '—' }}</td>
                    <td>{{ $r->child_sex ?? '—' }}</td>
                    <td>{{ $r->child_barangay ?? '—' }}</td>
                    <td>
                        @if($r->is_registered)
                            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-weight:700;font-size:13px;background:#dcfce7;color:#15803d;border:1.5px solid #bbf7d0;"><i class="fas fa-check-circle"></i> Yes</span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-weight:700;font-size:13px;background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;"><i class="fas fa-times-circle"></i> No</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:24px">No records found.</td></tr>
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
