@extends('layouts.app')
@section('title', 'User Management')

@section('page_title')
<div class="flex justify-between items-center w-full">
    <div class="flex items-center gap-4">
        <div class="page-header-icon" style="width:52px;height:52px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;box-shadow:0 4px 6px rgba(99,102,241,.25);">
            <i class="fas fa-users-cog" style="font-size:24px;"></i>
        </div>
        <div>
            <h2 style="margin:0;font-size:24px;font-weight:800;color:var(--text-primary);letter-spacing:-0.5px;">User Management</h2>
            <p style="margin:0;font-size:14px;font-weight:600;color:var(--text-secondary);opacity:0.8;">System access & activity tracking</p>
        </div>
    </div>
    <div class="flex gap-2">
        <button type="button" onclick="openCreateModal()" class="btn btn-primary" style="font-weight:bold;padding:12px 24px;background:#6366f1;border-color:#4f46e5;box-shadow:0 4px 6px rgba(99,102,241,.3);">
            <i class="fas fa-user-plus" style="margin-right:6px;"></i> New User
        </button>
    </div>
</div>
@endsection

@push('styles')
@include('users._styles')
@endpush

@section('content')

{{-- Stats Row --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px;">
    <div class="stat-card" style="border-left-color:#6366f1;">
        <div class="stat-icon" style="background:rgba(99,102,241,.1);color:#6366f1;"><i class="fas fa-users"></i></div>
        <div><div class="stat-value">{{ $totalUsers }}</div><div class="stat-label">Total Users</div></div>
    </div>
    <div class="stat-card" style="border-left-color:#10b981;">
        <div class="stat-icon" style="background:rgba(16,185,129,.1);color:#10b981;"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $activeUsers }}</div><div class="stat-label">Active Users</div></div>
    </div>
    <div class="stat-card" style="border-left-color:#8b5cf6;">
        <div class="stat-icon" style="background:rgba(139,92,246,.1);color:#8b5cf6;"><i class="fas fa-shield-alt"></i></div>
        <div><div class="stat-value">{{ $adminCount }}</div><div class="stat-label">Administrators</div></div>
    </div>
    <div class="stat-card" style="border-left-color:#f59e0b;">
        <div class="stat-icon" style="background:rgba(245,158,11,.1);color:#f59e0b;"><i class="fas fa-sign-in-alt"></i></div>
        <div><div class="stat-value">{{ $todayLogins }}</div><div class="stat-label">Logins Today</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

{{-- Users Table --}}
<div class="card" style="grid-column:1/3;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-list" style="color:#6366f1;margin-right:8px;"></i>All Users</span>
        <span style="margin-left:auto;font-size:12px;color:var(--text-muted);font-weight:600;">{{ $totalUsers }} total</span>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Logins</th>
                    <th>Last Active</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                @php
                    $isOnline = $user->is_online;
                    $loginCount = $user->login_count;
                    $lastLogin = $user->last_login;
                @endphp
                <tr class="um-row" style="cursor:default;transition:background .2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="um-avatar {{ $user->role === 'Admin' ? 'admin' : 'staff' }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                @if($isOnline && $user->is_active)
                                    <span class="um-online-dot"></span>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:14px;color:#1e293b;">{{ $user->name }}</div>
                                <div style="font-size:11px;color:#94a3b8;">ID #{{ $user->id }} · Joined {{ $user->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;color:#475569;">{{ $user->email }}</td>
                    <td>
                        <span class="um-role-badge {{ $user->role === 'Admin' ? 'role-admin' : 'role-staff' }}">
                            <i class="fas {{ $user->role === 'Admin' ? 'fa-shield-alt' : 'fa-user' }}"></i>
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="um-status-badge active"><i class="fas fa-circle" style="font-size:7px;"></i> Active</span>
                        @else
                            <span class="um-status-badge inactive"><i class="fas fa-circle" style="font-size:7px;"></i> Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <span style="font-weight:700;font-size:15px;color:#1e293b;">{{ $loginCount }}</span>
                            <span style="font-size:11px;color:#94a3b8;">times</span>
                        </div>
                    </td>
                    <td style="font-size:12px;color:#64748b;">
                        @if($lastLogin)
                            <div style="font-weight:600;">{{ $lastLogin->performed_at->format('M d, Y') }}</div>
                            <div style="color:#94a3b8;">{{ $lastLogin->performed_at->format('h:i A') }}</div>
                        @else
                            <span style="color:#cbd5e1;">Never</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:center;">
                            <button type="button" onclick="openActivityModal({{ $user->id }})" class="um-action-btn activity" title="View Activity">
                                <i class="fas fa-chart-line"></i>
                            </button>
                            <button type="button" onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->is_active ? 'true' : 'false' }})" class="um-action-btn edit" title="Edit User">
                                <i class="fas fa-pen"></i>
                            </button>
                            @if(auth()->id() !== $user->id)
                                @if($user->is_active)
                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;" onsubmit="return confirm('Deactivate this user?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="um-action-btn danger" title="Deactivate"><i class="fas fa-ban"></i></button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('users.reactivate', $user->id) }}" style="display:inline;">
                                        @csrf @method('PUT')
                                        <button type="submit" class="um-action-btn success" title="Reactivate"><i class="fas fa-undo"></i></button>
                                    </form>
                                @endif
                            @else
                                <span class="um-you-badge">You</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

</div>

{{-- Recent Activity Feed --}}
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-stream" style="color:#f59e0b;margin-right:8px;"></i>Recent System Activity</span>
        <span style="margin-left:auto;font-size:12px;color:var(--text-muted);font-weight:600;">Last 15 actions</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="max-height:340px;overflow-y:auto;">
            @forelse($recentActivity as $log)
                <div class="um-activity-item">
                    <div class="um-activity-icon {{ $log->action }}">
                        <i class="fas {{ $log->action === 'login' ? 'fa-sign-in-alt' : ($log->action === 'logout' ? 'fa-sign-out-alt' : ($log->action === 'create' ? 'fa-plus' : ($log->action === 'delete' ? 'fa-trash' : 'fa-pen'))) }}"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;font-size:13px;color:#1e293b;">
                            {{ $log->user->name ?? 'Unknown' }}
                            <span style="font-weight:400;color:#64748b;">{{ $log->description }}</span>
                        </div>
                        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">
                            {{ $log->performed_at->diffForHumans() }}
                            @if($log->module)
                                · <span style="font-weight:600;text-transform:uppercase;letter-spacing:.03em;">{{ $log->module }}</span>
                            @endif
                            · {{ $log->ip_address }}
                        </div>
                    </div>
                    <span class="um-action-tag {{ $log->action }}">{{ ucfirst($log->action) }}</span>
                </div>
            @empty
                <div style="padding:40px;text-align:center;color:#94a3b8;font-size:13px;">
                    <i class="fas fa-inbox" style="font-size:28px;margin-bottom:8px;display:block;opacity:.5;"></i>
                    No activity recorded yet. Activity will appear here once users start interacting.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Create User Modal --}}
