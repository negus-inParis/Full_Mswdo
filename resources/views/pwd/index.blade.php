@extends('layouts.app')
@section('title', 'PWD')
@section('page_title', 'PWD')
@section('content')
<div class="page-header"><div class="page-header-icon pwd"><i class="fas fa-wheelchair"></i></div><div><h2>PWD Registry</h2><p>Persons with Disabilities</p></div>
    <div class="page-header-actions"><a href="{{ route('pwd.create') }}" class="btn btn-danger"><i class="fas fa-plus"></i> Add PWD</a></div></div>
<div class="card"><div class="card-header"><span class="card-title">All Records</span>
    <form method="GET" class="flex gap-2 items-center" style="margin-left:auto"><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="width:180px"><button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button></form></div>
    <div class="table-wrapper"><table><thead><tr><th>#</th><th>PWD ID</th><th>Name</th><th>Age</th><th>Barangay</th><th>Disability</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @forelse($records as $r)<tr><td>{{ $r->pwd_id }}</td><td>{{ $r->pwd_id_no ?? '—' }}</td><td><strong>{{ $r->full_name }}</strong></td><td>{{ $r->age ?? '—' }}</td><td>{{ $r->barangay ?? '—' }}</td><td>{{ $r->disability_type ?? '—' }}</td>
        <td><span class="badge badge-{{ strtolower($r->status ?? 'active') }}">{{ $r->status }}</span></td>
        <td class="action-btns"><a href="{{ route('pwd.show', $r->pwd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a><a href="{{ route('pwd.edit', $r->pwd_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a></td></tr>
    @empty<tr><td colspan="8" class="text-center text-muted" style="padding:24px">No records.</td></tr>@endforelse</tbody></table></div></div>
<div class="pagination-wrapper">{{ $records->withQueryString()->links() }}</div>
@endsection
