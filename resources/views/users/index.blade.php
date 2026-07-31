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
        <button type="button" onclick="openCreateModal()" class="btn btn-primary" style="font-weight:bold;padding:12px 24px;background:#6366f1;border-color:#4f46e5;box-shadow:0 4px 6px rgba(99,102,241,.3);border-radius:12px;transition:var(--spring-transition);">
            <i class="fas fa-user-plus" style="margin-right:6px;"></i> New User
        </button>
    </div>
</div>
@endsection

@push('styles')
@include('users._styles')
@endpush

@section('content')

{{-- Animated Stats Grid --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px;">
    {{-- Total Users --}}
    <div class="um-stat-card">
        <div class="um-stat-progress-container">
            <svg class="um-stat-svg" viewBox="0 0 50 50">
                <circle class="um-stat-circle-bg" cx="25" cy="25" r="22"></circle>
                <circle class="um-stat-circle-val" cx="25" cy="25" r="22" stroke-dasharray="138.23" stroke-dashoffset="0" style="stroke:#6366f1;"></circle>
            </svg>
            <div class="um-stat-center-icon" style="color:#6366f1;"><i class="fas fa-users"></i></div>
        </div>
        <div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>

    {{-- Active Users --}}
    @php
        $activePct = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
        $activeOffset = 138.23 - (($activePct / 100) * 138.23);
    @endphp
    <div class="um-stat-card">
        <div class="um-stat-progress-container">
            <svg class="um-stat-svg" viewBox="0 0 50 50">
                <circle class="um-stat-circle-bg" cx="25" cy="25" r="22"></circle>
                <circle class="um-stat-circle-val" cx="25" cy="25" r="22" stroke-dasharray="138.23" stroke-dashoffset="{{ $activeOffset }}" style="stroke:#10b981;"></circle>
            </svg>
            <div class="um-stat-center-icon" style="color:#10b981;"><i class="fas fa-check-circle"></i></div>
        </div>
        <div>
            <div class="stat-value">{{ $activeUsers }}</div>
            <div class="stat-label">Active Users ({{ $activePct }}%)</div>
        </div>
    </div>

    {{-- Administrators --}}
    @php
        $adminPct = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100) : 0;
        $adminOffset = 138.23 - (($adminPct / 100) * 138.23);
    @endphp
    <div class="um-stat-card">
        <div class="um-stat-progress-container">
            <svg class="um-stat-svg" viewBox="0 0 50 50">
                <circle class="um-stat-circle-bg" cx="25" cy="25" r="22"></circle>
                <circle class="um-stat-circle-val" cx="25" cy="25" r="22" stroke-dasharray="138.23" stroke-dashoffset="{{ $adminOffset }}" style="stroke:#8b5cf6;"></circle>
            </svg>
            <div class="um-stat-center-icon" style="color:#8b5cf6;"><i class="fas fa-shield-alt"></i></div>
        </div>
        <div>
            <div class="stat-value">{{ $adminCount }}</div>
            <div class="stat-label">Admins ({{ $adminPct }}%)</div>
        </div>
    </div>

    {{-- Logins Today --}}
    @php
        $loginTarget = 20;
        $loginPct = min(100, $loginTarget > 0 ? round(($todayLogins / $loginTarget) * 100) : 0);
        $loginOffset = 138.23 - (($loginPct / 100) * 138.23);
    @endphp
    <div class="um-stat-card">
        <div class="um-stat-progress-container">
            <svg class="um-stat-svg" viewBox="0 0 50 50">
                <circle class="um-stat-circle-bg" cx="25" cy="25" r="22"></circle>
                <circle class="um-stat-circle-val" cx="25" cy="25" r="22" stroke-dasharray="138.23" stroke-dashoffset="{{ $loginOffset }}" style="stroke:#f59e0b;"></circle>
            </svg>
            <div class="um-stat-center-icon" style="color:#f59e0b;"><i class="fas fa-sign-in-alt"></i></div>
        </div>
        <div>
            <div class="stat-value">{{ $todayLogins }}</div>
            <div class="stat-label">Logins Today</div>
        </div>
    </div>
</div>

{{-- Interactive Controls Bar --}}
<div class="um-controls">
    <div class="um-search-wrapper">
        <i class="fas fa-search um-search-icon"></i>
        <input type="text" id="umSearch" class="um-search-input" placeholder="Search user name, email, or role..." oninput="handleSearch()">
    </div>
    <div class="um-view-toggle">
        <button type="button" class="um-toggle-btn active" id="btnListView" onclick="setView('list')">
            <i class="fas fa-list-ul"></i> List
        </button>
        <button type="button" class="um-toggle-btn" id="btnGridView" onclick="setView('grid')">
            <i class="fas fa-th-large"></i> Grid
        </button>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    {{-- TABLE VIEW --}}
    <div class="card" id="tableView" style="grid-column:1/3; transition: var(--smooth-transition);">
        <div class="card-header" style="background:#fff; border-bottom: 1.5px solid #e2e8f0;">
            <span class="card-title" style="font-weight:800; font-size:16px;"><i class="fas fa-list" style="color:#6366f1;margin-right:8px;"></i>All Registered Accounts</span>
            <span id="userCountBadge" style="margin-left:auto;font-size:12px;color:var(--text-muted);font-weight:700; background:#f1f5f9; padding:4px 12px; border-radius:8px;">{{ $totalUsers }} total</span>
        </div>
        <div class="table-wrapper">
            <table class="um-glass-table">
                <thead>
                    <tr>
                        <th>User Profile</th>
                        <th>Email Address</th>
                        <th>Access Role</th>
                        <th>Account Status</th>
                        <th>Total Logins</th>
                        <th>Last Session</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                @foreach($users as $user)
                    @php
                        $isOnline = $user->is_online;
                        $loginCount = $user->login_count;
                        $lastLogin = $user->last_login;
                    @endphp
                    <tr class="um-row um-table-row" style="--user-accent: {{ $user->accent_color ?? '#6366f1' }};" data-search-name="{{ strtolower($user->name) }}" data-search-email="{{ strtolower($user->email) }}" data-search-role="{{ strtolower($user->role) }}">
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div class="um-avatar">
                                    @if($user->avatar_type === 'upload' && $user->avatar_path)
                                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" style="width:100%; height:100%; border-radius:inherit; object-fit:cover;">
                                    @elseif($user->avatar_type && $user->avatar_type !== 'initial')
                                        <img src="{{ asset('img/avatars/' . $user->avatar_type . '.png') }}" alt="{{ $user->name }}" style="width:100%; height:100%; border-radius:inherit; object-fit:cover;">
                                    @else
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    @endif
                                    @if($isOnline && $user->is_active)
                                        <span class="um-online-dot"></span>
                                    @endif
                                </div>
                                <div>
                                    <div style="font-weight:700;font-size:14.5px;color:#0f172a;" class="target-name">{{ $user->name }}</div>
                                    <div style="font-size:11px;color:#94a3b8;font-weight:600;margin-top:2px;">ID #{{ $user->id }} · Joined {{ $user->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13.5px;color:#475569;font-weight:500;">{{ $user->email }}</td>
                        <td>
                            <span class="um-role-badge {{ $user->role === 'Admin' ? 'role-admin' : 'role-staff' }}">
                                <i class="fas {{ $user->role === 'Admin' ? 'fa-shield-alt' : 'fa-user' }}"></i>
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="um-status-badge active"><i class="fas fa-circle" style="font-size:6px;"></i> Active</span>
                            @else
                                <span class="um-status-badge inactive"><i class="fas fa-circle" style="font-size:6px;"></i> Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:4px;">
                                <span style="font-weight:700;font-size:15px;color:#0f172a;">{{ $loginCount }}</span>
                                <span style="font-size:11px;color:#94a3b8;font-weight:600;">times</span>
                            </div>
                        </td>
                        <td style="font-size:12.5px;color:#475569;">
                            @if($lastLogin)
                                <div style="font-weight:700;color:#334155;">{{ $lastLogin->performed_at->format('M d, Y') }}</div>
                                <div style="color:#94a3b8;font-size:11px;margin-top:1px;font-weight:500;">{{ $lastLogin->performed_at->format('h:i A') }}</div>
                            @else
                                <span style="color:#cbd5e1;font-style:italic;font-weight:500;">Never logged in</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;justify-content:center;align-items:center;">
                                <button type="button" onclick="openActivityModal({{ $user->id }})" class="um-action-btn activity" title="View Activity">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                                <button type="button" onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->is_active ? 'true' : 'false' }}, '{{ $user->avatar_type }}', '{{ $user->accent_color }}', '{{ $user->pet_type }}')" class="um-action-btn edit" title="Edit User">
                                    <i class="fas fa-pen"></i>
                                </button>
                                @if(auth()->id() !== $user->id)
                                    @if($user->is_active)
                                        <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;" id="deactivate-form-row-{{ $user->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDeactivate('row', {{ $user->id }})" class="um-action-btn danger" title="Deactivate"><i class="fas fa-ban"></i></button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('users.reactivate', $user->id) }}" style="display:inline;">
                                            @csrf @method('PUT')
                                            <button type="submit" class="um-action-btn success" title="Reactivate"><i class="fas fa-undo"></i></button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('users.delete', $user->id) }}" style="display:inline;" id="delete-form-row-{{ $user->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('row', {{ $user->id }}, '{{ addslashes($user->name) }}')" class="um-action-btn danger" title="Delete Permanently"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                @else
                                    <span class="um-you-badge">You</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                <tr id="noResultsRow" style="display:none;">
                    <td colspan="7" style="padding:48px;text-align:center;color:#94a3b8;font-size:14px;">
                        <i class="fas fa-search" style="font-size:32px;margin-bottom:12px;display:block;opacity:.4;"></i>
                        No users found matching your search term.
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- GRID CARDS VIEW --}}
    <div class="um-grid-container" id="cardsView" style="display:none; grid-column:1/3; transition: var(--smooth-transition);">
        @foreach($users as $user)
            @php
                $isOnline = $user->is_online;
                $loginCount = $user->login_count;
                $lastLogin = $user->last_login;
            @endphp
            <div class="um-grid-card um-card-item" style="--user-accent: {{ $user->accent_color ?? '#6366f1' }};" data-search-name="{{ strtolower($user->name) }}" data-search-email="{{ strtolower($user->email) }}" data-search-role="{{ strtolower($user->role) }}">
                <div class="um-card-header">
                    <div class="um-avatar">
                        @if($user->avatar_type === 'upload' && $user->avatar_path)
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" style="width:100%; height:100%; border-radius:inherit; object-fit:cover;">
                        @elseif($user->avatar_type && $user->avatar_type !== 'initial')
                            <img src="{{ asset('img/avatars/' . $user->avatar_type . '.png') }}" alt="{{ $user->name }}" style="width:100%; height:100%; border-radius:inherit; object-fit:cover;">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                        @if($isOnline && $user->is_active)
                            <span class="um-online-dot"></span>
                        @endif
                    </div>
                    <div class="um-card-details">
                        <h4 style="margin: 0; font-size: 16px; font-weight: 800; color: #0f172a;">{{ $user->name }}</h4>
                        <span style="font-size: 12px; color: #94a3b8; display: block; margin-top: 2px; font-weight:500;">ID #{{ $user->id }} · Joined {{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>
                <div class="um-card-meta">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11px; font-weight:700; text-transform:uppercase; color:#94a3b8; letter-spacing:.04em;">Role</span>
                        <span class="um-role-badge {{ $user->role === 'Admin' ? 'role-admin' : 'role-staff' }}" style="padding:4px 10px; font-size:10px;">{{ $user->role }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 8px;">
                        <span style="font-size:11px; font-weight:700; text-transform:uppercase; color:#94a3b8; letter-spacing:.04em;">Status</span>
                        @if($user->is_active)
                            <span class="um-status-badge active" style="padding:3px 10px; font-size:10px;">Active</span>
                        @else
                            <span class="um-status-badge inactive" style="padding:3px 10px; font-size:10px;">Inactive</span>
                        @endif
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 8px;">
                        <span style="font-size:11px; font-weight:700; text-transform:uppercase; color:#94a3b8; letter-spacing:.04em;">Logins</span>
                        <span style="font-weight:800; color:#1e293b; font-size: 13.5px;">{{ $loginCount }} times</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 8px;">
                        <span style="font-size:11px; font-weight:700; text-transform:uppercase; color:#94a3b8; letter-spacing:.04em;">Last Login</span>
                        <span style="font-weight:700; color:#475569; font-size: 12px;">
                            @if($lastLogin)
                                {{ $lastLogin->performed_at->diffForHumans() }}
                            @else
                                Never
                            @endif
                        </span>
                    </div>
                    <div style="margin-top:8px; border-top: 1px dashed #e2e8f0; padding-top: 8px; font-size: 12px; color:#475569; text-align:right; font-weight:500;">
                        {{ $user->email }}
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end; align-items:center; margin-top:auto; gap:6px;">
                    <button type="button" onclick="openActivityModal({{ $user->id }})" class="um-action-btn activity" title="View Activity">
                        <i class="fas fa-chart-line"></i>
                    </button>
                    <button type="button" onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->is_active ? 'true' : 'false' }}, '{{ $user->avatar_type }}', '{{ $user->accent_color }}', '{{ $user->pet_type }}')" class="um-action-btn edit" title="Edit User">
                        <i class="fas fa-pen"></i>
                    </button>
                    @if(auth()->id() !== $user->id)
                        @if($user->is_active)
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;" id="deactivate-form-card-{{ $user->id }}">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDeactivate('card', {{ $user->id }})" class="um-action-btn danger" title="Deactivate"><i class="fas fa-ban"></i></button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('users.reactivate', $user->id) }}" style="display:inline;">
                                @csrf @method('PUT')
                                <button type="submit" class="um-action-btn success" title="Reactivate"><i class="fas fa-undo"></i></button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('users.delete', $user->id) }}" style="display:inline;" id="delete-form-card-{{ $user->id }}">
                            @csrf @method('DELETE')
                            <button type="button" onclick="confirmDelete('card', {{ $user->id }}, '{{ addslashes($user->name) }}')" class="um-action-btn danger" title="Delete Permanently"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    @else
                        <span class="um-you-badge">You</span>
                    @endif
                </div>
                @if($user->pet_type)
                    <div class="um-pet-container">
                        <div class="um-pet" data-pet-type="{{ $user->pet_type }}" style="background-image: url('{{ asset('img/avatars/walk_' . $user->pet_type . '.gif') }}');"></div>
                    </div>
                @endif
            </div>
        @endforeach
        <div id="noResultsCard" style="display:none; grid-column:1/-1; padding:48px; text-align:center; color:#94a3b8; background:#fff; border-radius:20px; border:1px solid var(--glass-border);">
            <i class="fas fa-search" style="font-size:32px;margin-bottom:12px;display:block;opacity:.4;"></i>
            No users found matching your search term.
        </div>
