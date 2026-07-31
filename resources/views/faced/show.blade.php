@extends('layouts.app')
@section('title', $family->full_name . ' — Family Profile')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('faced.index') }}" style="width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:rgba(99,102,241,.08);color:#6366f1;text-decoration:none;transition:all .25s;border:1.5px solid rgba(99,102,241,.15);" onmouseover="this.style.background='rgba(99,102,241,.15)';this.style.transform='translateX(-2px)'" onmouseout="this.style.background='rgba(99,102,241,.08)';this.style.transform='none'">
        <i class="fas fa-arrow-left" style="font-size:14px;"></i>
    </a>
    <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 4px 10px rgba(79,70,229,.3);">
        <i class="fas fa-folder-open" style="font-size:20px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">FACED View Record</h2>
        <p style="margin:0;font-size:12.5px;color:#64748b;">Family Profile — ID #{{ $family->family_id }}</p>
    </div>
</div>
@endsection

@push('styles')
<style>
.topbar{height:auto!important;min-height:72px;padding:12px 22px!important;}
.topbar-title{width:100%;font-size:unset!important;font-weight:unset!important;}

/* Profile header */
.fp-header {
    background:var(--white); border-radius:var(--radius); box-shadow:var(--shadow);
    padding:28px 28px 24px; margin-bottom:20px;
    display:flex; align-items:flex-start; gap:24px;
}
.fp-initials {
    width:64px;height:64px;border-radius:14px;display:flex;align-items:center;justify-content:center;
    background:var(--faced);color:#fff;font-family:'Sora',sans-serif;font-size:22px;font-weight:800;
    flex-shrink:0; letter-spacing:-1px;
}
.fp-details { flex:1; }
.fp-name { font-family:'Sora',sans-serif;font-size:22px;font-weight:800;color:var(--text-primary);letter-spacing:-.3px;margin:0; }
.fp-sub { font-size:13px;color:var(--text-secondary);margin:4px 0 0;font-weight:500; }
.fp-badges { display:flex;gap:6px;margin-top:10px;flex-wrap:wrap; }
.fp-badge {
    padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;
    display:inline-flex;align-items:center;
}
.fp-actions { margin-left:auto;display:flex;gap:8px;align-self:center; }

/* Section blocks */
.fp-section {
    background:var(--white); border-radius:var(--radius); box-shadow:var(--shadow);
    margin-bottom:20px; overflow:hidden;
}
.fp-section-head {
    padding:14px 22px; border-bottom:1px solid var(--border);
    display:flex; justify-content:space-between; align-items:center;
}
.fp-section-title {
    font-family:'Sora',sans-serif; font-size:13px; font-weight:700;
    color:var(--text-primary); text-transform:uppercase; letter-spacing:.04em;
}
.fp-section-count {
    font-size:12px; font-weight:600; color:var(--text-muted);
}
.fp-section-body { padding:22px; }

