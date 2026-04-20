@extends('layouts.app')
@section('title', 'FACED')
@section('page_title', 'FACED')

@section('content')
<div class="page-header">
    <div class="page-header-icon faced"><i class="fas fa-folder-open"></i></div>
    <div><h2>FACED Registry</h2><p>Family Assessment for Community Empowerment & Development</p></div>
    <div class="page-header-actions">
        <a href="{{ route('faced.create') }}" class="btn btn-indigo"><i class="fas fa-plus"></i> Add Family</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Families</span>
        <form method="GET" class="flex gap-2 items-center" style="margin-left:auto">
            <input type="text" name="search" class="form-control" placeholder="Search name..." value="{{ request('search') }}" style="width:200px">
            <select name="barangay" class="form-control" style="width:180px">
                @include('partials.barangay_options', ['selected' => request('barangay')])
            </select>
            <button class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Family Head</th><th>Barangay</th><th>Contact</th><th>Members</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($families as $f)
                <tr>
                    <td>{{ $f->family_id }}</td>
                    <td><strong>{{ $f->full_name }}</strong></td>
                    <td>{{ $f->barangay ?? '—' }}</td>
                    <td>{{ $f->contact_primary ?? '—' }}</td>
                    <td>{{ $f->members_count }}</td>
                    <td class="action-btns">
                        <a href="{{ route('faced.show', $f->family_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('faced.edit', $f->family_id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('faced.destroy', $f->family_id) }}" onsubmit="return confirm('Delete this family?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:24px">No families found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination-wrapper">{{ $families->withQueryString()->links() }}</div>
@endsection