</div>

</div>

{{-- Recent Activity Feed --}}
<div class="card" style="margin-top:20px; border-radius:20px;">
    <div class="card-header" style="background:#fff; border-bottom: 1.5px solid #e2e8f0;">
        <span class="card-title" style="font-weight:800; font-size:16px;"><i class="fas fa-stream" style="color:#f59e0b;margin-right:8px;"></i>Recent System Activity Log</span>
        <span style="margin-left:auto;font-size:12px;color:var(--text-muted);font-weight:700; background:#fff8e6; color:#b45309; padding:4px 12px; border-radius:8px;">Last 15 actions</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="max-height:340px;overflow-y:auto;">
            @forelse($recentActivity as $log)
                <div class="um-activity-item">
                    <div class="um-activity-icon {{ $log->action }}">
                        <i class="fas {{ $log->action === 'login' ? 'fa-sign-in-alt' : ($log->action === 'logout' ? 'fa-sign-out-alt' : ($log->action === 'create' ? 'fa-plus' : ($log->action === 'delete' ? 'fa-trash' : 'fa-pen'))) }}"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;font-size:13.5px;color:#1e293b;">
                            {{ $log->user->name ?? 'Unknown' }}
                            <span style="font-weight:500;color:#64748b;">{{ $log->description }}</span>
                        </div>
                        <div style="font-size:11.5px;color:#94a3b8;margin-top:3px;font-weight:600;">
                            {{ $log->performed_at->diffForHumans() }}
                            @if($log->module)
                                · <span style="font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#6366f1;">{{ $log->module }}</span>
                            @endif
                            · <span style="font-family:monospace; color:#475569;">{{ $log->ip_address }}</span>
                        </div>
                    </div>
                    <span class="um-action-tag {{ $log->action }}">{{ ucfirst($log->action) }}</span>
                </div>
            @empty
                <div style="padding:48px;text-align:center;color:#94a3b8;font-size:14px;">
                    <i class="fas fa-inbox" style="font-size:32px;margin-bottom:12px;display:block;opacity:.4;"></i>
                    No activity recorded yet. Activity will appear here once users start interacting.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Create User Modal — Redesigned --}}
