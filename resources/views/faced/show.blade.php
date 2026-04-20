@extends('layouts.app')
@section('title', 'Family Profile')
@section('page_title', 'FACED — Family Profile')

@section('content')
<div class="profile-header">
    <div class="profile-avatar"><i class="fas fa-users"></i></div>
    <div>
        <div class="profile-name">{{ $family->full_name }}</div>
        <div class="profile-meta"><i class="fas fa-map-marker-alt"></i> {{ $family->barangay ?? 'N/A' }} &bull; {{ $family->contact_primary ?? 'No contact' }}</div>
    </div>
    <div class="profile-id">Family ID<span>#{{ $family->family_id }}</span></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
    <div class="card">
        <div class="card-header"><span class="card-title">Personal Information</span>
            <a href="{{ route('faced.edit', $family->family_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
        </div>
        <div class="card-body">
            <div class="form-grid-2" style="gap:12px">
                <div><label>Full Name</label><div>{{ $family->full_name }}</div></div>
                <div><label>Birthdate / Age</label><div>{{ $family->birthdate ? $family->birthdate->format('M d, Y') : '—' }} ({{ $family->age ?? '—' }} yrs)</div></div>
                <div><label>Sex</label><div>{{ $family->sex ?? '—' }}</div></div>
                <div><label>Civil Status</label><div>{{ $family->civil_status ?? '—' }}</div></div>
                <div><label>Occupation</label><div>{{ $family->occupation ?? '—' }}</div></div>
                <div><label>Monthly Income</label><div>₱{{ number_format($family->monthly_income ?? 0, 2) }}</div></div>
                <div><label>Religion</label><div>{{ $family->religion ?? '—' }}</div></div>
                <div><label>Education</label><div>{{ $family->education ?? '—' }}</div></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Contact & Address</span></div>
        <div class="card-body">
            <div class="form-grid-2" style="gap:12px">
                <div><label>Primary Contact</label><div>{{ $family->contact_primary ?? '—' }}</div></div>
                <div><label>Secondary Contact</label><div>{{ $family->contact_secondary ?? '—' }}</div></div>
                <div><label>Barangay</label><div>{{ $family->barangay ?? '—' }}</div></div>
                <div><label>Purok</label><div>{{ $family->purok ?? '—' }}</div></div>
                <div class="col-span-2"><label>Address</label><div>{{ $family->address ?? '—' }}</div></div>
                <div><label>PhilHealth No.</label><div>{{ $family->philhealth_no ?? '—' }}</div></div>
                <div><label>4Ps No.</label><div>{{ $family->fourps_no ?? '—' }}</div></div>
            </div>
        </div>
    </div>
</div>

<!-- Family Members -->
<div class="card mb-4">
    <div class="card-header"><span class="card-title">Family Members ({{ $family->members->count() }})</span></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Name</th><th>Relationship</th><th>Age</th><th>Sex</th><th>Education</th><th>Occupation</th></tr></thead>
            <tbody>
            @forelse($family->members as $m)
                <tr>
                    <td><strong>{{ $m->last_name }}, {{ $m->first_name }}</strong></td>
                    <td>{{ $m->relationship ?? '—' }}</td>
                    <td>{{ $m->age ?? '—' }}</td>
                    <td>{{ $m->sex ?? '—' }}</td>
                    <td>{{ $m->education ?? '—' }}</td>
                    <td>{{ $m->occupation ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:20px">No members</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<a href="{{ route('faced.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
@endsection
