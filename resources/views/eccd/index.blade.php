@extends('layouts.app')
@section('title', 'ECCD')
@section('page_title', 'ECCD')
@section('content')
<div class="page-header"><div class="page-header-icon eccd"><i class="fas fa-cube"></i></div><div><h2>ECCD Registry</h2><p>Early Childhood Care & Development</p></div>
    <div class="page-header-actions"><a href="{{ route('eccd.create') }}" class="btn btn-orange"><i class="fas fa-plus"></i> Add Child</a></div></div>
<div class="card"><div class="card-header"><span class="card-title">All Records</span>
    <form method="GET" class="flex gap-2 items-center" style="margin-left:auto"><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="width:180px"><button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button></form></div>
    <div class="table-wrapper"><table><thead><tr><th>#</th><th>Child Name</th><th>Age</th><th>Sex</th><th>Barangay</th><th>Center</th><th>Nutrition</th><th>Actions</th></tr></thead><tbody>
    @forelse($records as $r)<tr><td>{{ $r->eccd_id }}</td><td><strong>{{ $r->full_name }}</strong></td><td>{{ $r->child_age ?? '—' }}</td><td>{{ $r->child_sex ?? '—' }}</td><td>{{ $r->child_barangay ?? '—' }}</td><td>{{ $r->center_name ?? '—' }}</td><td>{{ $r->nutritional_status ?? '—' }}</td>
        <td class="action-btns"><a href="{{ route('eccd.show', $r->eccd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a><a href="{{ route('eccd.edit', $r->eccd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></td></tr>
    @empty<tr><td colspan="8" class="text-center text-muted" style="padding:24px">No records.</td></tr>@endforelse</tbody></table></div></div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>
@endsection