<div class="um-overlay" id="createModal">
    <div class="um-modal" style="max-width:500px;">
        <button type="button" class="um-modal-close" onclick="closeModal('createModal')"><i class="fas fa-times"></i></button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:24px;box-shadow:0 6px 16px rgba(99,102,241,0.25);"><i class="fas fa-user-plus"></i></div>
            <h3 style="font-size:20px;font-weight:800;color:#0f172a;margin:0;">Create New User</h3>
            <p style="font-size:13px;color:#64748b;margin:5px 0 0;font-weight:500;">Add a new system user account</p>
        </div>
        <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-user"></i> Identity</div>
                <div class="um-field-container">
                    <label class="um-floating-label">Full Name <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="text" name="name" class="um-input" placeholder="e.g. John Doe" required autocomplete="off">
                        <i class="fas fa-user input-prefix-icon"></i>
                    </div>
                </div>
                <div class="um-field-container">
                    <label class="um-floating-label">Email Address <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="email" name="email" class="um-input" placeholder="e.g. john@balilihan.gov.ph" required autocomplete="off">
                        <i class="fas fa-envelope input-prefix-icon"></i>
                    </div>
                </div>
            </div>

            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-palette"></i> Personalization</div>
                <div class="um-field-container">
                    <label class="um-floating-label">Profile Avatar</label>
                    <div class="avatar-picker-grid">
                        <label class="avatar-option" title="Default Letter Avatar">
                            <input type="radio" name="avatar_type" value="initial" checked onchange="toggleAvatarUpload(this, 'create')">
                            <div class="avatar-option-preview initial-preview">Aa</div>
                        </label>
                        <label class="avatar-option" title="Cat Preset">
                            <input type="radio" name="avatar_type" value="cat" onchange="toggleAvatarUpload(this, 'create')">
                            <img src="{{ asset('img/avatars/cat.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Dog Preset">
                            <input type="radio" name="avatar_type" value="dog" onchange="toggleAvatarUpload(this, 'create')">
                            <img src="{{ asset('img/avatars/dog.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Capybara Preset">
                            <input type="radio" name="avatar_type" value="capybara" onchange="toggleAvatarUpload(this, 'create')">
                            <img src="{{ asset('img/avatars/capybara.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Monkey Preset">
                            <input type="radio" name="avatar_type" value="monkey" onchange="toggleAvatarUpload(this, 'create')">
                            <img src="{{ asset('img/avatars/monkey.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Upload Custom Photo">
                            <input type="radio" name="avatar_type" value="upload" onchange="toggleAvatarUpload(this, 'create')">
                            <div class="avatar-option-preview upload-preview"><i class="fas fa-camera"></i></div>
                        </label>
                    </div>
                    <div class="avatar-upload-field" id="createAvatarUploadField" style="display:none; margin-top:12px;">
                        <label class="um-floating-label" style="font-size:11px;">Upload Custom Avatar Image</label>
                        <div class="um-input-icon-wrap">
                            <input type="file" name="avatar_upload" accept="image/*" class="um-input" style="padding-top:8px;">
                            <i class="fas fa-upload input-prefix-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="um-field-container">
                    <label class="um-floating-label">Profile Accent Theme</label>
                    <div class="theme-picker-grid">
                        <label class="theme-option" style="--theme-color:#6366f1;" title="Indigo (Default)">
                            <input type="radio" name="accent_color" value="#6366f1" checked>
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#10b981;" title="Emerald Green">
                            <input type="radio" name="accent_color" value="#10b981">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#3b82f6;" title="Ocean Blue">
                            <input type="radio" name="accent_color" value="#3b82f6">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#8b5cf6;" title="Royal Violet">
                            <input type="radio" name="accent_color" value="#8b5cf6">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#f59e0b;" title="Sunset Amber">
                            <input type="radio" name="accent_color" value="#f59e0b">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#f43f5e;" title="Rose Red">
                            <input type="radio" name="accent_color" value="#f43f5e">
                            <span class="theme-color-dot"></span>
                        </label>
                    </div>
                </div>

                <div class="um-field-container" style="margin-bottom:0;">
                    <label class="um-floating-label">Pet Companion</label>
                    <div class="pet-picker-grid">
                        <label class="pet-option">
                            <input type="radio" name="pet_type" value="" checked>
                            <div class="pet-option-preview none-preview">None</div>
                        </label>
                        <label class="pet-option" title="Cat Companion">
                            <input type="radio" name="pet_type" value="cat">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_cat.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Cat</div>
                        </label>
                        <label class="pet-option" title="Capybara Companion">
                            <input type="radio" name="pet_type" value="dog">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_dog.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Capybara</div>
                        </label>
                        <label class="pet-option" title="Dog Companion">
                            <input type="radio" name="pet_type" value="capybara">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_capybara.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Dog</div>
                        </label>
                        <label class="pet-option" title="Monkey Companion">
                            <input type="radio" name="pet_type" value="monkey">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_monkey.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Monkey</div>
                        </label>
                        <label class="pet-option" title="Dino Companion">
                            <input type="radio" name="pet_type" value="dino">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_dino.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Dino</div>
                        </label>
                        <label class="pet-option" title="Rubber Duck Companion">
                            <input type="radio" name="pet_type" value="rubber_duck">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_rubber_duck.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Rubber Duck</div>
                        </label>
                        <label class="pet-option" title="Panda Companion">
                            <input type="radio" name="pet_type" value="panda">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_panda.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Panda</div>
                        </label>
                        <label class="pet-option" title="Totoro Companion">
                            <input type="radio" name="pet_type" value="totoro">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_totoro.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Totoro</div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-lock"></i> Security & Access</div>
                <div class="um-field-container">
                    <label class="um-floating-label">Password <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="password" name="password" class="um-input" placeholder="Min. 6 characters" required minlength="6">
                        <i class="fas fa-key input-prefix-icon"></i>
                    </div>
                </div>
                <div class="um-field-container" style="margin-bottom:0;">
                    <label class="um-floating-label">Role <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <select name="role" class="um-input" style="cursor:pointer;">
                            <option value="Staff">Staff</option>
                            <option value="Admin">Admin</option>
                        </select>
                        <i class="fas fa-shield-alt input-prefix-icon"></i>
                    </div>
                </div>
            </div>
            <button type="submit" class="um-submit-btn" style="background:linear-gradient(135deg,#6366f1,#4f46e5); margin-top:8px;">
                <i class="fas fa-user-plus"></i> Create User Account
            </button>
        </form>
    </div>
