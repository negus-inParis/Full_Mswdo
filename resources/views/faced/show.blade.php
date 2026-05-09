@extends('layouts.app')
@section('title', $family->full_name . ' — Family Profile')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('faced.index') }}" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#f1f5f9;color:#64748b;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 4px 10px rgba(79,70,229,.3);">
        <i class="fas fa-users" style="font-size:20px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">{{ $family->full_name }}</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;">Family Profile — ID #{{ $family->family_id }}</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}

/* Family overview banner */
.fam-banner {
    background:linear-gradient(120deg,#eef2ff,#dbeafe); border-radius:16px;
    padding:24px 28px; margin-bottom:20px; border:1px solid #c7d2fe;
    display:flex; align-items:center; gap:20px;
}
.fam-avatar {
    width:72px;height:72px;border-radius:16px;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;font-size:28px;font-weight:900;
    box-shadow:0 6px 18px rgba(79,70,229,.3); flex-shrink:0;
}
.fam-info h2 { margin:0;font-size:22px;font-weight:900;color:#1e1b4b; }
.fam-info p { margin:4px 0 0;font-size:13px;color:#4338ca;opacity:.85; }
.fam-tags { display:flex;gap:8px;margin-top:8px;flex-wrap:wrap; }
.fam-tag {
    padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;
    display:inline-flex;align-items:center;gap:4px;
}
.fam-actions { margin-left:auto;display:flex;gap:8px; }

/* Program tag colors */
.tag-aics { background:#eff6ff;color:#0284c7; }
.tag-senior { background:#faf5ff;color:#7c3aed; }
.tag-solo { background:#ecfdf5;color:#0f766e; }
.tag-eccd { background:#fffbeb;color:#b45309; }
.tag-pwd { background:#fef2f2;color:#be123c; }
.tag-4ps { background:#f0fdf4;color:#15803d; }

/* Section cards */
.section-card {
    background:#fff;border-radius:16px;border:1px solid #e2e8f0;margin-bottom:20px;overflow:hidden;
}
.section-head {
    padding:16px 22px;border-bottom:1px solid #f1f5f9;display:flex;
    justify-content:space-between;align-items:center;
}
.section-title { font-size:15px;font-weight:800;color:#0f172a; }
.section-body { padding:20px 22px; }

/* Detail grid */
.detail-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:16px; }
.detail-item label { display:block;font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;font-weight:700;margin-bottom:3px; }
.detail-item .value { font-size:14px;color:#0f172a;font-weight:600; }
@media(max-width:900px){ .detail-grid{grid-template-columns:repeat(2,1fr);} }

/* Member cards */
.member-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:12px; }
.member-card {
    background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;
    display:flex;gap:14px;align-items:flex-start;transition:all .2s;
}
.member-card:hover { background:#eef2ff;border-color:#c7d2fe; }
.member-avatar {
    width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;
    background:#e0e7ff;color:#4f46e5;font-weight:800;font-size:14px;flex-shrink:0;
}
.member-name { font-size:14px;font-weight:700;color:#0f172a; }
.member-meta { font-size:12px;color:#64748b;margin-top:2px; }
.member-tags { display:flex;gap:4px;margin-top:6px;flex-wrap:wrap; }
.member-tags .mt { padding:2px 8px;border-radius:8px;font-size:9px;font-weight:700; }
@media(max-width:768px){ .member-grid{grid-template-columns:1fr;} }

/* Assistance table */
.assist-table { width:100%;border-collapse:collapse; }
.assist-table th { padding:10px 14px;font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;background:#f8fafc;font-weight:700;text-align:left; }
.assist-table td { padding:12px 14px;font-size:13px;border-top:1px solid #f1f5f9;color:#334155; }
.assist-table tbody tr:hover { background:#f8fafc; }
</style>
@endpush

@section('content')

{{-- ── FAMILY OVERVIEW BANNER ── --}}
<div class="fam-banner">
    <div class="fam-avatar">{{ strtoupper(substr($family->first_name, 0, 1)) }}{{ strtoupper(substr($family->last_name, 0, 1)) }}</div>
    <div class="fam-info">
        <h2>{{ $family->full_name }}</h2>
        <p><i class="fas fa-map-marker-alt" style="margin-right:4px;"></i>{{ $family->barangay ?? 'No barangay' }}{{ $family->purok ? ', Purok ' . $family->purok : '' }} &bull; {{ $family->contact_primary ?? 'No contact' }}</p>
        <div class="fam-tags">
            @if($family->aics->count() > 0)<span class="fam-tag tag-aics"><i class="fas fa-hand-holding-medical"></i> AICS ({{ $family->aics->count() }})</span>@endif
            @if($family->seniors->count() > 0)<span class="fam-tag tag-senior"><i class="fas fa-id-badge"></i> Senior ({{ $family->seniors->count() }})</span>@endif
            @if($family->soloParents->count() > 0)<span class="fam-tag tag-solo"><i class="fas fa-user-friends"></i> Solo Parent ({{ $family->soloParents->count() }})</span>@endif
            @if($family->eccd->count() > 0)<span class="fam-tag tag-eccd"><i class="fas fa-baby"></i> ECCD ({{ $family->eccd->count() }})</span>@endif
            @if($family->pwd->count() > 0)<span class="fam-tag tag-pwd"><i class="fas fa-wheelchair"></i> PWD ({{ $family->pwd->count() }})</span>@endif
            @if($family->fourps_no)<span class="fam-tag tag-4ps"><i class="fas fa-check-circle"></i> 4Ps</span>@endif
        </div>
    </div>
    <div class="fam-actions">
        <a href="{{ route('faced.edit', $family->family_id) }}" class="btn btn-outline btn-sm" style="height:36px;padding:0 14px;display:flex;align-items:center;gap:6px;font-weight:700;">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

{{-- ── PERSONAL INFORMATION ── --}}
<div class="section-card">
    <div class="section-head">
        <span class="section-title"><i class="fas fa-user" style="color:#6366f1;margin-right:8px;"></i>Family Head Information</span>
    </div>
    <div class="section-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Full Name</label><div class="value">{{ $family->full_name }}</div></div>
            <div class="detail-item"><label>Birthdate</label><div class="value">{{ $family->birthdate ? $family->birthdate->format('M d, Y') : '—' }}</div></div>
            <div class="detail-item"><label>Age</label><div class="value">{{ $family->age ?? '—' }} years old</div></div>
            <div class="detail-item"><label>Sex</label><div class="value">{{ $family->sex ?? '—' }}</div></div>
            <div class="detail-item"><label>Civil Status</label><div class="value">{{ $family->civil_status ?? '—' }}</div></div>
            <div class="detail-item"><label>Religion</label><div class="value">{{ $family->religion ?? '—' }}</div></div>
            <div class="detail-item"><label>Education</label><div class="value">{{ $family->education ?? '—' }}</div></div>
            <div class="detail-item"><label>Occupation</label><div class="value">{{ $family->occupation ?? '—' }}</div></div>
            <div class="detail-item"><label>Monthly Income</label><div class="value">₱{{ number_format($family->monthly_income ?? 0, 2) }}</div></div>
            <div class="detail-item"><label>ID Type</label><div class="value">{{ $family->id_type ?? '—' }}</div></div>
            <div class="detail-item"><label>ID Number</label><div class="value">{{ $family->id_number ?? '—' }}</div></div>
            <div class="detail-item"><label>PhilHealth No.</label><div class="value">{{ $family->philhealth_no ?? '—' }}</div></div>
            <div class="detail-item"><label>4Ps No.</label><div class="value">{{ $family->fourps_no ?? '—' }}</div></div>
            <div class="detail-item"><label>Primary Contact</label><div class="value">{{ $family->contact_primary ?? '—' }}</div></div>
            <div class="detail-item"><label>Secondary Contact</label><div class="value">{{ $family->contact_secondary ?? '—' }}</div></div>
            <div class="detail-item"><label>Address</label><div class="value">{{ $family->address ?? '—' }}</div></div>
        </div>
        @if($family->remarks)
        <div style="margin-top:16px;padding:12px 16px;background:#fffbeb;border-radius:10px;border:1px solid #fde68a;font-size:13px;color:#92400e;">
            <strong><i class="fas fa-sticky-note" style="margin-right:4px;"></i> Remarks:</strong> {{ $family->remarks }}
        </div>
        @endif
    </div>
</div>

{{-- ── FAMILY MEMBERS ── --}}
<div class="section-card">
    <div class="section-head">
        <span class="section-title"><i class="fas fa-users" style="color:#6366f1;margin-right:8px;"></i>Family Composition ({{ $family->members->count() }})</span>
    </div>
    <div class="section-body">
        @if($family->members->count() > 0)
        <div class="member-grid">
            @foreach($family->members as $m)
            <div class="member-card">
                <div class="member-avatar">{{ strtoupper(substr($m->first_name, 0, 1)) }}</div>
                <div>
                    <div class="member-name">{{ $m->last_name }}, {{ $m->first_name }} {{ $m->middle_name }}</div>
                    <div class="member-meta">
                        {{ $m->relationship ?? 'Member' }} &bull;
                        {{ $m->age ?? '—' }} yrs &bull;
                        {{ $m->sex ?? '—' }} &bull;
                        {{ $m->education ?? '—' }}
                    </div>
                    <div class="member-tags">
                        @php
                            // Cross-reference: check if this member is registered in other programs
                            $mTags = [];
                            // Check Senior
                            $inSenior = $family->seniors->first(fn($s) => strtolower($s->first_name) === strtolower($m->first_name) && strtolower($s->last_name) === strtolower($m->last_name));
                            if ($inSenior) $mTags[] = ['Senior','#7c3aed','#faf5ff'];
                            // Check PWD
                            $inPwd = $family->pwd->first(fn($p) => strtolower($p->first_name) === strtolower($m->first_name) && strtolower($p->last_name) === strtolower($m->last_name));
                            if ($inPwd) $mTags[] = ['PWD','#be123c','#fef2f2'];
                            // Check Solo Parent
                            $inSolo = $family->soloParents->first(fn($sp) => strtolower($sp->first_name) === strtolower($m->first_name) && strtolower($sp->last_name) === strtolower($m->last_name));
                            if ($inSolo) $mTags[] = ['Solo Parent','#0f766e','#ecfdf5'];
                        @endphp
                        @foreach($mTags as $t)
                            <span class="mt" style="background:{{ $t[2] }};color:{{ $t[1] }};">{{ $t[0] }}</span>
                        @endforeach
                        @if($m->occupation)
                            <span class="mt" style="background:#f1f5f9;color:#475569;">{{ $m->occupation }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:28px;color:#94a3b8;">
            <i class="fas fa-user-plus" style="font-size:24px;margin-bottom:8px;display:block;opacity:.5;"></i>
            No family members recorded yet.
        </div>
        @endif
    </div>
</div>

{{-- ── FAMILY ASSISTANCE RECORD ── --}}
<div class="section-card">
    <div class="section-head">
        <span class="section-title"><i class="fas fa-file-medical" style="color:#0284c7;margin-right:8px;"></i>Family Assistance Record</span>
        <span style="font-size:12px;color:#94a3b8;font-weight:600;">{{ $family->assistance->count() + $family->aics->count() }} records</span>
    </div>
    @php
        // Merge local faced_assistance records and AICS records into one timeline
        $allAssistance = collect();

        foreach ($family->assistance as $a) {
            $allAssistance->push([
                'date' => $a->date,
                'member' => '—',
                'type' => $a->assistance_type ?? '—',
                'description' => $a->description ?? '—',
                'cost' => $a->cost,
                'source' => $a->source ?? '—',
                'origin' => 'FACED',
            ]);
        }

        foreach ($family->aics as $a) {
            $allAssistance->push([
                'date' => $a->date,
                'member' => $a->client_full_name ?? '—',
                'type' => $a->assistance_type ?? '—',
                'description' => $a->description ?? '—',
                'cost' => $a->amount,
                'source' => $a->source_of_fund ?? 'AICS',
                'origin' => 'AICS',
            ]);
        }

        $allAssistance = $allAssistance->sortByDesc('date');
    @endphp
    <table class="assist-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Receiving Member</th>
                <th>Type</th>
                <th>Description</th>
                <th>Cost</th>
                <th>Source</th>
                <th>Origin</th>
            </tr>
        </thead>
        <tbody>
        @forelse($allAssistance as $a)
            <tr>
                <td style="font-weight:600;">{{ $a['date'] ? $a['date']->format('M d, Y') : '—' }}</td>
                <td>{{ $a['member'] }}</td>
                <td>{{ $a['type'] }}</td>
                <td>{{ $a['description'] }}</td>
                <td style="font-weight:700;">₱{{ number_format($a['cost'] ?? 0, 2) }}</td>
                <td>{{ $a['source'] }}</td>
                <td>
                    @if($a['origin'] === 'AICS')
                        <span style="background:#eff6ff;color:#0284c7;padding:2px 8px;border-radius:8px;font-size:10px;font-weight:700;">AICS</span>
                    @else
                        <span style="background:#eef2ff;color:#4f46e5;padding:2px 8px;border-radius:8px;font-size:10px;font-weight:700;">FACED</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center;padding:28px;color:#94a3b8;">
                <i class="fas fa-inbox" style="font-size:20px;margin-bottom:6px;display:block;opacity:.5;"></i>
                No assistance records found for this family.
            </td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
