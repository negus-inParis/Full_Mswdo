@extends('layouts.app')
@section('title', 'Beneficiary Workspace — ' . $program->name)

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('programs.show', $program) }}" class="pgm-header-create" style="background:rgba(245,158,11,.08);color:#f59e0b;box-shadow:none;border:1.5px solid rgba(245,158,11,.15);" onmouseover="this.style.background='rgba(245,158,11,.15)';this.style.transform='translateX(-2px)'" onmouseout="this.style.background='rgba(245,158,11,.08)';this.style.transform='none'">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;box-shadow:0 4px 12px rgba(245,158,11,.25);">
        <i class="fas fa-users-cog" style="font-size:16px;"></i>
    </div>
    <div style="flex:1;">
        <h2 style="margin:0;font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.4px;">Beneficiary Workspace</h2>
        <p style="margin:0;font-size:12px;color:#94a3b8;">
            {{ $program->name }}
            <span style="margin-left:6px;padding:2px 8px;border-radius:6px;font-size:10px;font-weight:700;background:rgba(245,158,11,.1);color:#d97706;">
                {{ $program->assistance_mode === 'household' ? '🏠 Household Mode' : '👤 Individual Mode' }}
            </span>
        </p>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/programs.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/programs-workspace.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/programs-strategy.css') }}">
@endpush

@section('content')