</div>

{{-- Edit User Modal — Redesigned --}}
<div class="um-overlay" id="editModal">
    <div class="um-modal" style="max-width:500px;">
        <button type="button" class="um-modal-close" onclick="closeModal('editModal')"><i class="fas fa-times"></i></button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:24px;box-shadow:0 6px 16px rgba(245,158,11,0.25);"><i class="fas fa-user-edit"></i></div>
            <h3 style="font-size:20px;font-weight:800;color:#0f172a;margin:0;">Edit User Account</h3>
            <p style="font-size:13px;color:#64748b;margin:5px 0 0;font-weight:500;">Update account details</p>
        </div>
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-user"></i> Identity</div>
                <div class="um-field-container">
                    <label class="um-floating-label">Full Name <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="text" name="name" id="editName" class="um-input" required autocomplete="off">
                        <i class="fas fa-user input-prefix-icon"></i>
                    </div>
                </div>
                <div class="um-field-container">
                    <label class="um-floating-label">Email Address <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="email" name="email" id="editEmail" class="um-input" required autocomplete="off">
                        <i class="fas fa-envelope input-prefix-icon"></i>
                    </div>
                </div>
            </div>

            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-palette"></i> Personalization</div>
                <div class="um-field-container">
                    <label class="um-floating-label">Profile Avatar</label>
                    <div class="avatar-picker-grid">
                        <label class="avatar-option" title="Default Letter Avatar">
                            <input type="radio" name="avatar_type" id="editAvatarInitial" value="initial" onchange="toggleAvatarUpload(this, 'edit')">
                            <div class="avatar-option-preview initial-preview">Aa</div>
                        </label>
                        <label class="avatar-option" title="Cat Preset">
                            <input type="radio" name="avatar_type" id="editAvatarCat" value="cat" onchange="toggleAvatarUpload(this, 'edit')">
                            <img src="{{ asset('img/avatars/cat.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Dog Preset">
                            <input type="radio" name="avatar_type" id="editAvatarDog" value="dog" onchange="toggleAvatarUpload(this, 'edit')">
                            <img src="{{ asset('img/avatars/dog.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Capybara Preset">
                            <input type="radio" name="avatar_type" id="editAvatarCapybara" value="capybara" onchange="toggleAvatarUpload(this, 'edit')">
                            <img src="{{ asset('img/avatars/capybara.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Monkey Preset">
                            <input type="radio" name="avatar_type" id="editAvatarMonkey" value="monkey" onchange="toggleAvatarUpload(this, 'edit')">
                            <img src="{{ asset('img/avatars/monkey.png') }}" class="avatar-option-preview">
                        </label>
                        <label class="avatar-option" title="Upload Custom Photo">
                            <input type="radio" name="avatar_type" id="editAvatarUpload" value="upload" onchange="toggleAvatarUpload(this, 'edit')">
                            <div class="avatar-option-preview upload-preview"><i class="fas fa-camera"></i></div>
                        </label>
                    </div>
                    <div class="avatar-upload-field" id="editAvatarUploadField" style="display:none; margin-top:12px;">
                        <label class="um-floating-label" style="font-size:11px;">Upload Custom Avatar Image</label>
                        <div class="um-input-icon-wrap">
                            <input type="file" name="avatar_upload" accept="image/*" class="um-input" style="padding-top:8px;">
                            <i class="fas fa-upload input-prefix-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="um-field-container">
                    <label class="um-floating-label">Profile Accent Theme</label>
                    <div class="theme-picker-grid">
                        <label class="theme-option" style="--theme-color:#6366f1;" title="Indigo (Default)">
                            <input type="radio" name="accent_color" id="editThemeIndigo" value="#6366f1">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#10b981;" title="Emerald Green">
                            <input type="radio" name="accent_color" id="editThemeEmerald" value="#10b981">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#3b82f6;" title="Ocean Blue">
                            <input type="radio" name="accent_color" id="editThemeOcean" value="#3b82f6">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#8b5cf6;" title="Royal Violet">
                            <input type="radio" name="accent_color" id="editThemeRoyal" value="#8b5cf6">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#f59e0b;" title="Sunset Amber">
                            <input type="radio" name="accent_color" id="editThemeSunset" value="#f59e0b">
                            <span class="theme-color-dot"></span>
                        </label>
                        <label class="theme-option" style="--theme-color:#f43f5e;" title="Rose Red">
                            <input type="radio" name="accent_color" id="editThemeRose" value="#f43f5e">
                            <span class="theme-color-dot"></span>
                        </label>
                    </div>
                </div>

                <div class="um-field-container" style="margin-bottom:0;">
                    <label class="um-floating-label">Pet Companion</label>
                    <div class="pet-picker-grid">
                        <label class="pet-option">
                            <input type="radio" name="pet_type" id="editPetNone" value="">
                            <div class="pet-option-preview none-preview">None</div>
                        </label>
                        <label class="pet-option" title="Cat Companion">
                            <input type="radio" name="pet_type" id="editPetCat" value="cat">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_cat.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Cat</div>
                        </label>
                        <label class="pet-option" title="Capybara Companion">
                            <input type="radio" name="pet_type" id="editPetDog" value="dog">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_dog.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Capybara</div>
                        </label>
                        <label class="pet-option" title="Dog Companion">
                            <input type="radio" name="pet_type" id="editPetCapybara" value="capybara">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_capybara.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Dog</div>
                        </label>
                        <label class="pet-option" title="Monkey Companion">
                            <input type="radio" name="pet_type" id="editPetMonkey" value="monkey">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_monkey.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Monkey</div>
                        </label>
                        <label class="pet-option" title="Dino Companion">
                            <input type="radio" name="pet_type" id="editPetDino" value="dino">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_dino.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Dino</div>
                        </label>
                        <label class="pet-option" title="Rubber Duck Companion">
                            <input type="radio" name="pet_type" id="editPetRubberDuck" value="rubber_duck">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_rubber_duck.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Rubber Duck</div>
                        </label>
                        <label class="pet-option" title="Panda Companion">
                            <input type="radio" name="pet_type" id="editPetPanda" value="panda">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_panda.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Panda</div>
                        </label>
                        <label class="pet-option" title="Totoro Companion">
                            <input type="radio" name="pet_type" id="editPetTotoro" value="totoro">
                            <div class="pet-option-preview"><img src="{{ asset('img/avatars/walk_totoro.gif') }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;margin-right:4px;"> Totoro</div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="um-form-section">
                <div class="um-form-section-title"><i class="fas fa-lock"></i> Security & Access</div>
                <div class="um-field-container">
                    <label class="um-floating-label">New Password <span style="font-weight:400;color:#94a3b8;text-transform:none;">(leave blank to keep current)</span></label>
                    <div class="um-input-icon-wrap">
                        <input type="password" name="new_password" class="um-input" placeholder="Enter new password if updating">
                        <i class="fas fa-key input-prefix-icon"></i>
                    </div>
                </div>
                <div class="um-field-container">
                    <label class="um-floating-label">Role <span class="required">*</span></label>
                    <div class="um-input-icon-wrap">
                        <select name="role" id="editRole" class="um-input" style="cursor:pointer;">
                            <option value="Staff">Staff</option>
                            <option value="Admin">Admin</option>
                        </select>
                        <i class="fas fa-shield-alt input-prefix-icon"></i>
                    </div>
                </div>
                <div class="um-field-container" style="margin-bottom:0;">
                    <label class="um-checkbox-wrapper">
                        <input type="checkbox" name="is_active" id="editActive" value="1" class="um-checkbox">
                        <span style="font-weight:700; font-size:13px; color:#334155;">Account is active and allowed login access</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="um-submit-btn" style="background:linear-gradient(135deg,#f59e0b,#d97706); margin-top:8px;">
                <i class="fas fa-save"></i> Save Account Updates
            </button>
        </form>
    </div>
