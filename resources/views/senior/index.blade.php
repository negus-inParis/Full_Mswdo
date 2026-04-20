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
    
    <div class="flex items-center gap-3" style="background: #fffbeb; padding: 10px 24px; border-radius: 50px; border: 2px solid #fde68a; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 6px rgba(251, 191, 36, 0.15); margin-left: auto;">
        <div style="font-size: 13px; color: #b45309; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-bell"></i> Next Yearly Global Update:</div>
        @if(auth()->check() && auth()->user()->role === 'Admin')
            <form method="POST" action="{{ route('senior.overrideGlobalDate') }}" id="overrideGlobalForm" class="flex gap-2 items-center m-0 p-0" style="display: flex; align-items: center; gap: 8px; margin: 0;">
                @csrf
                <input type="date" name="next_update_date" id="globalNextUpdateDate" value="{{ $globalRenewalDate->format('Y-m-d') }}" class="form-control" style="width: 150px; padding: 4px 12px; font-size: 15px; font-weight: bold; color: #92400e; background: #fef3c7; border-color: #fcd34d; height: 38px; border-radius: 8px;">
                <button type="submit" class="btn btn-danger" title="Override Global Date" style="padding: 4px 20px; height: 38px; font-weight: bold; display: flex; align-items: center; gap: 6px; border-radius: 8px;"><i class="fas fa-exclamation-circle"></i> OVERRIDE</button>
            </form>
        @else
            <strong style="font-size: 20px; color: #b45309;">{{ $globalRenewalDate->format('m/d/Y') }}</strong>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

