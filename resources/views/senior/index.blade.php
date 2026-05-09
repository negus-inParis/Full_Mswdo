@extends('layouts.app')
@section('title', 'Senior Citizens')

@section('page_title')
<div class="flex justify-between items-center w-full" style="width: 100%; display: flex; justify-content: space-between; align-items: center;">
    <div class="flex items-center gap-4" style="display: flex; align-items: center; gap: 16px;">
        <div class="page-header-icon senior" style="width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(135deg, var(--senior), #5b21b6); color: #fff; box-shadow: 0 4px 6px rgba(124,58,237,.2);">
            <i class="fas fa-id-badge" style="font-size: 24px;"></i>
        </div>
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px;">Senior Citizen Registry</h2>
            <p style="margin: 0; font-size: 14px; font-weight: 600; color: var(--text-secondary); opacity: 0.8;">Office of Senior Citizens Affairs (OSCA)</p>
        </div>
    </div>
    <div class="flex gap-2" style="display: flex; gap: 10px;">
        <a href="{{ route('senior.trash') }}" class="btn btn-outline" style="font-weight: bold; padding: 12px 20px; color: #dc2626; border-color: #fecaca; background: #fef2f2; position: relative;" title="View Trash">
            <i class="fas fa-trash-alt" style="margin-right: 6px;"></i> Trash
            @if($trashCount > 0)
                <span style="position: absolute; top: -6px; right: -6px; background: #dc2626; color: #fff; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">{{ $trashCount }}</span>
            @endif
        </a>
        <button type="button" onclick="document.getElementById('appTypeModal').classList.add('show')" class="btn btn-primary" style="font-weight: bold; padding: 12px 24px; background: linear-gradient(135deg, var(--senior), #5b21b6); border-color: #5b21b6; box-shadow: 0 4px 6px rgba(124,58,237,.3);">
            <i class="fas fa-file-signature" style="margin-right: 6px;"></i> Application Form
        </button>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

