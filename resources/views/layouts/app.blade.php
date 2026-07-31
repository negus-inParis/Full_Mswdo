<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SWCMS') — SWCMS | Balilihan, Bohol</title>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}?v={{ time() }}">
    @stack('styles')
</head>
<body>
<div class="app-layout" id="appLayout" data-sidebar="expanded">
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
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                <span class="nav-icon"><i class="fas fa-chart-bar"></i></span><span>Dashboard</span>
            </a>
            <a href="{{ route('faced.index') }}" class="nav-item mod-faced {{ request()->routeIs('faced.*') ? 'active' : '' }}" title="FACED">
                <span class="nav-icon"><i class="fas fa-folder-open"></i></span><span>FACED</span>
            </a>
            <a href="{{ route('aics.index') }}" class="nav-item mod-aics {{ request()->routeIs('aics.*') ? 'active' : '' }}" title="AICS">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span><span>AICS</span>
            </a>
            <a href="{{ route('senior.index') }}" class="nav-item mod-senior {{ request()->routeIs('senior.*') ? 'active' : '' }}" title="Senior Citizen">
                <span class="nav-icon"><i class="fas fa-id-badge"></i></span><span>Senior Citizen</span>
            </a>
            <a href="{{ route('solo-parent.index') }}" class="nav-item mod-solo {{ request()->routeIs('solo-parent.*') ? 'active' : '' }}" title="Solo Parent">
                <span class="nav-icon"><i class="fas fa-file"></i></span><span>Solo Parent</span>
            </a>
            <a href="{{ route('eccd.index') }}" class="nav-item mod-eccd {{ request()->routeIs('eccd.*') ? 'active' : '' }}" title="ECCD">
                <span class="nav-icon"><i class="fas fa-cube"></i></span><span>ECCD</span>
            </a>
            <a href="{{ route('pwd.index') }}" class="nav-item mod-pwd {{ request()->routeIs('pwd.*') ? 'active' : '' }}" title="PWD">
                <span class="nav-icon"><i class="fas fa-wheelchair"></i></span><span>PWD</span>
            </a>
            <a href="{{ route('programs.index') }}" class="nav-item mod-programs {{ request()->routeIs('programs.*') ? 'active' : '' }}" title="Programs & Events">
                <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span><span>Programs & Events</span>
            </a>
            <div class="nav-divider"></div>
            <div class="nav-section-label">Tools</div>
            <a href="{{ route('map.index') }}" class="nav-item mod-map {{ request()->routeIs('map.*') ? 'active' : '' }}" title="Map & Evacuation">
                <span class="nav-icon"><i class="fas fa-map-marked-alt"></i></span><span>Map & Evacuation</span>
            </a>
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}" title="Users & Settings">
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
    <button type="button" class="sidebar-toggle" id="sidebarToggle" title="Toggle sidebar">
        <i class="fas fa-chevron-left"></i>
    </button>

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
<script>
document.addEventListener('input', function (e) {
    const input = e.target;
    if (!input || input.tagName !== 'INPUT' || input.type !== 'text') {
        return;
    }
    if (input.readOnly || input.disabled) {
        return;
    }
    
    const name = (input.name || '').toLowerCase();
    const id = (input.id || '').toLowerCase();
    
    const excludePatterns = [
        /email/i,
        /password/i,
        /phone/i,
        /contact/i,
        /mobile/i,
        /landline/i,
        /tel/i,
        /date/i,
        /dob/i,
        /age/i,
        /income/i,
        /amount/i,
        /cost/i,
        /quantity/i,
        /weight/i,
        /height/i,
        /zipcode/i,
        /zip_code/i,
        /tin/i,
        /sss/i,
        /gsis/i,
        /philhealth/i,
        /pagibig/i,
        /psn/i,
        /control/i,
        /reference/i,
        /case/i,
        /code/i,
        /\bid\b/i,
        /_id$/i,
        /^id_/i,
        /\bno\b/i,
        /_no$/i,
        /\bnum/i
    ];
    
    const shouldExclude = excludePatterns.some(pattern => pattern.test(name) || pattern.test(id));
    if (shouldExclude) {
        return;
    }
    
    const originalValue = input.value;
    const capitalizedValue = originalValue.replace(/(^\w|[\s-]\w)/g, function(match) {
        return match.toUpperCase();
    });
    
    if (originalValue !== capitalizedValue) {
        const selectionStart = input.selectionStart;
        const selectionEnd = input.selectionEnd;
        input.value = capitalizedValue;
        input.setSelectionRange(selectionStart, selectionEnd);
    }
});
</script>
<script src="{{ asset('js/debug.js') }}"></script>
<script src="{{ asset('js/sidebar.js') }}?v={{ time() }}"></script>
@stack('scripts')
</body>
</html>
