@extends('layouts.app')
@section('title', 'Programs & Events')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <div style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;box-shadow:0 4px 12px rgba(245,158,11,.25);">
        <i class="fas fa-calendar-alt" style="font-size:18px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.4px;">Programs & Events</h2>
        <p style="margin:0;font-size:12px;color:#94a3b8;">Manage government assistance programs and distributions</p>
    </div>
    {{-- Only show create button in header when programs exist --}}
    @if($stats['total'] > 0 && auth()->user()->isAdmin())
        <a href="{{ route('programs.create') }}" class="pgm-header-create">
            <i class="fas fa-plus"></i> New Program
        </a>
    @endif
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/programs.css') }}">
@endpush

@section('content')

@if($stats['total'] > 0)
    {{-- ═══════════════════════════════════════════════════════════
         HAS PROGRAMS — Show full dashboard
         ═══════════════════════════════════════════════════════════ --}}

    {{-- ── STATS ROW ── --}}
    <div class="pgm-stats">
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon total"><i class="fas fa-layer-group"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $stats['total'] }}</div>
                <div class="pgm-stat-label">Total Programs</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon active"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $stats['active'] }}</div>
                <div class="pgm-stat-label">Active</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon draft"><i class="fas fa-pencil-alt"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $stats['draft'] }}</div>
                <div class="pgm-stat-label">Drafts</div>
            </div>
        </div>
        <div class="pgm-stat-card">
            <div class="pgm-stat-icon closed"><i class="fas fa-archive"></i></div>
            <div>
                <div class="pgm-stat-value">{{ $stats['closed'] }}</div>
                <div class="pgm-stat-label">Closed</div>
            </div>
        </div>
    </div>

    {{-- ── TOOLBAR ── --}}
    <div class="pgm-toolbar-wrap">
        <div class="pgm-search-box">
            <i class="fas fa-search pgm-search-icon"></i>
            <form method="GET" action="{{ route('programs.index') }}" id="pgmSearchForm">
                <input type="text" name="search" class="pgm-search-input"
                       placeholder="Search programs by name, type..."
                       value="{{ request('search') }}"
                       onkeydown="if(event.key==='Enter'){this.form.submit();}">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>
            @if(request('search'))
                <a href="{{ route('programs.index', request()->except('search', 'page')) }}" class="pgm-search-clear" title="Clear search">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
        <div class="pgm-filter-group">
            <a href="{{ route('programs.index', request()->except('status', 'page')) }}"
               class="pgm-filter-pill {{ !request('status') ? 'active' : '' }}">
                All
            </a>
            <a href="{{ route('programs.index', array_merge(request()->except('page'), ['status' => 'active'])) }}"
               class="pgm-filter-pill {{ request('status') === 'active' ? 'active' : '' }}">
                <span class="pgm-filter-dot" style="background:#10b981;"></span> Active
            </a>
            <a href="{{ route('programs.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}"
               class="pgm-filter-pill {{ request('status') === 'draft' ? 'active' : '' }}">
                <span class="pgm-filter-dot" style="background:#6366f1;"></span> Draft
            </a>
            <a href="{{ route('programs.index', array_merge(request()->except('page'), ['status' => 'closed'])) }}"
               class="pgm-filter-pill {{ request('status') === 'closed' ? 'active' : '' }}">
                <span class="pgm-filter-dot" style="background:#ef4444;"></span> Closed
            </a>
        </div>
    </div>

    {{-- ── PROGRAM CARDS GRID ── --}}
    @if($programs->count() > 0)
        <div class="pgm-grid">
            @foreach($programs as $program)
                <a href="{{ route('programs.show', $program) }}" class="pgm-card" style="text-decoration:none;">
                    {{-- Banner --}}
                    <div class="pgm-card-banner" @if($program->color) style="background:linear-gradient(135deg, {{ $program->color }}30, {{ $program->color }}08);" @endif>
                        @if($program->banner_url)
                            <img src="{{ $program->banner_url }}" alt="{{ $program->name }}" loading="lazy">
                        @else
                            <div class="pgm-card-icon-wrap">
                                <div class="pgm-card-icon" @if($program->color) style="color:{{ $program->color }};background:{{ $program->color }}15;" @endif>
                                    <i class="{{ $program->icon ?? 'fas fa-hand-holding-heart' }}"></i>
                                </div>
                            </div>
                        @endif

                        {{-- Status badge --}}
                        <span class="pgm-card-status {{ $program->status }}">{{ ucfirst($program->status) }}</span>

                        {{-- Priority badge (only for high/urgent) --}}
                        @if(in_array($program->priority, ['high', 'urgent']))
                            <span class="pgm-priority {{ $program->priority }}">
                                <i class="fas fa-{{ $program->priority === 'urgent' ? 'exclamation-triangle' : 'arrow-up' }}"></i>
                                {{ ucfirst($program->priority) }}
                            </span>
                        @endif

                        {{-- Banner overlay gradient for readability --}}
                        <div class="pgm-card-banner-overlay"></div>
                    </div>

                    {{-- Body --}}
                    <div class="pgm-card-body">
                        @if($program->program_type)
                            <div class="pgm-card-type" @if($program->color) style="color:{{ $program->color }};" @endif>{{ $program->program_type }}</div>
                        @endif
                        <h3 class="pgm-card-title">{{ $program->name }}</h3>
                        <p class="pgm-card-desc">{{ $program->description ?? 'No description provided.' }}</p>

                        <div class="pgm-card-meta">
                            <span class="pgm-meta-item beneficiary-count">
                                <i class="fas fa-users"></i> {{ $program->beneficiaries_count ?? 0 }}
                            </span>
                            @if($program->start_date)
                                <span class="pgm-meta-item">
                                    <i class="fas fa-calendar"></i> {{ $program->start_date->format('M d, Y') }}
                                </span>
                            @endif
                            <span class="pgm-meta-item pgm-meta-mode">
                                <i class="fas fa-{{ $program->assistance_mode === 'household' ? 'home' : 'user' }}"></i>
                                {{ ucfirst($program->assistance_mode) }}
                            </span>
                        </div>
                    </div>

                    {{-- Hover reveal footer --}}
                    <div class="pgm-card-footer">
                        <span class="pgm-card-action primary"><i class="fas fa-arrow-right"></i> Open Program</span>
                        @if(auth()->user()->isAdmin())
                            <span class="pgm-card-action" onclick="event.preventDefault();window.location='{{ route('programs.edit', $program) }}';">
                                <i class="fas fa-pen"></i> Edit
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($programs->hasPages())
            <div class="pgm-pagination">
                {{ $programs->links() }}
            </div>
        @endif
    @else
        {{-- Search/filter returned no results --}}
        <div class="pgm-empty">
            <div class="pgm-empty-icon"><i class="fas fa-search"></i></div>
            <div class="pgm-empty-title">No matching programs</div>
            <p class="pgm-empty-desc">Try adjusting your search term or status filter.</p>
            <a href="{{ route('programs.index') }}" class="pgm-btn pgm-btn-secondary" style="display:inline-flex;">
                <i class="fas fa-times"></i> Clear Filters
            </a>
        </div>
    @endif

