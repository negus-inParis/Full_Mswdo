<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SWCMS') — SWCMS | Balilihan, Bohol</title>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/swcms.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="s-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="s-text">
                    <h2>SWCMS</h2>
                    <p>Balilihan, Bohol</p>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Navigation</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-chart-bar"></i></span><span>Dashboard</span>
            </a>
            <a href="{{ route('faced.index') }}" class="nav-item mod-faced {{ request()->routeIs('faced.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-folder-open"></i></span><span>FACED</span>
            </a>
            <a href="{{ route('aics.index') }}" class="nav-item mod-aics {{ request()->routeIs('aics.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span><span>AICS</span>
            </a>
            <a href="{{ route('senior.index') }}" class="nav-item mod-senior {{ request()->routeIs('senior.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-id-badge"></i></span><span>Senior Citizen</span>
            </a>
            <a href="{{ route('solo-parent.index') }}" class="nav-item mod-solo {{ request()->routeIs('solo-parent.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file"></i></span><span>Solo Parent</span>
            </a>
            <a href="{{ route('eccd.index') }}" class="nav-item mod-eccd {{ request()->routeIs('eccd.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-cube"></i></span><span>ECCD</span>
            </a>
            <a href="{{ route('pwd.index') }}" class="nav-item mod-pwd {{ request()->routeIs('pwd.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-wheelchair"></i></span><span>PWD</span>
            </a>
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-cog"></i></span><span>Users & Settings</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
                    @csrf
                    <button type="submit" class="btn-logout" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar no-print">
            <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
        </header>

        <div class="page-content">
            @if(session('success'))
                <div class="toast-notification toast-success" id="toastSuccess">
                    <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="toast-body">
                        <strong>Success!</strong>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
                <script>setTimeout(function(){ var t = document.getElementById('toastSuccess'); if(t) t.style.opacity='0'; setTimeout(function(){ if(t) t.remove(); }, 400); }, 4000);</script>
            @endif
            @if(session('error'))
                <div class="toast-notification toast-error" id="toastError">
                    <div class="toast-icon"><i class="fas fa-times-circle"></i></div>
                    <div class="toast-body">
                        <strong>Error!</strong>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
                <script>setTimeout(function(){ var t = document.getElementById('toastError'); if(t) t.style.opacity='0'; setTimeout(function(){ if(t) t.remove(); }, 400); }, 4000);</script>
            @endif
            @if($errors->any())
                <div class="toast-notification toast-error">
                    <div class="toast-icon"><i class="fas fa-exclamation-circle"></i></div>
                    <div class="toast-body">
                        <strong>Validation Error</strong>
                        <span>@foreach($errors->all() as $e){{ $e }} @endforeach</span>
                    </div>
                    <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