<div class="bws" id="workspaceRoot"
     data-program-id="{{ $program->id }}"
     data-program-mode="{{ $program->assistance_mode }}"
     data-enrolled-families="{{ json_encode($enrolledFamilyIds) }}"
     data-enrolled-members="{{ json_encode($enrolledMemberIds) }}"
     data-enrolled-heads="{{ json_encode($enrolledHeadFamilyIds ?? []) }}"
     data-csrf="{{ csrf_token() }}">

    {{-- ════════════════════════════════════════════════════════
         LEFT SIDEBAR — Barangay Navigation
         ════════════════════════════════════════════════════════ --}}
    <div class="bws-sidebar">
        <div class="bws-sidebar-head">
            <div class="bws-sidebar-title"><i class="fas fa-map-marker-alt"></i> Barangays</div>
            <div class="bws-sidebar-search">
                <i class="fas fa-search"></i>
                <input type="text" id="brgyFilter" placeholder="Filter barangays..." autocomplete="off">
            </div>
        </div>
        <div class="bws-sidebar-list" id="brgyList">
            <div class="bws-loading"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════
         MAIN CONTENT — Strategy Bar + Toolbar + Data Grid
         ════════════════════════════════════════════════════════ --}}
    <div class="bws-main">

        {{-- Strategy Selector Bar --}}
        <div class="bws-strategy-bar" id="strategyBar">
            <div class="bws-strategy-label">
                <i class="fas fa-chess-queen"></i> Strategy
            </div>
            <div class="bws-strategy-select">
                <button type="button" class="bws-strategy-btn" id="strategySelectBtn">
                    <div class="strategy-icon" style="background:#3b82f6;">
                        <i class="fas fa-hand-pointer" id="activeStrategyIcon"></i>
                    </div>
                    <span id="activeStrategyLabel">Manual Selection</span>
                    <i class="fas fa-chevron-down strategy-chevron"></i>
                </button>
                <div class="bws-strategy-dropdown" id="strategyDropdown">
                    <div class="bws-strategy-dropdown-head">
                        <h4>Enrollment Strategy</h4>
                        <p>Choose how beneficiaries are selected for this program</p>
                    </div>
                    <div id="strategyDropdownBody"></div>
                </div>
            </div>
            <div class="bws-active-strategy-badge" id="activeStrategyBadge">
                <i class="fas fa-bolt"></i>
                <span>Enroll All</span>
            </div>
            <div class="bws-draft-chip" id="draftChip">
                <i class="fas fa-file-alt"></i> Draft
            </div>
            <button type="button" class="bws-strategy-reset" id="strategyResetBtn" style="display:none;">
                <i class="fas fa-undo"></i> Reset to Manual
            </button>
        </div>

        {{-- Toolbar --}}
        <div class="bws-toolbar">
            <div class="bws-search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="globalSearch" placeholder="Search by name, family ID, barangay, contact..." autocomplete="off">
            </div>

            <div class="bws-toolbar-actions">
                <button type="button" class="bws-btn bws-btn-outline" id="btnSelectAll" title="Select all visible">
                    <i class="fas fa-check-double"></i> Select All
                </button>
                <button type="button" class="bws-btn bws-btn-ghost" id="btnClearSelection" title="Clear selection">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>

            <div class="bws-toolbar-info">
                <span class="bws-info-badge selected" id="badgeSelected">
                    <i class="fas fa-check-circle"></i> <span id="selectedCountTop">0</span> selected
                </span>
                <span class="bws-info-badge total" id="badgeTotal">
                    <i class="fas fa-database"></i> <span id="totalCount">0</span> records
                </span>
            </div>
        </div>

        {{-- Data Grid --}}
        <div class="bws-grid-wrap" id="gridWrap">
            <table class="bws-grid" id="dataGrid">
                <thead>
                    <tr>
                        <th class="col-check">
                            <input type="checkbox" id="checkAll" title="Toggle all visible">
                        </th>
                        <th data-sort="family_id" class="sortable">
                            ID <i class="fas fa-sort sort-icon"></i>
                        </th>
                        <th data-sort="last_name" class="sortable sorted">
                            Name <i class="fas fa-sort-alpha-down sort-icon"></i>
                        </th>
                        <th>Role</th>
                        <th data-sort="barangay" class="sortable">
                            Barangay <i class="fas fa-sort sort-icon"></i>
                        </th>
                        <th data-sort="age" class="sortable">
                            Age <i class="fas fa-sort sort-icon"></i>
                        </th>
                        <th>Sex</th>
                        <th>Members</th>
                        <th>Tags</th>
                        <th>Status</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="gridBody">
                </tbody>
            </table>

            {{-- Empty State --}}
            <div class="bws-empty" id="emptyState" style="display:none;">
                <i class="fas fa-search"></i>
                <div class="bws-empty-title">No records found</div>
                <div class="bws-empty-text">Try adjusting your search or selecting a different barangay.</div>
            </div>

            {{-- Loading --}}
            <div class="bws-loading" id="loadingState">
                <i class="fas fa-spinner fa-spin"></i> Loading records...
            </div>
        </div>

        {{-- Pagination --}}
        <div class="bws-pagination" id="pagination">
            <div class="bws-pagination-info" id="paginationInfo">Showing 0 of 0</div>
            <div class="bws-pagination-btns" id="paginationBtns"></div>
        </div>

        {{-- Selection Summary Bar --}}
        <div class="bws-summary-bar hidden" id="summaryBar">
            <div class="bws-summary-stats">
                <span class="bws-summary-stat">
                    <i class="fas fa-check-circle"></i>
                    <span id="summarySelected">0</span> selected
                </span>
                <span class="bws-summary-stat enrolling">
                    <i class="fas fa-user-plus"></i>
                    <span id="summaryEnrolling">0</span> enrolling
                </span>
                <span class="bws-summary-stat exempted">
                    <i class="fas fa-user-minus"></i>
                    <span id="summaryExempted">0</span> exempted
                </span>
                <span class="bws-summary-stat">
                    <i class="fas fa-home"></i>
                    <span id="summaryHouseholds">0</span> households
                </span>
                <span class="bws-summary-stat">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="summaryBarangays">0</span> barangays
                </span>
            </div>
            <div class="bws-summary-actions">
                <button type="button" class="bws-btn bws-btn-danger" id="btnClearAll">
                    <i class="fas fa-trash-alt"></i> Clear All
                </button>
                <button type="button" class="bws-btn bws-btn-primary" id="btnConfirm">
                    <i class="fas fa-paper-plane"></i> Confirm Enrollment
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════
     CONFIRMATION MODAL
     ════════════════════════════════════════════════════════ --}}
<div class="bws-modal-overlay" id="confirmModal">
    <div class="bws-modal">
        <div class="bws-modal-head">
            <div class="bws-modal-title">Confirm Enrollment</div>
            <div class="bws-modal-subtitle">Review your selections before saving to <strong>{{ $program->name }}</strong></div>
        </div>
        <div class="bws-modal-body">
            <div class="bws-modal-stats" id="confirmStats"></div>
            <div class="bws-modal-warnings" id="confirmWarnings" style="display:none;"></div>
            <div id="confirmList" style="max-height:220px;overflow-y:auto;border:1px solid #f1f5f9;border-radius:8px;"></div>
        </div>
        <div class="bws-modal-foot">
            <button type="button" class="bws-btn bws-btn-outline" onclick="BWSWorkspace.closeConfirmModal()">Cancel</button>
            <button type="button" class="bws-btn bws-btn-primary" id="btnFinalConfirm">
                <i class="fas fa-check"></i> Enroll Beneficiaries
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/programs/workspace.js') }}"></script>
<script src="{{ asset('js/programs/workspace-strategy.js') }}"></script>
@endpush