</div>

{{-- Activity Log Modal — Wide Half-Screen Panel --}}
<div class="um-overlay" id="activityModal">
    <div class="um-modal um-modal-wide">
        <div id="activityContent">
            <div style="padding:60px;text-align:center;color:#94a3b8;"><i class="fas fa-spinner fa-spin" style="font-size:28px; color:var(--neon-indigo);"></i><p style="margin-top:14px; font-weight:600;">Loading activity data...</p></div>
        </div>
    </div>
</div>

{{-- Custom Confirm Dialog Modal --}}
<div class="um-overlay" id="confirmModal">
    <div class="um-modal" style="max-width: 420px; padding: 32px 24px; text-align: center; border-color: rgba(239, 68, 68, 0.2);">
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #fee2e2; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; color: #ef4444; font-size: 26px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 id="confirmTitle" style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Deactivate Account?</h3>
        <p id="confirmMessage" style="font-size: 14px; color: #64748b; margin: 0 0 28px; line-height: 1.5; font-weight: 500;">Are you sure you want to deactivate this account? The user will immediately lose access to the system.</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button type="button" class="btn btn-outline" onclick="closeConfirm(false)" style="padding: 11px 20px; font-weight: 700; border-radius: 12px; font-size: 14px; flex: 1; border: 1.5px solid #e2e8f0; background: #fff; cursor: pointer;">Cancel</button>
            <button type="button" id="btnConfirmAction" class="btn btn-danger" onclick="closeConfirm(true)" style="padding: 11px 20px; font-weight: 700; border-radius: 12px; font-size: 14px; flex: 1; background: #ef4444; border: none; color: #fff; cursor: pointer; transition: var(--spring-transition);">Deactivate</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@include('users._scripts')
@endpush
