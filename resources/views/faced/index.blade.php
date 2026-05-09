@extends('layouts.app')
@section('title', 'FACED Registry')

@section('page_title')
<div style="display:flex;justify-content:space-between;align-items:center;width:100%;">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 4px 10px rgba(79,70,229,.3);">
            <i class="fas fa-folder-open" style="font-size:20px;"></i>
        </div>
        <div>
            <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">FACED Registry</h2>
            <p style="margin:0;font-size:12.5px;color:#64748b;">Family Assessment for Community Empowerment & Development</p>
        </div>
    </div>
    <a href="{{ route('faced.create') }}" class="btn btn-primary" style="font-weight:bold;padding:10px 20px;background:linear-gradient(135deg,#4f46e5,#6366f1);border:none;box-shadow:0 4px 10px rgba(79,70,229,.3);border-radius:10px;">
        <i class="fas fa-plus" style="margin-right:6px;"></i> New Card
    </a>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Families</span>
        <form method="GET" id="filterForm" class="flex gap-2 items-center" style="margin-left:auto;flex-wrap:wrap;justify-content:flex-end;">
            <input type="text" name="search" class="form-control" placeholder="Search name..." value="{{ request('search') }}" style="width:180px" oninput="clearTimeout(window._dt);window._dt=setTimeout(()=>this.form.submit(),500)">
            <select name="barangay" class="form-control" style="width:160px" onchange="this.form.submit()">
                <option value="">All Barangays</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>
            @if(request()->hasAny(['search','barangay']))
                <a href="{{ route('faced.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:#fee2e2;background:#fef2f2;height:38px;line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Family Head</th>
                    <th>Barangay</th>
                    <th>Contact</th>
                    <th style="text-align:center;">Members</th>
                    <th style="text-align:center;">Programs</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($families as $f)
                @php
                    // Program badges — count linked records across modules
                    $badges = [];
                    if (isset($programCounts[$f->family_id])) {
                        $pc = $programCounts[$f->family_id];
                        if ($pc['aics'] > 0) $badges[] = ['AICS', '#0284c7', '#eff6ff'];
                        if ($pc['senior'] > 0) $badges[] = ['Senior', '#7c3aed', '#faf5ff'];
                        if ($pc['solo'] > 0) $badges[] = ['Solo', '#0f766e', '#ecfdf5'];
                        if ($pc['eccd'] > 0) $badges[] = ['ECCD', '#b45309', '#fffbeb'];
                        if ($pc['pwd'] > 0) $badges[] = ['PWD', '#be123c', '#fef2f2'];
                    }
                @endphp
                <tr onclick="window.location='{{ route('faced.show', $f->family_id) }}'" style="cursor:pointer;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td>{{ $f->family_id }}</td>
                    <td><strong>{{ $f->full_name }}</strong></td>
                    <td>{{ $f->barangay ?? '—' }}</td>
                    <td>{{ $f->contact_primary ?? '—' }}</td>
                    <td style="text-align:center;">
                        <span style="background:#eef2ff;color:#4f46e5;padding:3px 10px;border-radius:12px;font-weight:800;font-size:12px;">{{ $f->members_count }}</span>
                    </td>
                    <td style="text-align:center;">
                        @if(count($badges) > 0)
                            @foreach($badges as $b)
                                <span style="background:{{ $b[2] }};color:{{ $b[1] }};padding:2px 8px;border-radius:10px;font-size:10px;font-weight:700;margin-right:2px;">{{ $b[0] }}</span>
                            @endforeach
                        @else
                            <span style="color:#cbd5e1;font-size:11px;">—</span>
                        @endif
                    </td>
                    <td class="action-btns" onclick="event.stopPropagation()">
                        <a href="{{ route('faced.show', $f->family_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('faced.edit', $f->family_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted" style="padding:24px">No families found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination-wrapper">{{ $families->withQueryString()->links() }}</div>
@endsection
