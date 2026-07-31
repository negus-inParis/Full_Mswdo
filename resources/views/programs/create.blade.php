@extends('layouts.app')
@section('title', 'Create Program')

@section('page_title')
<div style="display:flex;align-items:center;gap:14px;width:100%;">
    <a href="{{ route('programs.index') }}" class="pgm-header-create" style="background:rgba(245,158,11,.08);color:#f59e0b;box-shadow:none;border:1.5px solid rgba(245,158,11,.15);" onmouseover="this.style.background='rgba(245,158,11,.15)';this.style.transform='translateX(-2px)'" onmouseout="this.style.background='rgba(245,158,11,.08)';this.style.transform='none'">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;box-shadow:0 4px 12px rgba(245,158,11,.25);">
        <i class="fas fa-plus" style="font-size:16px;"></i>
    </div>
    <div>
        <h2 style="margin:0;font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-.4px;">Create Program</h2>
        <p style="margin:0;font-size:12px;color:#94a3b8;">Set up a new assistance program or event</p>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/programs.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/programs-create.css') }}">
@endpush

@section('content')

<form method="POST" action="{{ route('programs.store') }}" enctype="multipart/form-data" id="programForm" class="pgmc-form">
    @csrf

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 1 — Basic Information
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon"><i class="fas fa-info-circle"></i></div>
            <div class="pgmc-section-text">
                <h3>Basic Information</h3>
                <p>Name, type, and purpose of this program</p>
            </div>
        </div>
        <div class="pgmc-section-body">
            <div class="pgmc-grid">
                {{-- Program Name --}}
                <div class="pgmc-group full">
                    <label class="pgmc-label">Program Name <span class="required">*</span></label>
                    <input type="text" name="name" class="pgmc-input @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="--">
                    @error('name') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>

                {{-- Program Type --}}
                <div class="pgmc-group">
                    <label class="pgmc-label">Program Type</label>
                    <input type="text" name="program_type" class="pgmc-input"
                           value="{{ old('program_type') }}"
                           placeholder="e.g. Distribution, Financial"
                           list="programTypes">
                    <datalist id="programTypes">
                        <option value="Distribution">
                        <option value="Financial Assistance">
                        <option value="Medical Assistance">
                        <option value="Relief Operations">
                        <option value="Scholarship">
                        <option value="Livelihood">
                        <option value="Senior Citizen Payout">
                        <option value="Emergency Aid">
                    </datalist>
                    <span class="pgmc-hint">Type freely or pick from suggestions</span>
                </div>

                {{-- Assistance Mode --}}
                <div class="pgmc-group">
                    <label class="pgmc-label">Assistance Mode <span class="required">*</span></label>
                    <select name="assistance_mode" class="pgmc-select @error('assistance_mode') is-invalid @enderror">
                        <option value="household" {{ old('assistance_mode', 'household') === 'household' ? 'selected' : '' }}>
                            🏠 Household (Head of Family only)
                        </option>
                        <option value="individual" {{ old('assistance_mode') === 'individual' ? 'selected' : '' }}>
                            👤 Individual (Per person)
                        </option>
                    </select>
                    <span class="pgmc-hint">Household = one claim per family. Individual = per person.</span>
                    @error('assistance_mode') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>

                {{-- Description --}}
                <div class="pgmc-group full">
                    <label class="pgmc-label">Description</label>
                    <textarea name="description" class="pgmc-textarea"
                              placeholder="Describe the program's purpose, scope, and target beneficiaries...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 2 — Branding & Media
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon"><i class="fas fa-image"></i></div>
            <div class="pgmc-section-text">
                <h3>Branding & Media</h3>
                <p>Banner image, cover photo, and icon for this program</p>
            </div>
        </div>
        <div class="pgmc-section-body">
            <div class="pgmc-grid">
                {{-- Banner Image --}}
                <div class="pgmc-group full">
                    <label class="pgmc-label"><i class="fas fa-panorama" style="color:#94a3b8;"></i> Banner Image</label>
                    <div class="pgmc-img-container" id="bannerContainer">
                        <div class="pgmc-upload-placeholder" id="bannerPlaceholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Click to upload banner image</span>
                            <span style="font-size:10px;opacity:.6;">Drag to reposition after upload</span>
                        </div>
                    </div>
                    <input type="file" name="banner" id="bannerInput" accept="image/*" style="display:none;">
                    <input type="hidden" name="banner_position" id="bannerPositionInput" value="{{ old('banner_position', '{"x":50,"y":50}') }}">
                    @error('banner') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>

                {{-- Cover Photo --}}
                <div class="pgmc-group full">
                    <label class="pgmc-label"><i class="fas fa-image" style="color:#94a3b8;"></i> Cover Photo</label>
                    <div class="pgmc-img-container pgmc-cover" id="coverContainer">
                        <div class="pgmc-upload-placeholder" id="coverPlaceholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Click to upload cover photo</span>
                            <span style="font-size:10px;opacity:.6;">Drag to reposition after upload</span>
                        </div>
                    </div>
                    <input type="file" name="cover" id="coverInput" accept="image/*" style="display:none;">
                    <input type="hidden" name="cover_position" id="coverPositionInput" value="{{ old('cover_position', '{"x":50,"y":50}') }}">
                    @error('cover') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>

                {{-- Icon Picker --}}
                <div class="pgmc-group full">
                    <label class="pgmc-label">Program Icon</label>
                    <span class="pgmc-hint" style="margin-top:0;margin-bottom:8px;">Shown on the program card when no banner is uploaded</span>
                    <input type="hidden" name="icon" id="iconInput" value="{{ old('icon', 'fas fa-hand-holding-heart') }}">
                    <div class="pgmc-icon-grid" id="iconPicker">
                        @php
                            $icons = [
                                'fas fa-hand-holding-heart' => 'Assistance',
                                'fas fa-box-open' => 'Distribution',
                                'fas fa-coins' => 'Financial',
                                'fas fa-heartbeat' => 'Medical',
                                'fas fa-graduation-cap' => 'Education',
                                'fas fa-seedling' => 'Livelihood',
                                'fas fa-home' => 'Housing',
                                'fas fa-utensils' => 'Food',
                                'fas fa-user-shield' => 'Protection',
                                'fas fa-hands-helping' => 'Relief',
                                'fas fa-truck' => 'Delivery',
                                'fas fa-first-aid' => 'Emergency',
                                'fas fa-baby' => 'Children',
                                'fas fa-wheelchair' => 'PWD',
                                'fas fa-user-friends' => 'Community',
                                'fas fa-briefcase-medical' => 'Health',
                            ];
                        @endphp
                        @foreach($icons as $class => $label)
                            <div class="pgmc-icon-option{{ old('icon', 'fas fa-hand-holding-heart') === $class ? ' active' : '' }}"
                                 data-icon="{{ $class }}" title="{{ $label }}">
                                <i class="{{ $class }}"></i>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 3 — Color Theme
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon"><i class="fas fa-palette"></i></div>
            <div class="pgmc-section-text">
                <h3>Color Theme</h3>
                <p>Choose a preset palette or customize colors for this program</p>
            </div>
        </div>
        <div class="pgmc-section-body">
            <div id="themeSelector"></div>

            {{-- Hidden inputs for color + theme_colors --}}
            <input type="hidden" name="color" id="colorInput" value="{{ old('color', '#f59e0b') }}">
            <input type="hidden" name="theme_colors" id="themeColorsInput" value="{{ old('theme_colors') }}">
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         LIVE PREVIEW — Shows how the program card will look
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon" style="background:rgba(99,102,241,.08);color:#6366f1;"><i class="fas fa-eye"></i></div>
            <div class="pgmc-section-text">
                <h3>Live Preview</h3>
                <p>This is how your program card will appear on the listing page</p>
            </div>
        </div>
        <div class="pgmc-section-body" style="display:flex;justify-content:center;padding:30px 28px;background:rgba(248,250,252,.6);">
            <div id="livePreviewCard" class="pgmc-live-preview"></div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 4 — Schedule & Status
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="pgmc-section-text">
                <h3>Schedule & Status</h3>
                <p>Set the program timeline and current status</p>
            </div>
        </div>
        <div class="pgmc-section-body">
            <div class="pgmc-grid">
                <div class="pgmc-group">
                    <label class="pgmc-label">Status <span class="required">*</span></label>
                    <select name="status" class="pgmc-select">
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>📝 Draft</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>✅ Active</option>
                        <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>🔒 Closed</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>📦 Archived</option>
                    </select>
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">Priority <span class="required">*</span></label>
                    <select name="priority" class="pgmc-select">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>🔺 High</option>
                        <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>🚨 Urgent</option>
                    </select>
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">Start Date</label>
                    <input type="date" name="start_date" class="pgmc-input" value="{{ old('start_date') }}" max="9999-12-31">
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">End Date</label>
                    <input type="date" name="end_date" class="pgmc-input" value="{{ old('end_date') }}" max="9999-12-31">
                    @error('end_date') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">Registration Opens</label>
                    <input type="date" name="registration_start" class="pgmc-input" value="{{ old('registration_start') }}" max="9999-12-31">
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">Registration Closes</label>
                    <input type="date" name="registration_end" class="pgmc-input" value="{{ old('registration_end') }}" max="9999-12-31">
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SECTION 5 — Budget & Supplier
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-section">
        <div class="pgmc-section-head">
            <div class="pgmc-section-icon"><i class="fas fa-coins"></i></div>
            <div class="pgmc-section-text">
                <h3>Budget & Supplier</h3>
                <p>Program funding and source of goods or services</p>
            </div>
        </div>
        <div class="pgmc-section-body">
            <div class="pgmc-grid">
                <div class="pgmc-group">
                    <label class="pgmc-label">Budget</label>
                    <div class="pgmc-budget-wrap">
                        <span class="pgmc-budget-symbol">₱</span>
                        <input type="text" name="budget" class="pgmc-input pgmc-budget-input"
                               id="budgetInput"
                               value="{{ old('budget') }}"
                               placeholder="0.00"
                               inputmode="decimal"
                               autocomplete="off">
                    </div>
                    <span class="pgmc-hint">Total program budget allocation</span>
                    @error('budget') <span class="pgmc-error">{{ $message }}</span> @enderror
                </div>
                <div class="pgmc-group">
                    <label class="pgmc-label">Supplier / Donor / Source</label>
                    <input type="text" name="supplier" class="pgmc-input"
                           value="{{ old('supplier') }}"
                           placeholder="--">
                    <span class="pgmc-hint">Vendor, contractor, donor, or source of goods</span>
                </div>
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════════════════════════════════════
         FORM ACTIONS BAR
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="pgmc-actions">
        <div class="pgmc-actions-left">
            <a href="{{ route('programs.index') }}" class="pgmc-btn pgmc-btn-secondary" data-cancel>
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
        <div class="pgmc-actions-right">
            <button type="submit" class="pgmc-btn pgmc-btn-primary">
                <i class="fas fa-check"></i> Create Program
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
{{-- Load modules in order: protection first, then editors, then init --}}
<script src="{{ asset('js/programs/form-protection.js') }}"></script>
<script src="{{ asset('js/programs/image-editor.js') }}"></script>
<script src="{{ asset('js/programs/theme-selector.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Form Protection ──
    PgmFormProtection.init('programForm');

    // ── Banner Editor ──
    PgmImageEditor.init('banner', {
        container:     document.getElementById('bannerContainer'),
        fileInput:     document.getElementById('bannerInput'),
        positionInput: document.getElementById('bannerPositionInput'),
        uploadArea:    document.getElementById('bannerContainer'),
        existingUrl:   null,
        existingPos:   null,
    });

    // ── Cover Editor ──
    PgmImageEditor.init('cover', {
        container:     document.getElementById('coverContainer'),
        fileInput:     document.getElementById('coverInput'),
        positionInput: document.getElementById('coverPositionInput'),
        uploadArea:    document.getElementById('coverContainer'),
        existingUrl:   null,
        existingPos:   null,
    });

    // ── Theme Selector (with onChange callback for live preview) ──
    PgmThemeSelector.init({
        container:   document.getElementById('themeSelector'),
        colorInput:  document.getElementById('colorInput'),
        themeInput:  document.getElementById('themeColorsInput'),
        previewCard: null, // We handle preview ourselves now
        existing:    null,
        onChange:     function (colors) { updateLivePreview(); },
    });

    // ── Budget Formatting ──
    var budgetInput = document.getElementById('budgetInput');
    if (budgetInput) {
        budgetInput.addEventListener('blur', function () {
            var val = this.value.replace(/,/g, '');
            if (val && !isNaN(val)) {
                this.value = parseFloat(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });
        budgetInput.addEventListener('focus', function () {
            this.value = this.value.replace(/,/g, '');
        });
    }

    // ── Icon Picker ──
    var iconPicker = document.getElementById('iconPicker');
    var iconInput  = document.getElementById('iconInput');
    if (iconPicker) {
        iconPicker.querySelectorAll('.pgmc-icon-option').forEach(function (opt) {
            opt.addEventListener('click', function () {
                iconPicker.querySelectorAll('.pgmc-icon-option').forEach(function (o) { o.classList.remove('active'); });
                opt.classList.add('active');
                iconInput.value = opt.getAttribute('data-icon');
                updateLivePreview();
            });
        });
    }

    // ── Date Year Capping (4 digits max) ──
    document.querySelectorAll('input[type="date"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (this.value) {
                var parts = this.value.split('-');
                if (parts[0] && parts[0].length > 4) {
                    parts[0] = parts[0].substring(0, 4);
                    this.value = parts.join('-');
                }
            }
        });
    });

    // ════════════════════════════════════════════════════════════
    // LIVE PREVIEW — Full-width realistic program card
    // ════════════════════════════════════════════════════════════
    var previewEl = document.getElementById('livePreviewCard');
    var bannerDataUrl = null;

    // Track banner image changes for the preview
    document.getElementById('bannerInput').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                bannerDataUrl = e.target.result;
                updateLivePreview();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Track text input changes for preview
    var nameInput = document.querySelector('input[name="name"]');
    var typeInput = document.querySelector('input[name="program_type"]');
    var modeSelect = document.querySelector('select[name="assistance_mode"]');
    var statusSelect = document.querySelector('select[name="status"]');

    if (nameInput) nameInput.addEventListener('input', updateLivePreview);
    if (typeInput) typeInput.addEventListener('input', updateLivePreview);
    if (modeSelect) modeSelect.addEventListener('change', updateLivePreview);
    if (statusSelect) statusSelect.addEventListener('change', updateLivePreview);

    function updateLivePreview() {
        if (!previewEl) return;

        // Gather current form values
        var name = (nameInput && nameInput.value) || 'Program Name';
        var type = (typeInput && typeInput.value) || 'Program';
        var mode = modeSelect ? modeSelect.value : 'household';
        var modeLabel = mode === 'household' ? '🏠 Household' : '👤 Individual';
        var status = statusSelect ? statusSelect.value : 'draft';
        var statusLabels = { draft: '📝 Draft', active: '✅ Active', closed: '🔒 Closed', archived: '📦 Archived' };
        var statusLabel = statusLabels[status] || status;
        var icon = iconInput ? iconInput.value : 'fas fa-hand-holding-heart';

        // Get theme colors
        var colorInput = document.getElementById('colorInput');
        var themeInput = document.getElementById('themeColorsInput');
        var primary = '#f59e0b', secondary = '#fbbf24', accent = '#fef3c7';

        if (themeInput && themeInput.value) {
            try {
                var tc = JSON.parse(themeInput.value);
                primary = tc.primary || primary;
                secondary = tc.secondary || secondary;
                accent = tc.accent || accent;
            } catch (e) {}
        } else if (colorInput && colorInput.value) {
            primary = colorInput.value;
        }

        // Build the preview card HTML
        var bannerHtml;
        if (bannerDataUrl) {
            bannerHtml = '<div class="pgmc-lp-banner" style="background:linear-gradient(135deg,' + primary + '22,' + secondary + '15);">' +
                '<img src="' + bannerDataUrl + '" style="width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;">' +
                '<div style="position:absolute;bottom:0;left:0;right:0;height:50px;background:linear-gradient(to top,rgba(0,0,0,.35),transparent);"></div>' +
                '<span class="pgmc-lp-status" style="background:' + primary + ';">' + statusLabel + '</span>' +
            '</div>';
        } else {
            bannerHtml = '<div class="pgmc-lp-banner" style="background:linear-gradient(135deg,' + primary + ',' + secondary + ');">' +
                '<div class="pgmc-lp-icon-wrap">' +
                    '<div class="pgmc-lp-icon" style="background:rgba(255,255,255,.92);color:' + primary + ';"><i class="' + icon + '"></i></div>' +
                '</div>' +
                '<span class="pgmc-lp-status" style="background:rgba(255,255,255,.2);backdrop-filter:blur(6px);">' + statusLabel + '</span>' +
            '</div>';
        }

        previewEl.innerHTML =
            bannerHtml +
            '<div class="pgmc-lp-body">' +
                '<div class="pgmc-lp-type" style="color:' + primary + ';">' + _esc(type.toUpperCase()) + '</div>' +
                '<div class="pgmc-lp-title">' + _esc(name || 'Untitled Program') + '</div>' +
                '<div class="pgmc-lp-meta">' +
                    '<span class="pgmc-lp-tag" style="background:' + accent + ';color:' + primary + ';"><i class="fas fa-users"></i> 0 beneficiaries</span>' +
                    '<span class="pgmc-lp-tag" style="background:' + accent + ';color:' + primary + ';">' + modeLabel + '</span>' +
                '</div>' +
            '</div>' +
            '<div class="pgmc-lp-footer" style="border-top:1px solid ' + accent + ';">' +
                '<span class="pgmc-lp-btn" style="background:' + accent + ';color:' + primary + ';"><i class="fas fa-eye"></i> View</span>' +
                '<span class="pgmc-lp-btn" style="background:' + primary + ';color:#fff;"><i class="fas fa-edit"></i> Edit</span>' +
            '</div>';
    }

    function _esc(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // Initial render
    updateLivePreview();
});
</script>
@endpush
