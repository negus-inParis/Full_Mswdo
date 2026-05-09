@extends('layouts.app')
@section('title', 'Solo Parents')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div class="page-header-icon" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, #ec4899, #be185d); color: #fff; box-shadow: 0 4px 6px rgba(236,72,153,.2);">
            <i class="fas fa-user-friends" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">Solo Parent Registry</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Manage Solo Parent Records & Applications</p>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('solo-parent.create') }}" class="btn btn-primary" style="font-weight: bold; padding: 12px 24px; background: #be185d; border-color: #be185d; box-shadow: 0 4px 6px rgba(190,24,93,.3);">
            <i class="fas fa-file-signature" style="margin-right: 6px;"></i> Application Form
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
            <input type="text" name="search" class="form-control" placeholder="Name or Case #..." value="{{ request('search') }}" style="width:160px" oninput="debounceSubmit()">
            
            <select name="spd_status" class="form-control" style="width:140px" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['NEW', 'APPROVED', 'RENEWAL', 'DISAPPROVED'] as $s)
                    <option value="{{ $s }}" {{ request('spd_status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            
            <select name="barangay" class="form-control" style="width:130px" onchange="this.form.submit()">
                <option value="">All Barangay</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>

            <select name="sort" class="form-control" style="width:140px" onchange="this.form.submit()">
                <option value="">Sort By</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                <option value="dob_desc" {{ request('sort') == 'dob_desc' ? 'selected' : '' }}>Age (Youngest)</option>
                <option value="dob_asc" {{ request('sort') == 'dob_asc' ? 'selected' : '' }}>Age (Oldest)</option>
            </select>

            @if(request()->hasAny(['search', 'spd_status', 'barangay', 'sort']))
                <a href="{{ route('solo-parent.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; height:38px; line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Case #</th>
                    <th>Full Name</th>
                    <th>Barangay</th>
                    <th>Age</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                @php
                    $hoverColor = '#fdf2f8'; // Pink default
                    $textColor = '#be185d';
                    if(strtolower($r->sex) == 'male') { $hoverColor = '#eff6ff'; $textColor = '#1d4ed8'; }
                    elseif(strtolower($r->sex) == 'others') { $hoverColor = '#f8fafc'; $textColor = '#0f172a'; }
                @endphp
                <tr style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='{{ $hoverColor }}'" onmouseout="this.style.background='transparent'" onclick="window.location='{{ route('solo-parent.show', $r->solo_id) }}'">
                    <td style="font-weight: bold; color: {{ $textColor }};">{{ $r->case_number ?? '—' }}</td>
                    <td><strong>{{ $r->full_name }}</strong></td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>{{ $r->age ?? '—' }}</td>
                    <td>
                        @php
                            $color = match($r->spd_status) {
                                'APPROVED' => 'success',
                                'NEW' => 'primary',
                                'RENEWAL' => 'info',
                                'DISAPPROVED' => 'danger',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge badge-{{ $color }}">{{ $r->spd_status ?? 'NEW' }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted" style="padding:24px">No records found.</td></tr>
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
