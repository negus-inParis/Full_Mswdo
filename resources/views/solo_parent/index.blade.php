@extends('layouts.app')
@section('title', 'Solo Parents')
@section('page_title', 'Solo Parents')
@section('content')
<div class="page-header"><div class="page-header-icon solo"><i class="fas fa-file"></i></div><div><h2>Solo Parent Registry</h2></div>
    <div class="page-header-actions"><a href="{{ route('solo-parent.create') }}" class="btn btn-green"><i class="fas fa-plus"></i> Add</a></div></div>
<div class="card"><div class="card-header"><span class="card-title">All Records</span>
    <form method="GET" class="flex gap-2 items-center" style="margin-left:auto"><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="width:180px"><button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button></form></div>
    <div class="table-wrapper"><table><thead><tr><th>#</th><th>Name</th><th>Barangay</th><th>Children</th><th>Category</th><th>Actions</th></tr></thead><tbody>
    @forelse($records as $r)<tr><td>{{ $r->solo_id }}</td><td><strong>{{ $r->full_name }}</strong></td><td>{{ $r->barangay ?? '—' }}</td><td>{{ $r->number_of_children ?? '—' }}</td><td>{{ $r->category ?? '—' }}</td>
        <td class="action-btns"><a href="{{ route('solo-parent.show', $r->solo_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a><a href="{{ route('solo-parent.edit', $r->solo_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted" style="padding:24px">No records.</td></tr>@endforelse</tbody></table></div></div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>
@endsection