/* Application Type Modal */
.app-type-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.app-type-overlay.show { opacity: 1; pointer-events: auto; }
.app-type-box { background: #fff; border-radius: 20px; padding: 40px; max-width: 520px; width: 90%; box-shadow: 0 25px 60px rgba(0,0,0,.2); transform: scale(.9); transition: transform .3s ease; position: relative; }
.app-type-overlay.show .app-type-box { transform: scale(1); }
.app-type-box .close-btn { position: absolute; top: 16px; right: 16px; width: 36px; height: 36px; border-radius: 50%; border: 2px solid #e2e8f0; background: #f8fafc; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748b; transition: all .2s; }
.app-type-box .close-btn:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }
.app-type-box h3 { text-align: center; font-size: 22px; font-weight: 800; margin: 0 0 8px; color: #1e293b; }
.app-type-box p { text-align: center; font-size: 14px; color: #64748b; margin: 0 0 28px; }
.app-type-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.app-type-card { border: 2.5px solid #e2e8f0; border-radius: 14px; padding: 28px 20px; text-align: center; cursor: pointer; transition: all .25s ease; background: #fff; text-decoration: none; }
.app-type-card:hover { border-color: #7c3aed; background: #f5f3ff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(124,58,237,.15); }
.app-type-card .icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 24px; }
.app-type-card.new .icon { background: linear-gradient(135deg, #7c3aed, #5b21b6); color: #fff; }
.app-type-card.update .icon { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
.app-type-card h4 { margin: 0 0 6px; font-size: 16px; font-weight: 800; color: #1e293b; }
.app-type-card span { font-size: 12px; color: #64748b; line-height: 1.4; }
</style>
@endpush

@section('content')

<!-- Application Type Modal -->
<div class="app-type-overlay" id="appTypeModal">
    <div class="app-type-box">
        <button class="close-btn" onclick="closeAppModal()" title="Close"><i class="fas fa-times"></i></button>

        <!-- Step 1: Choose Type -->
        <div id="stepChoose">
            <h3><i class="fas fa-clipboard-list" style="color: #7c3aed; margin-right: 8px;"></i> Application Type</h3>
            <p>Please select the type of application to proceed.</p>
            <div class="app-type-cards">
                <a href="{{ route('senior.create') }}?type=new" class="app-type-card new">
                    <div class="icon"><i class="fas fa-user-plus"></i></div>
                    <h4>New Application</h4>
                    <span>Register a new senior citizen</span>
                </a>
                <div class="app-type-card update" onclick="showUpdateSearch()">
                    <div class="icon"><i class="fas fa-sync-alt"></i></div>
                    <h4>Update Application</h4>
                    <span>Update an existing record</span>
                </div>
            </div>
        </div>

        <!-- Step 2: Update Search -->
        <div id="stepUpdate" style="display:none;">
            <h3><i class="fas fa-sync-alt" style="color: #f59e0b; margin-right: 8px;"></i> Select Record to Update</h3>
            <p>Search by name or OSCA ID to find the record.</p>
            <div style="position:relative; margin-bottom:16px;">
                <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8;"></i>
                <input type="text" id="updateSearch" class="form-control" placeholder="Search by name or OSCA ID..." style="padding-left:40px; border:2px solid #e2e8f0; border-radius:10px; font-size:14px;" oninput="searchUpdateRecords(this.value)" autocomplete="off">
            </div>
            <div id="updateResults" style="max-height:280px; overflow-y:auto; border:2px solid #e2e8f0; border-radius:10px;">
                <div style="padding:20px; text-align:center; color:#94a3b8; font-size:13px;">Type a name or OSCA ID to search existing records...</div>
            </div>
            <button onclick="backToChoose()" style="margin-top:14px; padding:8px 20px; border-radius:8px; border:2px solid #e2e8f0; background:#f8fafc; font-weight:600; font-size:13px; cursor:pointer; color:#475569;">
                <i class="fas fa-arrow-left" style="margin-right:6px;"></i> Back
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Records</span>
        <form method="GET" id="filterForm" class="flex gap-2 items-center" style="margin-left:auto; flex-wrap:wrap; justify-content: flex-end;">
            <input type="text" name="search" class="form-control" placeholder="Search name or OSCA ID..." value="{{ request('search') }}" style="width:200px" oninput="debounceSubmit()">

            <select name="barangay" class="form-control" style="width:140px" onchange="this.form.submit()">
                <option value="">All Barangay</option>
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>

            <select name="sort" class="form-control" style="width:160px" onchange="this.form.submit()">
                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Recent Registered</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                <option value="age_asc" {{ request('sort') == 'age_asc' ? 'selected' : '' }}>Age (Youngest)</option>
                <option value="age_desc" {{ request('sort') == 'age_desc' ? 'selected' : '' }}>Age (Oldest)</option>
            </select>

            @if(request()->hasAny(['search', 'barangay', 'sort']))
                <a href="{{ route('senior.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444; border-color:#fee2e2; background:#fef2f2; height:38px; line-height:24px;">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>OSCA ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Barangay</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                @php
                    $hoverColor = '#f5f3ff';
                    $textColor = '#7c3aed';
                    if(strtolower($r->sex ?? '') == 'male') { $hoverColor = '#eff6ff'; $textColor = '#1d4ed8'; }
                    elseif(strtolower($r->sex ?? '') == 'female') { $hoverColor = '#fdf2f8'; $textColor = '#be185d'; }
                @endphp
                <tr style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='{{ $hoverColor }}'" onmouseout="this.style.background='transparent'" onclick="window.location='{{ route('senior.show', $r->senior_id) }}'">
                    <td style="font-weight: bold; color: {{ $textColor }};">{{ $r->senior_id }}</td>
                    <td style="font-family: monospace; font-weight: 600; color: #475569;">{{ $r->osca_id ?? '—' }}</td>
                    <td><strong>{{ $r->last_name }}, {{ $r->first_name }}{{ $r->middle_name ? ' ' . substr($r->middle_name, 0, 1) . '.' : '' }}</strong></td>
                    <td>{{ $r->age ?? '—' }}</td>
                    <td>{{ $r->sex ?? '—' }}</td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>
                        @php
                            $badgeColor = 'success';
                            if ($r->status === 'DECEASED') $badgeColor = 'secondary';
                            if ($r->status === 'MISSING') $badgeColor = 'warning';
                        @endphp
                        <span class="badge badge-{{ $badgeColor }}">{{ $r->status }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted" style="padding:24px">No records found.</td></tr>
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

// === Application Type Modal ===
function closeAppModal() {
    document.getElementById('appTypeModal').classList.remove('show');
    setTimeout(function() {
        document.getElementById('stepChoose').style.display = 'block';
        document.getElementById('stepUpdate').style.display = 'none';
        document.getElementById('updateSearch').value = '';
        document.getElementById('updateResults').innerHTML = '<div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;">Type a name or OSCA ID to search existing records...</div>';
    }, 300);
}

function showUpdateSearch() {
    document.getElementById('stepChoose').style.display = 'none';
    document.getElementById('stepUpdate').style.display = 'block';
    setTimeout(function() { document.getElementById('updateSearch').focus(); }, 100);
}

function backToChoose() {
    document.getElementById('stepUpdate').style.display = 'none';
    document.getElementById('stepChoose').style.display = 'block';
    document.getElementById('updateSearch').value = '';
}

// Search records for update application
let searchTimeout = null;
function searchUpdateRecords(query) {
    clearTimeout(searchTimeout);
    var resultsDiv = document.getElementById('updateResults');

    if (query.trim().length < 2) {
        resultsDiv.innerHTML = '<div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;">Type at least 2 characters to search...</div>';
        return;
    }

    resultsDiv.innerHTML = '<div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;"><i class="fas fa-spinner fa-spin"></i> Searching...</div>';

    searchTimeout = setTimeout(function() {
        fetch('{{ route("senior.searchApi") }}?q=' + encodeURIComponent(query))
            .then(r => r.json())
            .then(data => {
                if (data.length === 0) {
                    resultsDiv.innerHTML = '<div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;">No records found for "' + query + '"</div>';
                    return;
                }
                let html = '';
                data.forEach(function(r) {
                    var editUrl = '{{ route("senior.edit", 0) }}'.replace('/0/', '/' + r.senior_id + '/').replace(/\/0$/, '/' + r.senior_id);
                    html += '<div onclick="window.location=\'' + editUrl + '\'" style="padding:12px 16px;border-bottom:1px solid #f1f5f9;cursor:pointer;display:flex;align-items:center;gap:12px;transition:background .15s;" onmouseover="this.style.background=\'#f5f3ff\'" onmouseout="this.style.background=\'#fff\'">';
                    html += '<div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#7c3aed,#5b21b6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">' + (r.first_name ? r.first_name[0] : '') + (r.last_name ? r.last_name[0] : '') + '</div>';
                    html += '<div style="flex:1;min-width:0;">';
                    html += '<div style="font-weight:700;font-size:14px;color:#1e293b;">' + r.last_name + ', ' + r.first_name + (r.middle_name ? ' ' + r.middle_name[0] + '.' : '') + '</div>';
                    html += '<div style="font-size:12px;color:#64748b;">' + (r.osca_id || '—') + ' · ' + (r.barangay || '—') + ' · Age: ' + (r.age || '—') + '</div>';
                    html += '</div>';
                    html += '<i class="fas fa-chevron-right" style="color:#cbd5e1;font-size:12px;"></i>';
                    html += '</div>';
                });
                resultsDiv.innerHTML = html;
            })
            .catch(function() {
                resultsDiv.innerHTML = '<div style="padding:20px;text-align:center;color:#ef4444;font-size:13px;">Error searching records</div>';
            });
    }, 350);
}

// Close modal on overlay click
document.getElementById('appTypeModal').addEventListener('click', function(e) {
    if (e.target === this) closeAppModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAppModal();
});
</script>
@endpush