@else
    {{-- ═══════════════════════════════════════════════════════════
         NO PROGRAMS — Show welcome/onboarding empty state
         ═══════════════════════════════════════════════════════════ --}}
    <div class="pgm-welcome">
        <div class="pgm-welcome-glow"></div>
        <div class="pgm-welcome-content">
            <div class="pgm-welcome-icon-ring">
                <div class="pgm-welcome-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
            <h2 class="pgm-welcome-title">Programs & Events</h2>
            <p class="pgm-welcome-desc">
                Create and manage government assistance programs — from rice distributions to financial aid, scholarships, and emergency relief. Track beneficiaries, process claims, and maintain a complete record per household.
            </p>
            <div class="pgm-welcome-features">
                <div class="pgm-welcome-feature">
                    <i class="fas fa-users"></i>
                    <span>Enroll from FACED Registry</span>
                </div>
                <div class="pgm-welcome-feature">
                    <i class="fas fa-check-double"></i>
                    <span>Track claim statuses</span>
                </div>
                <div class="pgm-welcome-feature">
                    <i class="fas fa-file-export"></i>
                    <span>Export beneficiary lists</span>
                </div>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('programs.create') }}" class="pgm-welcome-cta">
                    <i class="fas fa-plus"></i> Create Your First Program
                </a>
            @else
                <p style="font-size:12px;color:#94a3b8;margin-top:20px;">
                    <i class="fas fa-lock" style="margin-right:4px;"></i>
                    Contact an administrator to create programs.
                </p>
            @endif
        </div>
    </div>
@endif

@endsection
