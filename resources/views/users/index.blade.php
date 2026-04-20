@extends('layouts.app')
@section('title', 'User Management')
@section('page_title', 'User Management')

@section('content')
<div class="page-header">
    <div class="page-header-icon" style="background: #475569;"><i class="fas fa-users-cog"></i></div>
    <div><h2>System Users</h2><p>Manage system access and roles</p></div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">
    <!-- Add New User Form -->
    <div class="card">
        <div class="card-header"><span class="card-title">Add New User</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="Staff">Staff</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-user-plus"></i> Create User</button>
            </form>
        </div>
    </div>

    <!-- Users List -->
    <div class="card">
        <div class="card-header"><span class="card-title">Active Users</span></div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->role === 'Admin' ? 'badge-purple' : 'badge-blue' }}">{{ $user->role }}</span></td>
                        <td>
                            @if($user->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-rejected">Inactive</span>
                            @endif
                        </td>
                        <td>
                            @if(auth()->id() !== $user->id)
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;" onsubmit="return confirm('Deactivate this user?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Deactivate User"><i class="fas fa-ban"></i></button>
                            </form>
                            @else
                            <span class="text-muted text-sm">Current</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