/* Detail rows */
.fp-row { display:grid; grid-template-columns:repeat(4,1fr); gap:16px 24px; }
.fp-row + .fp-row { margin-top:16px; padding-top:16px; border-top:1px solid #f1f5f9; }
.fp-field {}
.fp-label {
    display:block; font-size:10.5px; text-transform:uppercase; letter-spacing:.04em;
    color:var(--text-muted); font-weight:700; margin-bottom:3px;
}
.fp-value {
    font-size:14px; color:var(--text-primary); font-weight:600;
}
.fp-value.income { color:var(--approved); }

/* Address block */
.fp-addr {
    margin-top:16px; padding:14px 18px; background:var(--main-bg);
    border-radius:var(--radius-sm); border:1px solid var(--border);
}

/* Tag pills for 4Ps/IP */
.fp-tags { display:flex;gap:8px;margin-top:16px;flex-wrap:wrap; }
.fp-tag {
    padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;
    display:inline-flex;align-items:center;
}

/* Vulnerability items */
.fp-vuln-grid { display:flex;gap:10px;flex-wrap:wrap; }
.fp-vuln-item {
    padding:8px 16px;border-radius:var(--radius-sm);font-size:13px;font-weight:700;
    border:1px solid var(--border); background:var(--main-bg); color:var(--text-secondary);
}
.fp-vuln-item strong { color:var(--text-primary); margin-left:4px; }

/* Responsive */
@media(max-width:900px){ .fp-row{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .fp-row{grid-template-columns:1fr;} .fp-header{flex-direction:column;} }

.form-tab-bar { display: flex; gap: 12px; margin-bottom: 24px; }
.form-tab { flex: 1; padding: 14px; font-weight: 700; border-radius: 10px; font-size: 15px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b; cursor: pointer; transition: all 0.3s; text-align: center; font-family:'Sora',sans-serif; }
.form-tab.active { background: rgba(99,102,241,.08); color: #6366f1; border-color: #c7d2fe; box-shadow: 0 4px 10px rgba(99,102,241,.12); }
.form-tab:hover:not(.active) { background: #e2e8f0; }
</style>
@endpush

@section('content')

{{-- ── PROFILE HEADER ── --}}
<div class="fp-header">
    <div class="fp-initials">{{ strtoupper(substr($family->first_name, 0, 1)) }}{{ strtoupper(substr($family->last_name, 0, 1)) }}</div>
    <div class="fp-details">
        <h2 class="fp-name">{{ $family->full_name }}{{ $family->name_extension ? ' ' . $family->name_extension : '' }}</h2>
        <p class="fp-sub">{{ $family->barangay ?? 'No barangay' }}{{ $family->purok ? ', Purok ' . $family->purok : '' }} &bull; {{ $family->contact_primary ?? 'No contact' }}</p>
        <div class="fp-badges">
            @if($family->aics->count() > 0)<span class="fp-badge" style="background:rgba(37,99,235,.1);color:var(--aics);">AICS ({{ $family->aics->count() }})</span>@endif
            @if($family->seniors->count() > 0)<span class="fp-badge" style="background:rgba(124,58,237,.1);color:var(--senior);">Senior ({{ $family->seniors->count() }})</span>@endif
            @if($family->soloParents->count() > 0)<span class="fp-badge" style="background:rgba(22,163,74,.1);color:var(--solo);">Solo Parent ({{ $family->soloParents->count() }})</span>@endif
            @if($family->eccd->count() > 0)<span class="fp-badge" style="background:rgba(234,88,12,.1);color:var(--eccd);">ECCD ({{ $family->eccd->count() }})</span>@endif
            @if($family->pwd->count() > 0)<span class="fp-badge" style="background:rgba(220,38,38,.1);color:var(--pwd);">PWD ({{ $family->pwd->count() }})</span>@endif
            @if($family->fourps_no)<span class="fp-badge" style="background:rgba(22,163,74,.1);color:#15803d;">4Ps</span>@endif
        </div>
    </div>
    <div class="fp-actions">
        <a href="{{ route('faced.edit', $family->family_id) }}" class="btn btn-outline btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

{{-- ── FORM TABS ── --}}
<div class="form-tab-bar">
    <button type="button" id="tab_faced" class="form-tab active" onclick="switchShowTab('faced')">
        <i class="fas fa-clipboard-list" style="margin-right:6px;"></i> FACED
    </button>
    <button type="button" id="tab_assistance" class="form-tab" onclick="switchShowTab('assistance')">
        <i class="fas fa-hand-holding-heart" style="margin-right:6px;"></i> Family Assistance Record
    </button>
</div>

<div id="facedProfileContent">
{{-- ── LOCATION OF THE AFFECTED FAMILY ── --}}
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">Location of the Affected Family</span>
    </div>
    <div class="fp-section-body">
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Region</span><div class="fp-value">{{ $family->region ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Province</span><div class="fp-value">{{ $family->province ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">District</span><div class="fp-value">{{ $family->district ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">City / Municipality</span><div class="fp-value">{{ $family->city_municipality ?? '—' }}</div></div>
        </div>
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Barangay</span><div class="fp-value">{{ $family->barangay ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Evacuation Center / Site</span><div class="fp-value">{{ $family->evacuation_center ?? '—' }}</div></div>
        </div>
    </div>
</div>

{{-- ── HEAD OF THE FAMILY ── --}}
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">Head of the Family</span>
    </div>
    <div class="fp-section-body">
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Full Name</span><div class="fp-value">{{ $family->full_name }}{{ $family->name_extension ? ' ' . $family->name_extension : '' }}</div></div>
            <div class="fp-field"><span class="fp-label">Birthdate</span><div class="fp-value">{{ $family->birthdate ? $family->birthdate->format('M d, Y') : '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Age</span><div class="fp-value">{{ $family->birthdate ? $family->birthdate->age : ($family->age ?? '—') }}</div></div>
            <div class="fp-field"><span class="fp-label">Birthplace</span><div class="fp-value">{{ $family->birthplace ?? '—' }}</div></div>
        </div>
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Sex</span><div class="fp-value">{{ $family->sex ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Civil Status</span><div class="fp-value">{{ $family->civil_status ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Mother's Maiden Name</span><div class="fp-value">{{ $family->mothers_maiden_name ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Religion</span><div class="fp-value">{{ $family->religion ?? '—' }}</div></div>
        </div>
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Occupation</span><div class="fp-value">{{ $family->occupation ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Monthly Family Net Income</span><div class="fp-value income">₱{{ number_format($family->monthly_income ?? 0, 2) }}</div></div>
            <div class="fp-field"><span class="fp-label">ID Card Type</span><div class="fp-value">{{ $family->id_card_type ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">ID Card Number</span><div class="fp-value">{{ $family->id_card_number ?? '—' }}</div></div>
        </div>
        <div class="fp-row">
            <div class="fp-field"><span class="fp-label">Primary Contact</span><div class="fp-value">{{ $family->contact_primary ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">Alternative Contact</span><div class="fp-value">{{ $family->contact_secondary ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">PhilHealth No.</span><div class="fp-value">{{ $family->philhealth_no ?? '—' }}</div></div>
            <div class="fp-field"><span class="fp-label">4Ps No.</span><div class="fp-value">{{ $family->fourps_no ?? '—' }}</div></div>
        </div>

        {{-- Permanent Address --}}
        @php
            $addrParts = array_filter([
                $family->perm_house_block_lot,
                $family->perm_street,
                $family->perm_subdivision,
                $family->perm_barangay,
                $family->perm_city_municipality,
                $family->perm_province,
                $family->perm_zipcode,
            ]);
        @endphp
        @if(count($addrParts) > 0 || $family->address)
        <div class="fp-addr">
            <span class="fp-label">Permanent Address</span>
            <div class="fp-value">
                @if(count($addrParts) > 0)
                    {{ implode(', ', $addrParts) }}
                @elseif($family->address)
                    {{ $family->address }}
                @endif
            </div>
        </div>
        @endif

        {{-- Others --}}
        @if($family->is_4ps_beneficiary || $family->is_ip)
        <div class="fp-tags">
            @if($family->is_4ps_beneficiary)
                <span class="fp-tag" style="background:rgba(22,163,74,.1);color:#15803d;">4Ps Beneficiary</span>
            @endif
            @if($family->is_ip)
                <span class="fp-tag" style="background:rgba(234,88,12,.1);color:#92400e;">IP — {{ $family->ip_ethnicity ?? 'Unspecified' }}</span>
            @endif
        </div>
        @endif
    </div>
</div>

{{-- ── FAMILY COMPOSITION (#25) ── --}}
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">25. Family Composition</span>
        <span class="fp-section-count">{{ $family->members->count() }} {{ Str::plural('member', $family->members->count()) }}</span>
    </div>
    @if($family->members->count() > 0)
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Relation</th>
                    <th>Birthdate</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Civil Status</th>
                    <th>Education</th>
                    <th>Occupation</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
            @foreach($family->members as $i => $m)
                @php
                    $mTags = [];
                    $inSenior = $family->seniors->first(fn($s) => strtolower($s->first_name) === strtolower($m->first_name) && strtolower($s->last_name) === strtolower($m->last_name));
                    if ($inSenior) $mTags[] = ['Senior','var(--senior)'];
                    $inPwd = $family->pwd->first(fn($p) => strtolower($p->first_name) === strtolower($m->first_name) && strtolower($p->last_name) === strtolower($m->last_name));
                    if ($inPwd) $mTags[] = ['PWD','var(--pwd)'];
                    $inSolo = $family->soloParents->first(fn($sp) => strtolower($sp->first_name) === strtolower($m->first_name) && strtolower($sp->last_name) === strtolower($m->last_name));
                    if ($inSolo) $mTags[] = ['Solo Parent','var(--solo)'];
                @endphp
                <tr>
                    <td style="color:var(--text-muted);font-weight:600;">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight:700;color:var(--text-primary);">{{ $m->last_name }}, {{ $m->first_name }} {{ $m->middle_name }}{{ $m->suffix ? ' ' . $m->suffix : '' }}</div>
                        @if(count($mTags) > 0)
                        <div style="display:flex;gap:4px;margin-top:3px;">
                            @foreach($mTags as $t)
                                <span class="badge" style="font-size:10px;padding:1px 7px;color:{{ $t[1] }};background:color-mix(in srgb, {{ $t[1] }} 12%, transparent);">{{ $t[0] }}</span>
                            @endforeach
                        </div>
                        @endif
                    </td>
                    <td>{{ $m->relationship ?? '—' }}</td>
                    <td>{{ $m->birthdate ? $m->birthdate->format('M d, Y') : '—' }}</td>
                    <td style="font-weight:600;">{{ $m->birthdate ? $m->birthdate->age : ($m->age !== null ? (int)$m->age : '—') }}</td>
                    <td>{{ $m->sex ?? '—' }}</td>
                    <td>{{ $m->civil_status ?? '—' }}</td>
                    <td>{{ $m->education ?? '—' }}</td>
                    <td>{{ $m->occupation ?? '—' }}</td>
                    <td style="color:var(--text-secondary);font-style:italic;font-size:12px;">{{ $m->remarks ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="text-align:center;padding:40px;color:var(--text-muted);font-size:13px;">
        No family members recorded yet.
    </div>
    @endif
</div>

{{-- ── VULNERABILITY & SHELTER (#26-28) ── --}}
@if($family->vuln_older_persons !== null || $family->vuln_pregnant_women !== null || $family->vuln_lactating_women !== null || $family->vuln_pwds_medical !== null || $family->house_ownership || $family->shelter_damage)
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">Vulnerability & Shelter Assessment</span>
    </div>
    <div class="fp-section-body">
        @if($family->vuln_older_persons !== null || $family->vuln_pregnant_women !== null || $family->vuln_lactating_women !== null || $family->vuln_pwds_medical !== null)
        <div style="margin-bottom:18px;">
            <span class="fp-label" style="margin-bottom:10px;">26. Vulnerable Family Members</span>
            <div class="fp-vuln-grid">
                @if($family->vuln_older_persons !== null)
                    <div class="fp-vuln-item">Older Persons:<strong>{{ $family->vuln_older_persons }}</strong></div>
                @endif
                @if($family->vuln_pregnant_women !== null)
                    <div class="fp-vuln-item">Pregnant Women:<strong>{{ $family->vuln_pregnant_women }}</strong></div>
                @endif
                @if($family->vuln_lactating_women !== null)
                    <div class="fp-vuln-item">Lactating Women:<strong>{{ $family->vuln_lactating_women }}</strong></div>
                @endif
                @if($family->vuln_pwds_medical !== null)
                    <div class="fp-vuln-item">PWDs (Medical):<strong>{{ $family->vuln_pwds_medical }}</strong></div>
                @endif
            </div>
        </div>
        @endif

        <div class="fp-row">
            @if($family->house_ownership)
            <div class="fp-field">
                <span class="fp-label">27. House Ownership</span>
                <div class="fp-value">{{ $family->house_ownership }}</div>
            </div>
            @endif
            @if($family->shelter_damage)
            <div class="fp-field">
                <span class="fp-label">28. Shelter Damage</span>
                <div class="fp-value" style="{{ $family->shelter_damage === 'Totally Damaged' ? 'color:var(--rejected);' : 'color:var(--pending);' }}">{{ $family->shelter_damage }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endif

{{-- ── REMARKS ── --}}
@if($family->remarks)
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">Remarks</span>
    </div>
    <div class="fp-section-body">
        <div style="font-size:14px;color:var(--text-secondary);line-height:1.7;white-space:pre-wrap;">{{ $family->remarks }}</div>
    </div>
</div>
@endif
</div> <!-- end facedProfileContent -->

<div id="familyAssistanceContent" style="display:none;">
{{-- ── FAMILY ASSISTANCE RECORD ── --}}
<div class="fp-section">
    <div class="fp-section-head">
        <span class="fp-section-title">Family Assistance Record</span>
        <span class="fp-section-count">{{ $family->assistance->count() + $family->aics->count() + $family->programBeneficiaries->count() }} records</span>
    </div>
    @php
        $allAssistance = collect();

        // Source 1: FACED manual assistance entries
        foreach ($family->assistance as $a) {
            $allAssistance->push([
                'date' => $a->date,
                'member' => $a->receiving_member ?? '—',
                'disaster_name' => $a->disaster_name ?? '—',
                'description' => $a->description ?? '—',
                'unit' => $a->unit ?? '—',
                'quantity' => $a->quantity ?? '—',
                'cost' => $a->cost,
                'provider' => $a->provider ?? $a->source ?? '—',
                'origin' => 'FACED',
                'status' => null,
            ]);
        }

        // Source 2: AICS entries
        foreach ($family->aics as $a) {
            $allAssistance->push([
                'date' => $a->date,
                'member' => $a->client_full_name ?? '—',
                'disaster_name' => $a->assistance_type ?? '—',
                'description' => $a->description ?? '—',
                'unit' => '—',
                'quantity' => '—',
                'cost' => $a->amount,
                'provider' => $a->source_of_fund ?? 'AICS',
                'origin' => 'AICS',
                'status' => null,
            ]);
        }

        // Source 3: Programs & Events module
        foreach ($family->programBeneficiaries as $pb) {
            $pgm = $pb->program;
            $allAssistance->push([
                'date' => $pb->claimed_at ?? $pb->created_at,
                'member' => $pb->is_head_of_family ? ($family->full_name ?? '—') : ($pb->member ? ($pb->member->last_name . ', ' . $pb->member->first_name) : '—'),
                'disaster_name' => $pgm ? $pgm->name : '—',
                'description' => $pgm ? ($pgm->program_type ?? $pgm->name) : '—',
                'unit' => '—',
                'quantity' => '—',
                'cost' => $pb->amount_received,
                'provider' => 'DSWD Programs',
                'origin' => 'Program',
                'status' => $pb->status_label ?? ucfirst($pb->claim_status),
            ]);
        }

        $allAssistance = $allAssistance->sortByDesc('date');
    @endphp
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Receiving Family Member</th>
                    <th>Emergency/Disaster</th>
                    <th>Assistance</th>
                    <th>Unit</th>
                    <th>Quantity</th>
                    <th>Cost</th>
                    <th>Provider</th>
                    <th>Origin</th>
                </tr>
            </thead>
            <tbody>
            @forelse($allAssistance as $a)
                <tr>
                    <td style="font-weight:600;">{{ $a['date'] ? (is_string($a['date']) ? $a['date'] : $a['date']->format('M d, Y')) : '—' }}</td>
                    <td>{{ $a['member'] }}</td>
                    <td>{{ $a['disaster_name'] }}</td>
                    <td>{{ $a['description'] }}@if($a['status']) <span style="font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;margin-left:4px;background:rgba(245,158,11,.12);color:#d97706;">{{ $a['status'] }}</span>@endif</td>
                    <td>{{ $a['unit'] }}</td>
                    <td>{{ $a['quantity'] }}</td>
                    <td style="font-weight:700;">₱{{ number_format($a['cost'] ?? 0, 2) }}</td>
                    <td>{{ $a['provider'] }}</td>
                    <td>
                        @if($a['origin'] === 'AICS')
                            <span class="badge badge-blue">AICS</span>
                        @elseif($a['origin'] === 'Program')
                            <span class="badge" style="background:rgba(245,158,11,.12);color:#d97706;">Program</span>
                        @else
                            <span class="badge" style="background:rgba(79,70,229,.12);color:var(--faced);">FACED</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);font-size:13px;">
                    No assistance records found for this family.
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</div> <!-- end familyAssistanceContent -->

@push('scripts')
<script>
function switchShowTab(tab) {
    if (tab === 'faced') {
        document.getElementById('facedProfileContent').style.display = 'block';
        document.getElementById('familyAssistanceContent').style.display = 'none';
        document.getElementById('tab_faced').classList.add('active');
        document.getElementById('tab_assistance').classList.remove('active');
    } else {
        document.getElementById('facedProfileContent').style.display = 'none';
        document.getElementById('familyAssistanceContent').style.display = 'block';
        document.getElementById('tab_faced').classList.remove('active');
        document.getElementById('tab_assistance').classList.add('active');
    }
}
</script>
@endpush

@endsection