<div class="um-overlay" id="createModal">
    <div class="um-modal">
        <button class="um-modal-close" onclick="closeModal('createModal')"><i class="fas fa-times"></i></button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:56px;height:56px;border-radius:14px;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:24px;"><i class="fas fa-user-plus"></i></div>
            <h3 style="font-size:20px;font-weight:800;color:#1e293b;margin:0;">Create New User</h3>
            <p style="font-size:13px;color:#64748b;margin:4px 0 0;">Add a new system user account</p>
        </div>
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="form-group"><label>Full Name <span class="required">*</span></label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label>Email Address <span class="required">*</span></label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label>Password <span class="required">*</span></label><input type="password" name="password" class="form-control" required minlength="6"></div>
            <div class="form-group">
                <label>Role <span class="required">*</span></label>
                <select name="role" class="form-control"><option value="Staff">Staff</option><option value="Admin">Admin</option></select>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;background:#6366f1;padding:12px;"><i class="fas fa-user-plus"></i> Create User</button>
        </form>
    </div>
</div>

{{-- Edit User Modal --}}
<div class="um-overlay" id="editModal">
    <div class="um-modal">
        <button class="um-modal-close" onclick="closeModal('editModal')"><i class="fas fa-times"></i></button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:56px;height:56px;border-radius:14px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:24px;"><i class="fas fa-user-edit"></i></div>
            <h3 style="font-size:20px;font-weight:800;color:#1e293b;margin:0;">Edit User</h3>
            <p style="font-size:13px;color:#64748b;margin:4px 0 0;">Update account details</p>
        </div>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group"><label>Full Name <span class="required">*</span></label><input type="text" name="name" id="editName" class="form-control" required></div>
            <div class="form-group"><label>Email Address <span class="required">*</span></label><input type="email" name="email" id="editEmail" class="form-control" required></div>
            <div class="form-group"><label>New Password <span style="font-weight:400;color:#94a3b8;">(leave blank to keep)</span></label><input type="password" name="new_password" class="form-control" minlength="6"></div>
            <div class="form-group">
                <label>Role <span class="required">*</span></label>
                <select name="role" id="editRole" class="form-control"><option value="Staff">Staff</option><option value="Admin">Admin</option></select>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" id="editActive" value="1" style="width:18px;height:18px;accent-color:#6366f1;">
                    <span>Account is active</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;background:#f59e0b;padding:12px;"><i class="fas fa-save"></i> Save Changes</button>
        </form>
    </div>
</div>

{{-- Activity Log Modal --}}
<div class="um-overlay" id="activityModal">
    <div class="um-modal" style="max-width:640px;">
        <button class="um-modal-close" onclick="closeModal('activityModal')"><i class="fas fa-times"></i></button>
        <div id="activityContent">
            <div style="padding:40px;text-align:center;color:#94a3b8;"><i class="fas fa-spinner fa-spin" style="font-size:24px;"></i><p style="margin-top:12px;">Loading activity...</p></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@include('users._scripts')
@endpush
