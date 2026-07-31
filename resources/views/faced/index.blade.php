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

.clickable-row {
    cursor: pointer;
    transition: all 0.2s ease;
}
.clickable-row:hover {
    background-color: rgba(79, 70, 229, 0.05) !important;
}
.family-id-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 3px 8px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    font-family: 'Sora', sans-serif;
    border: 1px solid #e2e8f0;
}
.clickable-row:hover .family-id-badge {
    background: #e0e7ff;
    color: #4f46e5;
    border-color: #c7d2fe;
}
.income-text {
    font-weight: 600;
    color: #0f766e;
    font-family: 'Sora', sans-serif;
}
</style>
@endpush

@section('content')
<div id="listViewContainer">
    <div class="card">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <span class="card-title" style="margin:0; font-family:'Sora',sans-serif; font-weight:700;">All Families</span>
            <form method="GET" id="filterForm" style="margin-left:auto; display:flex; gap:10px; align-items:center; flex-wrap:wrap; justify-content:flex-end;">
                <div style="position:relative; width:200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search ID or name..." value="{{ request('search') }}" style="padding-left:32px;" oninput="clearTimeout(window._dt);window._dt=setTimeout(()=>this.form.submit(),500)">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:13px; pointer-events:none;"></i>
                </div>
                <div style="position:relative; width:160px;">
                    <select name="barangay" class="form-control" onchange="this.form.submit()">
                        <option value="">All Barangays</option>
                        @include('partials.barangay_options', ['selected' => request('barangay')])
                    </select>
                </div>
                <div style="position:relative; width:200px;">
                    <select name="sort" class="form-control" onchange="this.form.submit()">
                        <option value="id_asc" {{ request('sort') == 'id_asc' ? 'selected' : '' }}>ID: Least to Greatest</option>
                        <option value="id_desc" {{ request('sort') == 'id_desc' ? 'selected' : '' }}>ID: Greatest to Least</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
                        <option value="barangay_asc" {{ request('sort') == 'barangay_asc' ? 'selected' : '' }}>Barangay: A-Z</option>
                        <option value="barangay_desc" {{ request('sort') == 'barangay_desc' ? 'selected' : '' }}>Barangay: Z-A</option>
                        <option value="members_asc" {{ request('sort') == 'members_asc' ? 'selected' : '' }}>Members: Least to Greatest</option>
                        <option value="members_desc" {{ request('sort') == 'members_desc' ? 'selected' : '' }}>Members: Greatest to Least</option>
                        <option value="income_asc" {{ request('sort') == 'income_asc' ? 'selected' : '' }}>Income: Least to Greatest</option>
                        <option value="income_desc" {{ request('sort') == 'income_desc' ? 'selected' : '' }}>Income: Greatest to Least</option>
                    </select>
                </div>
                @if(request()->filled('search') || request()->filled('barangay') || (request()->filled('sort') && request('sort') !== 'id_asc'))
                    <a href="{{ route('faced.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; display:flex; align-items:center; justify-content:center; height:38px;">
                        <i class="fas fa-undo" style="font-size:12px; margin-right:4px;"></i> Clear
                    </a>
                @endif
            </form>
        </div>
        <div class="table-wrapper">
            <table style="width:100%;">
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th>Family Head</th>
                        <th>Barangay</th>
                        <th>Monthly Income</th>
                        <th>Contact</th>
                        <th style="text-align:center;">Members</th>
                        <th style="text-align:center;">Programs</th>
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
                    <tr class="clickable-row" onclick="window.location='{{ route('faced.show', $f->family_id) }}'">
                        <td>
                            <span class="family-id-badge">#{{ $f->family_id }}</span>
                        </td>
                        <td>
                            <div style="font-weight:700; color:var(--text-primary);">
                                {{ $f->full_name }}{{ $f->name_extension ? ' ' . $f->name_extension : '' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--text-secondary);">
                                {{ $f->barangay ?? '—' }}
                            </div>
                        </td>
                        <td>
                            @if($f->monthly_income !== null && $f->monthly_income > 0)
                                <span class="income-text">₱{{ number_format($f->monthly_income, 2) }}</span>
                            @else
                                <span style="color:#cbd5e1;">—</span>
                            @endif
                        </td>
                        <td>
                            <span style="color:var(--text-secondary); font-weight: 500;">
                                {{ $f->contact_primary ?? '—' }}
                            </span>
                        </td>
                        <td style="text-align:center;">
                            <span style="background:#eef2ff;color:#4f46e5;padding:4px 12px;border-radius:12px;font-weight:800;font-size:12px;display:inline-block;min-width:32px;">
                                {{ $f->members_count }}
                            </span>
                        </td>
                        <td style="text-align:center;">
                            @if(count($badges) > 0)
                                @foreach($badges as $b)
                                    <span style="background:{{ $b[2] }};color:{{ $b[1] }};padding:3px 8px;border-radius:8px;font-size:10px;font-weight:700;margin-right:2px;display:inline-block;border:1px solid color-mix(in srgb, {{ $b[1] }} 20%, transparent);">
                                        {{ $b[0] }}
                                    </span>
                                @endforeach
                            @else
                                <span style="color:#cbd5e1;font-size:11px;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted" style="padding:40px; text-align:center;">No families found in the registry.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div id="infiniteScrollLoader" style="display:none; text-align:center; padding:20px; font-weight:600; color:var(--text-secondary); font-family:'Sora',sans-serif;">
        <i class="fas fa-spinner fa-spin" style="margin-right:8px; color:#6366f1; font-size:18px;"></i> Loading more records...
    </div>
    <div class="pagination-wrapper" style="display:none;">{{ $families->withQueryString()->links() }}</div>
</div>



@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let loading = false;
    let paginationWrapper = document.querySelector('.pagination-wrapper');

    window.addEventListener('scroll', function() {
        // Only trigger infinite scroll if list view is visible
        if (document.getElementById('listViewContainer').style.display === 'none') return;
        if (loading) return;

        let nextLink = document.querySelector('.pagination-wrapper a[rel="next"]');
        if (!nextLink) return;

        if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight - 150) {
            loadMore(nextLink.href);
        }
    });

    function loadMore(url) {
        loading = true;
        let loader = document.getElementById('infiniteScrollLoader');
        if (loader) loader.style.display = 'block';

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            let parser = new DOMParser();
            let doc = parser.parseFromString(html, 'text/html');
            
            let newRows = doc.querySelectorAll('tbody tr');
            let tbody = document.querySelector('tbody');
            if (tbody && newRows.length > 0) {
                let firstRow = tbody.querySelector('tr');
                if (firstRow && firstRow.querySelector('td[colspan="7"]')) {
                    tbody.innerHTML = '';
                }
                
                newRows.forEach(row => {
                    if (!row.querySelector('td[colspan="7"]')) {
                        tbody.appendChild(row);
                    }
                });
            }

            let newPagination = doc.querySelector('.pagination-wrapper');
            if (newPagination && paginationWrapper) {
                paginationWrapper.innerHTML = newPagination.innerHTML;
            } else if (paginationWrapper) {
                paginationWrapper.innerHTML = '';
            }

            loading = false;
            if (loader) loader.style.display = 'none';
        })
        .catch(error => {
            console.error('Failed to load more records:', error);
            loading = false;
            if (loader) loader.style.display = 'none';
        });
    }
});


</script>
@endpush
@endsection