.search-dropdown { position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid var(--border); border-radius: var(--radius-sm); box-shadow: var(--shadow-lg); z-index: 100; max-height: 250px; overflow-y: auto; display: none; }
.search-dropdown-item { padding: 10px 14px; border-bottom: 1px solid var(--border); cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
.search-dropdown-item:hover { background: var(--main-bg); }
.search-dropdown-item:last-child { border-bottom: none; }
.search-dropdown-item strong { color: var(--text-primary); }
.search-dropdown-item small { color: var(--text-muted); font-size: 11px; }
.btn-giant { font-size: 16px; padding: 14px 28px; border-radius: var(--radius); width: 100%; justify-content: center; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 10px 15px -3px rgba(124,58,237,.3); background: linear-gradient(135deg, var(--senior), #6d28d9); transition: transform .3s, box-shadow .3s; }
.btn-giant:hover { transform: translateY(-3px); box-shadow: 0 15px 20px -3px rgba(124,58,237,.4); }
</style>
@endpush

@section('content')

<!-- GIANT REGISTRATION BUTTON -->
<div class="mb-6 mt-4">
    <a href="{{ route('senior.create') }}" class="btn btn-purple btn-giant">
        <i class="fas fa-user-plus" style="font-size: 20px; margin-right: 8px;"></i> Registration Form
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Registered Senior Citizen Catalog</span>
        <form method="GET" class="flex gap-2 items-center" style="margin-left:auto">
            <select name="sort" class="form-control" style="width:165px" onchange="this.form.submit()">
                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Recent Registered</option>
                <option value="age_asc" {{ request('sort') == 'age_asc' ? 'selected' : '' }}>Age (Youngest)</option>
                <option value="age_desc" {{ request('sort') == 'age_desc' ? 'selected' : '' }}>Age (Oldest)</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
            </select>
            <select name="barangay" class="form-control" style="width:160px" onchange="this.form.submit()">
                <option value="">All Barangays</option>
                @foreach($barangays as $b)
                    <option value="{{ $b }}" {{ request('barangay') == $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="width:145px" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option {{ request('status')=='ALIVE'?'selected':'' }}>ALIVE</option>
                <option {{ request('status')=='DECEASED'?'selected':'' }}>DECEASED</option>
                <option {{ request('status')=='MISSING'?'selected':'' }}>MISSING</option>
            </select>
            <div style="position: relative; width: 220px;">
                <input type="text" name="search" id="liveSearchInput" class="form-control" placeholder="Search name..." value="{{ request('search') }}" autocomplete="off">
                <div id="liveSearchDropdown" class="search-dropdown"></div>
            </div>
            <button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>OSCA ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Barangay</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                <tr>
                    <td>{{ $r->osca_id ?? '—' }}</td>
                    <td><strong>{{ $r->full_name }}</strong></td>
                    <td>{{ $r->age ?? '—' }}</td>
                    <td>{{ $r->barangay ?? '—' }}</td>
                    <td>
                        @php
                            $badgeColor = 'success';
                            if ($r->status === 'DECEASED') $badgeColor = 'secondary';
                            if ($r->status === 'MISSING') $badgeColor = 'warning';
                        @endphp
                        <span class="badge badge-{{ $badgeColor }}">{{ $r->status }}</span>
                    </td>
                    <td class="action-btns">
                        <a href="{{ route('senior.edit', $r->senior_id) }}" class="btn btn-outline btn-sm" title="View/Edit"><i class="fas fa-edit"></i> View/Edit</a>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('liveSearchInput');
    const dropdown = document.getElementById('liveSearchDropdown');
    let timeoutId;

    searchInput.addEventListener('input', function() {
        clearTimeout(timeoutId);
        const query = this.value.trim();
        
        if (query.length < 2) {
            dropdown.style.display = 'none';
            return;
        }

        timeoutId = setTimeout(() => {
            fetch(`{{ route('senior.searchApi') }}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    dropdown.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'search-dropdown-item';
                            div.innerHTML = `
                                <div>
                                    <strong>${item.last_name}, ${item.first_name}</strong>
                                    <div style="font-size: 11px; color: var(--text-muted);">${item.barangay || 'Unknown Barangay'}</div>
                                </div>
                                <span class="badge badge-primary badge-sm" style="font-size: 10px;">${item.age} yrs</span>
                            `;
                            div.onclick = () => {
                                window.location.href = `/senior/${item.senior_id}/edit`;
                            };
                            dropdown.appendChild(div);
                        });
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.innerHTML = '<div class="search-dropdown-item text-muted">No matches found</div>';
                        dropdown.style.display = 'block';
                    }
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const overrideForm = document.getElementById('overrideGlobalForm');
    if (overrideForm) {
        overrideForm.addEventListener('submit', function(e) {
            const dateInput = document.getElementById('globalNextUpdateDate').value;
            if (!dateInput) return;
            
            const selectedYear = new Date(dateInput).getFullYear();
            const currentYear = new Date().getFullYear();
            const minYear = Math.max(2026, currentYear);

            if (selectedYear < minYear) {
                e.preventDefault();
                // Future-proof text replacement
                document.getElementById('dynamicTrapYear').innerText = minYear;
                document.getElementById('monkeyTrapModal').style.display = 'flex';
            }
        });
    }
});
</script>
@endpush

<!-- CUTE EASTER EGG TRAP MODAL -->
<div id="monkeyTrapModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 16px; padding: 32px; max-width: 400px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); animation: bounceIn 0.5s;">
        <div style="font-size: 64px; margin-bottom: 16px;">🦧</div>
        <h3 style="font-size: 20px; font-weight: 800; color: #dc2626; margin-bottom: 12px; font-family: 'Sora', sans-serif;">Hold up, Boss! Are you really sure?</h3>
        <p style="font-size: 14.5px; color: var(--text-secondary); margin-bottom: 24px; line-height: 1.5;">
            The year you set is lower than <strong id="dynamicTrapYear">2026</strong>. We haven't invented a time machine yet! 🫏<br><br>
            That definitely won't work in the system. Please pick a valid future date!
        </p>
        <button type="button" onclick="document.getElementById('monkeyTrapModal').style.display='none'" class="btn btn-purple" style="width: 100%; font-weight: bold; font-size: 15px; padding: 10px;">Got it, my bad! 🍌</button>
    </div>
</div>
<style>
@keyframes bounceIn {
    0% { transform: scale(0.8); opacity: 0; }
    60% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(1); }
}
</style>

@endsection
