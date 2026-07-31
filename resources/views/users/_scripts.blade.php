<script>
// =========================================================================
// PRELOAD COMPANION PET GIFS (Prevents Flickering/Swapping Delays)
// =========================================================================
var _preloadedPetImages = [];
(function preloadPetGifs() {
    var types = ['dog', 'cat', 'capybara', 'monkey', 'dino', 'rubber_duck', 'panda', 'totoro'];
    var states = ['walk', 'idle', 'lie'];
    types.forEach(function(t) {
        states.forEach(function(s) {
            if (t === 'rubber_duck' && s === 'walk') {
                ['plain', 'speaker', 'pilot', 'fast'].forEach(function(form) {
                    var img = new Image();
                    img.src = '/img/avatars/walk_rubber_duck_' + form + '.gif';
                    _preloadedPetImages.push(img);
                });
            } else {
                var img = new Image();
                img.src = '/img/avatars/' + s + '_' + t + '.gif';
                _preloadedPetImages.push(img);
            }
        });
    });
    // Preload cat extra gifs
    ['climb', 'wallgrab', 'fall', 'land', 'swipe', 'with_ball'].forEach(function(s) {
        var img = new Image();
        img.src = '/img/avatars/' + s + '_cat.gif';
        _preloadedPetImages.push(img);
    });
    // Preload totoro extra gifs
    ['wallclimb', 'wallgrab', 'fall_from_grab', 'land', 'swipe', 'with_ball', 'jump'].forEach(function(s) {
        var img = new Image();
        img.src = '/img/avatars/' + s + '_totoro.gif';
        _preloadedPetImages.push(img);
    });
})();

// =========================================================================
// GLOBAL VIEW STATE & LOCALSTORAGE PREFERENCE
// =========================================================================

/**
 * Switch the display mode between List (Table) and Grid (Cards).
 * Persists the user preference in localStorage.
 *
 * @param {string} view - 'list' or 'grid'
 */
function setView(view) {
    var tableView = document.getElementById('tableView');
    var cardsView = document.getElementById('cardsView');
    var btnListView = document.getElementById('btnListView');
    var btnGridView = document.getElementById('btnGridView');
    
    if (view === 'list') {
        tableView.style.display = 'block';
        cardsView.style.display = 'none';
        btnListView.classList.add('active');
        btnGridView.classList.remove('active');
    } else {
        tableView.style.display = 'none';
        cardsView.style.display = 'grid';
        btnListView.classList.remove('active');
        btnGridView.classList.add('active');
    }
    
    localStorage.setItem('umViewPreference', view);
    
    // Refresh search metrics
    handleSearch();
}

// =========================================================================
// REAL-TIME SEARCH FILTER
// =========================================================================

/**
 * Filter users table rows and grid cards dynamically as the user types.
 * Triggers on every keystroke on the search input.
 */
function handleSearch() {
    var query = document.getElementById('umSearch').value.trim().toLowerCase();
    
    // 1. Search in Table View
    var tableRows = document.querySelectorAll('.um-table-row');
    var matchedTableCount = 0;
    tableRows.forEach(function(row) {
        var name = row.getAttribute('data-search-name') || '';
        var email = row.getAttribute('data-search-email') || '';
        var role = row.getAttribute('data-search-role') || '';
        
        if (name.includes(query) || email.includes(query) || role.includes(query)) {
            row.style.display = '';
            matchedTableCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    var noResultsRow = document.getElementById('noResultsRow');
    if (matchedTableCount === 0 && tableRows.length > 0) {
        noResultsRow.style.display = '';
    } else {
        noResultsRow.style.display = 'none';
    }
    
    // 2. Search in Grid Cards View
    var gridCards = document.querySelectorAll('.um-card-item');
    var matchedCardCount = 0;
    gridCards.forEach(function(card) {
        var name = card.getAttribute('data-search-name') || '';
        var email = card.getAttribute('data-search-email') || '';
        var role = card.getAttribute('data-search-role') || '';
        
        if (name.includes(query) || email.includes(query) || role.includes(query)) {
            card.style.display = '';
            matchedCardCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    var noResultsCard = document.getElementById('noResultsCard');
    if (matchedCardCount === 0 && gridCards.length > 0) {
        noResultsCard.style.display = 'grid';
    } else {
        noResultsCard.style.display = 'none';
    }

    // 3. Update active counts
    var currentView = localStorage.getItem('umViewPreference') || 'list';
    var matchedCount = currentView === 'list' ? matchedTableCount : matchedCardCount;
    var badge = document.getElementById('userCountBadge');
    
    if (query.length > 0) {
        badge.innerText = matchedCount + ' of ' + tableRows.length + ' found';
        badge.style.background = '#eef2ff';
        badge.style.color = '#4338ca';
    } else {
        badge.innerText = tableRows.length + ' total';
        badge.style.background = '#f1f5f9';
        badge.style.color = 'var(--text-muted)';
    }
}

// =========================================================================
// CUSTOM DIALOG CONFIRMATION (SHAKE EFFECT ON OVERLAY CLICK)
// =========================================================================

var confirmCallback = null;

/**
 * Show a modern custom confirmation overlay.
 *
 * @param {string}   title      - Large bold heading text
 * @param {string}   message    - Descriptive warning message
 * @param {string}   confirmBtn - Label of the confirmation button
 * @param {function} callback   - Function to execute if confirmed
 */
function showConfirm(title, message, confirmBtn, callback) {
    document.getElementById('confirmTitle').innerText = title;
    document.getElementById('confirmMessage').innerText = message;
    
    var confirmBtnEl = document.getElementById('btnConfirmAction');
    confirmBtnEl.innerText = confirmBtn;
    
    confirmCallback = callback;
    document.getElementById('confirmModal').classList.add('show');
}

/**
 * Close confirm overlay and trigger callback if approved.
 *
 * @param {boolean} approved - True if confirm clicked, false otherwise
 */
function closeConfirm(approved) {
    document.getElementById('confirmModal').classList.remove('show');
    if (approved && confirmCallback) {
        confirmCallback();
    }
    confirmCallback = null;
}

/**
 * Triggers when clicking "Deactivate" button. 
 * Replaces the default javascript confirm().
 *
 * @param {string} context - 'row' or 'card' depending on view
 * @param {number} userId  - Target user's database ID
 */
function confirmDeactivate(context, userId) {
    var formId = 'deactivate-form-' + context + '-' + userId;
    
    showConfirm(
        'Deactivate User Account?',
        'Are you sure you want to deactivate this account? The user will immediately lose access to the system and be signed out of any active sessions.',
        'Deactivate User',
        function() {
            document.getElementById(formId).submit();
        }
    );
}

/**
 * Triggers when clicking "Delete Permanently" button.
 *
 * @param {string} context - 'row' or 'card' depending on view
 * @param {number} userId  - Target user's database ID
 * @param {string} name    - Target user's name
 */
function confirmDelete(context, userId, name) {
    var formId = 'delete-form-' + context + '-' + userId;
    
    showConfirm(
        'Delete User Account Permanently?',
        'Are you sure you want to permanently delete the user account for "' + name + '"? This will remove all their personal data and active settings from the system. This action CANNOT be undone.',
        'Delete User Permanently',
        function() {
            document.getElementById(formId).submit();
        }
    );
}

// =========================================================================
// MODAL FORMS MANAGEMENT
// =========================================================================

/**
 * Open the "Create New User" modal.
 */
function openCreateModal() {
    // Reset Create form personalization fields to defaults
    var defaultAvatar = document.querySelector('#createModal [name="avatar_type"][value="initial"]');
    if (defaultAvatar) {
        defaultAvatar.checked = true;
        toggleAvatarUpload(defaultAvatar, 'create');
    }
    var defaultTheme = document.querySelector('#createModal [name="accent_color"][value="#6366f1"]');
    if (defaultTheme) defaultTheme.checked = true;
    var defaultPet = document.querySelector('#createModal [name="pet_type"][value=""]');
    if (defaultPet) defaultPet.checked = true;

    document.getElementById('createModal').classList.add('show');
}

/**
 * Helper to show/hide the custom file upload field depending on avatar selection.
 */
function toggleAvatarUpload(elem, context) {
    var field = document.getElementById(context + 'AvatarUploadField');
    if (field) {
        field.style.display = (elem.value === 'upload') ? 'block' : 'none';
    }
}

/**
 * Open the "Edit User" modal pre-filled with the given user's data.
 */
function openEditModal(id, name, email, role, isActive, avatarType, accentColor, petType) {
    document.getElementById('editForm').action = '/users/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value = role;
    document.getElementById('editActive').checked = isActive;
    
    var pwField = document.getElementById('editForm').querySelector('[name="new_password"]');
    if (pwField) pwField.value = '';

    // Pre-fill Personalization Choices
    var avatarRadio = document.querySelector('#editModal [name="avatar_type"][value="' + (avatarType || 'initial') + '"]');
    if (avatarRadio) {
        avatarRadio.checked = true;
        toggleAvatarUpload(avatarRadio, 'edit');
    } else {
        // Fallback
        var initRadio = document.querySelector('#editModal [name="avatar_type"][value="initial"]');
        if (initRadio) {
            initRadio.checked = true;
            toggleAvatarUpload(initRadio, 'edit');
        }
    }
    
    var accentRadio = document.querySelector('#editModal [name="accent_color"][value="' + (accentColor || '#6366f1') + '"]');
    if (accentRadio) {
        accentRadio.checked = true;
    }
    
    var petRadio = document.querySelector('#editModal [name="pet_type"][value="' + (petType || '') + '"]');
    if (petRadio) {
        petRadio.checked = true;
    }
    
    document.getElementById('editModal').classList.add('show');
}

/**
 * Close any standard modal by ID.
 */
function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}

// =========================================================================
// ACTIVITY LOG TIMELINE — WIDE PANEL WITH DONUT CHART & FILTER
// =========================================================================

// Persistent state for the currently active filter & log data
var _activityLogs = [];
var _activeFilter = 'all';

/**
 * Open the activity inspector and fetch records via AJAX.
 *
 * @param {number} userId - Database ID of the user to inspect
 */
function openActivityModal(userId) {
    var modal   = document.getElementById('activityModal');
    var content = document.getElementById('activityContent');

    _activeFilter = 'all';
    modal.classList.add('show');
    content.innerHTML = '<div style="padding:60px;text-align:center;color:#94a3b8;">'
        + '<i class="fas fa-spinner fa-spin" style="font-size:28px; color:var(--neon-indigo);"></i>'
        + '<p style="margin-top:14px; font-weight:600;">Loading activity data...</p></div>';

    fetch('/users/' + userId + '/activity-logs')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            _activityLogs = data.logs || [];
            content.closest('.um-modal').setAttribute('style', '--user-accent: ' + (data.user.accent_color || '#6366f1') + ';');
            renderActivityModal(content, data);
        })
        .catch(function() {
            content.innerHTML = '<div style="padding:60px;text-align:center;color:#ef4444;">'
                + '<i class="fas fa-exclamation-triangle" style="font-size:28px;"></i>'
                + '<p style="margin-top:14px; font-weight:600;">Failed to retrieve user logs.</p></div>';
        });
}







/**
 * Set the active filter, re-render the timeline section only.
 */
function setActivityFilter(filterKey) {
    _activeFilter = (filterKey === _activeFilter) ? 'all' : filterKey;
    
    // Update legend pills active state
    document.querySelectorAll('.um-legend-pill').forEach(function(pill) {
        var key = pill.getAttribute('data-filter');
        if (key === _activeFilter) {
            pill.classList.add('active');
        } else {
            pill.classList.remove('active');
        }
    });
    
    // Update filter label
    var filterLabel = document.getElementById('actFilterLabel');
    if (filterLabel) {
        filterLabel.textContent = _activeFilter === 'all' ? 'Showing All' : _activeFilter.charAt(0).toUpperCase() + _activeFilter.slice(1) + 's only';
    }
    
    // Filter and re-render timeline entries
    var timelineWrap = document.getElementById('actTimelineList');
    if (!timelineWrap) return;
    
    var filtered = _activeFilter === 'all'
        ? _activityLogs
        : _activityLogs.filter(function(log) { return log.action === _activeFilter; });
    
    timelineWrap.innerHTML = renderTimelineEntries(filtered);
}

/**
 * Generate timeline entry HTML from a filtered log array.
 */
function renderTimelineEntries(logs) {
    if (logs.length === 0) {
        return '<div class="um-empty-timeline">'
            + '<i class="fas fa-filter"></i>'
            + 'No ' + (_activeFilter === 'all' ? '' : _activeFilter + ' ') + 'actions logged for this account.</div>';
    }
    
    var actionIcons = { login: 'fa-sign-in-alt', logout: 'fa-sign-out-alt', create: 'fa-plus-circle', update: 'fa-pen', 'delete': 'fa-trash-alt' };
    var actionColors = { login: '#10b981', logout: '#64748b', create: '#6366f1', update: '#f59e0b', 'delete': '#ef4444' };
    
    var html = '<div class="um-timeline">';
    logs.forEach(function(log) {
        var icon = actionIcons[log.action] || 'fa-dot-circle';
        var color = actionColors[log.action] || '#64748b';
        
        html += '<div class="um-timeline-entry">';
        html += '<div class="um-timeline-dot" style="border-color:' + color + ';"></div>';
        html += '<div class="um-timeline-body">';
        html += '<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">';
        html += '<div style="font-weight:700;color:#1e293b;font-size:13px;line-height:1.4;">' + escapeHtml(log.description || log.action) + '</div>';
        html += '<span class="um-action-tag ' + log.action + '" style="font-size:9px;padding:3px 10px;">' + log.action.toUpperCase() + '</span>';
        html += '</div>';
        html += '<div style="font-size:11px;color:#94a3b8;margin-top:6px;font-weight:600;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">';
        html += '<span><i class="far fa-clock"></i> ' + escapeHtml(log.time_ago) + '</span>';
        if (log.module) {
            html += '<span style="background:#eef2ff;color:#4f46e5;padding:2px 7px;border-radius:5px;font-size:9.5px;font-weight:700;">' + log.module.toUpperCase() + '</span>';
        }
        html += '<span style="font-family:monospace;color:#64748b;"><i class="fas fa-desktop" style="margin-right:2px;"></i>' + escapeHtml(log.ip_address) + '</span>';
        html += '</div>';
        html += '<div style="font-size:10px;color:#b0b8c4;margin-top:3px;font-weight:500;">' + escapeHtml(log.performed_at) + '</div>';
        html += '</div>';
        html += '</div>';
    });
    html += '</div>';
    return html;
}


/**
 * Renders the full interactive wide user profile panel with donut chart.
 */
function renderActivityModal(container, data) {
    var html = '';

    // --- Gradient Header ---
    var avatarLetter = data.user.name.charAt(0).toUpperCase();
    var headerAccent = data.user.accent_color || '#6366f1';
    html += '<div class="um-act-header" style="background: linear-gradient(135deg, ' + headerAccent + ' 0%, color-mix(in srgb, ' + headerAccent + ' 75%, #000) 50%, color-mix(in srgb, ' + headerAccent + ' 50%, #7c3aed) 100%);">';
    html += '<button type="button" class="um-modal-close" onclick="closeModal(\'activityModal\')" style="border-color:rgba(255,255,255,0.25);background:rgba(255,255,255,0.15);color:#fff;"><i class="fas fa-times"></i></button>';
    html += '<div class="um-act-header-inner">';
    html += '<div class="um-act-avatar">';
    if (data.user.avatar_url) {
        html += '<img src="' + data.user.avatar_url + '" alt="' + escapeHtml(data.user.name) + '" style="width:100%; height:100%; border-radius:inherit; object-fit:cover;">';
    } else {
        html += avatarLetter;
    }
    if (data.stats.is_online) {
        html += '<span class="um-online-dot-white" style="border-color: ' + headerAccent + ';"></span>';
    }
    html += '</div>';
    html += '<div class="um-act-header-info">';
    html += '<h3>' + escapeHtml(data.user.name) + '</h3>';
    html += '<div class="um-act-email">' + escapeHtml(data.user.email) + '</div>';
    html += '<span class="um-act-header-badge"><i class="fas ' + (data.user.role === 'Admin' ? 'fa-shield-alt' : 'fa-user') + '" style="margin-right:4px;"></i>' + escapeHtml(data.user.role) + '</span>';
    html += '</div>';
    html += '</div>';
    html += '</div>';

    // --- Body ---
    html += '<div class="um-act-body">';

    // --- 4-Column Stats ---
    html += '<div class="um-act-stats">';
    html += '<div class="um-act-stat"><div class="val">' + data.stats.total_logins + '</div><div class="lbl">Logins</div></div>';
    html += '<div class="um-act-stat"><div class="val">' + data.stats.total_actions + '</div><div class="lbl">Actions</div></div>';
    
    // Online status stat
    html += '<div class="um-act-stat"><div class="val" style="font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;height:32px;">';
    html += data.stats.is_online
        ? '<span style="color:#10b981;display:inline-flex;align-items:center;gap:5px;"><i class="fas fa-circle" style="font-size:8px;"></i> Online</span>'
        : '<span style="color:#94a3b8;display:inline-flex;align-items:center;gap:5px;"><i class="fas fa-circle" style="font-size:8px;"></i> Offline</span>';
    html += '</div><div class="lbl">Status</div></div>';
    
    // Days active
    var dayCount = 0;
    var seenDays = {};
    _activityLogs.forEach(function(l) {
        var day = (l.performed_at || '').split(' ')[0];
        if (day && !seenDays[day]) { seenDays[day] = true; dayCount++; }
    });
    html += '<div class="um-act-stat"><div class="val">' + dayCount + '</div><div class="lbl">Days Active</div></div>';
    html += '</div>';

    // --- Donut Chart + Clickable Legend ---
    var counts = { login: 0, create: 0, update: 0, 'delete': 0 };
    _activityLogs.forEach(function(log) {
        if (counts[log.action] !== undefined) {
            counts[log.action]++;
        }
    });
    // Merge logout into login for cleaner chart
    _activityLogs.forEach(function(log) {
        if (log.action === 'logout') counts.login++;
    });
    
    var totalActions = counts.login + counts.create + counts.update + counts['delete'];
    totalActions = totalActions > 0 ? totalActions : 1;
    
    var segments = [
        { key: 'login',  label: 'Logins',  color: '#10b981', val: counts.login },
        { key: 'create', label: 'Creates', color: '#6366f1', val: counts.create },
        { key: 'update', label: 'Updates', color: '#f59e0b', val: counts.update },
        { key: 'delete', label: 'Deletes', color: '#ef4444', val: counts['delete'] }
    ];
    
    // Build SVG donut
    var R = 60, cx = 80, cy = 80;
    var circumference = 2 * Math.PI * R;
    var svgPaths = '';
    var currentOffset = 0;
    
    segments.forEach(function(seg) {
        if (seg.val <= 0) return;
        var pct = seg.val / totalActions;
        var arcLen = pct * circumference;
        var gap = 4; // small gap between segments
        var drawLen = Math.max(arcLen - gap, 2);
        
        svgPaths += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R + '" fill="none" '
            + 'stroke="' + seg.color + '" stroke-width="18" '
            + 'stroke-dasharray="' + drawLen + ' ' + (circumference - drawLen) + '" '
            + 'stroke-dashoffset="' + (-currentOffset) + '" '
            + 'stroke-linecap="round" '
            + 'style="transition: all 0.8s ease-out;" />';
        currentOffset += arcLen;
    });
    
    html += '<div class="um-chart-section">';
    html += '<div class="um-chart-section-title"><i class="fas fa-chart-pie"></i> Activity Breakdown</div>';
    html += '<div class="um-chart-layout">';
    
    // Donut SVG
    html += '<div class="um-donut-wrap">';
    html += '<svg viewBox="0 0 160 160" style="transform:rotate(-90deg);width:100%;height:100%;">';
    html += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R + '" fill="none" stroke="#f1f5f9" stroke-width="18" />';
    html += svgPaths;
    html += '</svg>';
    html += '<div class="um-donut-center"><div class="big">' + (totalActions === 1 && counts.login + counts.create + counts.update + counts['delete'] === 0 ? '0' : (counts.login + counts.create + counts.update + counts['delete'])) + '</div><div class="small">Total</div></div>';
    html += '</div>';
    
    // Legend pills (clickable to filter)
    html += '<div class="um-chart-legend">';
    segments.forEach(function(seg) {
        html += '<div class="um-legend-pill" data-filter="' + seg.key + '" onclick="setActivityFilter(\'' + seg.key + '\')">';
        html += '<div class="um-legend-dot" style="background:' + seg.color + ';"></div>';
        html += '<div class="um-legend-label">' + seg.label + '</div>';
        html += '<div class="um-legend-count">' + seg.val + '</div>';
        html += '</div>';
    });
    html += '</div>';
    
    html += '</div>'; // .um-chart-layout
    html += '</div>'; // .um-chart-section

    // --- Session Info Cards ---
    html += '<div class="um-session-cards">';
    
    html += '<div class="um-session-card green">';
    html += '<div class="um-session-icon green"><i class="fas fa-sign-in-alt"></i></div>';
    html += '<div class="um-session-card-info">';
    html += '<div class="sc-label">Last Login</div>';
    html += '<div class="sc-value">' + (data.stats.last_login || 'No logins yet') + '</div>';
    html += '</div></div>';
    
    html += '<div class="um-session-card amber">';
    html += '<div class="um-session-icon amber"><i class="fas fa-bolt"></i></div>';
    html += '<div class="um-session-card-info">';
    html += '<div class="sc-label">Most Recent Activity</div>';
    html += '<div class="sc-value">' + (data.stats.last_action || 'No activity yet') + '</div>';
    if (data.stats.last_action_desc) {
        html += '<div style="font-size:11px;color:#92400e;margin-top:3px;font-weight:500;opacity:0.8;">' + escapeHtml(data.stats.last_action_desc) + '</div>';
    }
    html += '</div></div>';
    
    html += '</div>';

    // --- Timeline Section with Filter Header ---
    html += '<div class="um-timeline-header">';
    html += '<div class="um-timeline-title"><i class="fas fa-history"></i> Activity Audit Log</div>';
    html += '<div class="um-timeline-filter-label" id="actFilterLabel">Showing All</div>';
    html += '</div>';
    
    html += '<div class="um-timeline-scroll" id="actTimelineList">';
    html += renderTimelineEntries(_activityLogs);
    html += '</div>';

    if (data.user.pet_type) {
        html += '<div class="um-pet-container modal-pet">';
        html += '<div class="um-pet" data-pet-type="' + data.user.pet_type + '" style="background-image: url(\'/img/avatars/walk_' + data.user.pet_type + '.gif\');"></div>';
        html += '</div>';
    }

    html += '</div>'; // .um-act-body
    container.innerHTML = html;

    // Re-initialize pet engine to pick up the newly rendered modal pet
    setTimeout(initPetEngine, 50);
}

// =========================================================================
// INTERACTIVE ENGINE / EVENT INITIALIZERS
// =========================================================================

/**
 * Escapes characters in HTML to protect against potential XSS injection issues.
 */
function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Set saved view layout
    var savedView = localStorage.getItem('umViewPreference') || 'list';
    setView(savedView);

    // 2. Custom backdrop click behaviour with shake triggers
    document.querySelectorAll('.um-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                // Shake modals that require explicit confirmation or have forms, rather than closing accidentally
                if (overlay.id === 'confirmModal' || overlay.id === 'createModal' || overlay.id === 'editModal') {
                    var modalEl = overlay.querySelector('.um-modal');
                    modalEl.classList.add('shake-animate');
                    setTimeout(function() {
                        modalEl.classList.remove('shake-animate');
                    }, 320);
                } else {
                    // Close informational modals freely
                    overlay.classList.remove('show');
                }
            }
        });
    });

    // 3. Escape key dismisses modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.um-overlay.show').forEach(function(overlay) {
                overlay.classList.remove('show');
            });
        }
    });

    // 4. Initialize pet random movement engine
    initPetEngine();
});

// =========================================================================
// PET COMPANION ENGINE — Multi-State Roaming System
// =========================================================================
//
// State Machine Diagram:
//
//   ┌───────┐  arrive near edge  ┌──────────────┐  reach top  ┌──────┐
//   │ FLOOR │ ──────────────────► │ CLIMB L / R  │ ──────────► │ ROOF │
//   └───────┘                     └──────────────┘             └──────┘
//       ▲                              │ slip                      │ slip
//       │ land                         ▼                           ▼
//       │                        ┌──────────┐                ┌──────────┐
//       └─────────────────────── │ FALLING  │ ◄───────────── │ FALLING  │
//                                └──────────┘                └──────────┘
//
//   FLOOR/ROOF (paused) → 15% chance → SLEEPING
//   SLEEPING + mouse hover → FLOOR (instant wake-up)
//
// Loop runs at 15fps. GIFs are preloaded (see top of file) to prevent
// flicker when switching between walk/idle/lie sprites.
// =========================================================================

/** All active pet instances */
var _petInstances = [];

/** 8fps throttle state */
var _petLastFrame = 0;
var _petFrameInterval = 1000 / 8;

// ── Utility Functions ─────────────────────────────────────────────────────

/** Pick a random walk speed (px per frame at 15fps) */
function randomSpeed() {
    var speeds = [0.6, 1.0, 1.6, 2.4, 3.2, 4.0, 4.8];
    return speeds[Math.floor(Math.random() * speeds.length)];
}

/** Pick a random idle pause duration (ms) */
function randomPause() {
    return 1200 + Math.random() * 3000;
}

/**
 * Set the pet's background GIF without flicker.
 * Only touches the DOM if the URL actually changed.
 *
 * @param {Object} pet    - Pet state object
 * @param {string} action - 'walk', 'idle', or 'lie'
 */
function setPetGif(pet, action) {
    var gifName = action + "_" + pet.type;
    if (pet.type === 'cat') {
        if (action === 'walk') {
            if (pet.state === 'climb_left' || pet.state === 'climb_right') {
                gifName = "climb_cat";
            } else {
                gifName = "walk_cat";
            }
        } else if (action === 'idle') {
            if (pet.state === 'falling') {
                gifName = "fall_cat";
            } else if (pet.state === 'climb_left' || pet.state === 'climb_right') {
                gifName = "wallgrab_cat";
            } else if (pet.isLanding) {
                gifName = "land_cat";
                pet.isLanding = false;
            } else {
                if (!pet.idleAction) {
                    pet.idleAction = (Math.random() < 0.3) ? 'swipe_cat' : 'idle_cat';
                }
                gifName = pet.idleAction;
            }
        } else if (action === 'lie') {
            gifName = "lie_cat";
        }
    } else if (pet.type === 'totoro') {
        if (action === 'walk') {
            if (pet.state === 'climb_left' || pet.state === 'climb_right') {
                gifName = "wallclimb_totoro";
            } else {
                gifName = "walk_totoro";
            }
        } else if (action === 'idle') {
            if (pet.state === 'falling') {
                gifName = "fall_from_grab_totoro";
            } else if (pet.state === 'climb_left' || pet.state === 'climb_right') {
                gifName = "wallgrab_totoro";
            } else if (pet.isLanding) {
                gifName = "land_totoro";
                pet.isLanding = false;
            } else {
                if (!pet.idleAction) {
                    pet.idleAction = (Math.random() < 0.3) ? 'swipe_totoro' : 'idle_totoro';
                }
                gifName = pet.idleAction;
            }
        } else if (action === 'lie') {
            gifName = "lie_totoro";
        }
    } else if (pet.type === 'rubber_duck' && action === 'walk') {
        if (!pet.walkForm) {
            var forms = ['plain', 'speaker', 'pilot', 'fast'];
            pet.walkForm = forms[Math.floor(Math.random() * forms.length)];
        }
        gifName = "walk_rubber_duck_" + pet.walkForm;
    }
    if (action !== 'walk') {
        pet.walkForm = null;
    }
    if ((pet.type !== 'cat' && pet.type !== 'totoro') || action !== 'idle') {
        pet.idleAction = null;
    }
    var newUrl = "url('/img/avatars/" + gifName + ".gif')";
    if (pet._gif !== newUrl) {
        pet._gif = newUrl;
        pet.el.style.backgroundImage = newUrl;
    }
}

/** Write the pet's x/y position to the DOM */
function positionPet(pet) {
    pet.el.style.left = pet.x + 'px';
    pet.el.style.bottom = pet.y + 'px';
}

/**
 * Apply the correct CSS transform for the current movement state.
 *
 * @param {Object} pet  - Pet state object
 * @param {number} bobY - Vertical bob offset (0 when idle)
 * @param {number} now  - Current timestamp
 */
function applyPetTransform(pet, bobY, now) {
    var t = '';
    if (pet.type === 'cat' || pet.type === 'totoro') {
        switch (pet.state) {
            case 'floor':
            case 'roof':
            case 'sleeping':
                t = 'scaleX(' + pet.dir + ') translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'climb_left':
                t = 'scaleX(-1) translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'climb_right':
                t = 'scaleX(1) translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'falling':
                var wobble = Math.sin(now * 0.08) * 4;
                t = 'scaleX(' + pet.dir + ') rotate(' + wobble.toFixed(1) + 'deg)';
                break;
        }
    } else {
        switch (pet.state) {
            case 'floor':
            case 'roof':
            case 'sleeping':
                t = 'scaleX(' + pet.dir + ') translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'climb_left':
                t = 'rotate(-90deg) translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'climb_right':
                t = 'scaleX(-1) rotate(-90deg) translateY(-' + bobY.toFixed(1) + 'px)';
                break;
            case 'falling':
                var wobble = Math.sin(now * 0.08) * 4;
                t = 'scaleX(' + pet.dir + ') rotate(' + wobble.toFixed(1) + 'deg)';
                break;
        }
    }
    pet.el.style.transform = t;
}

// ── Initialization ────────────────────────────────────────────────────────

/**
 * Scans the DOM for new .um-pet elements, creates state objects,
 * attaches hover listeners, and starts the animation loop.
 * Safe to call multiple times (e.g. after opening a modal).
 */
function initPetEngine() {
    document.querySelectorAll('.um-pet').forEach(function(el) {
        if (el.dataset.petInit) return;
        el.dataset.petInit = '1';

        var container = el.closest('.um-pet-container');
        if (!container) return;

        var petType = el.getAttribute('data-pet-type') || 'dog';
        var minX  = -16;
        var maxX  = container.offsetWidth > 0 ? (container.offsetWidth - 16) : 100;
        var start = minX + Math.random() * (maxX - minX);

        var pet = {
            el:       el,
            type:     petType,
            state:    'floor',
            x:        start,
            y:        -2,
            targetX:  Math.random() < 0.8 ? (Math.random() < 0.5 ? minX : maxX) : minX + Math.random() * (maxX - minX),
            targetY:  0,
            vy:       0,
            speed:    randomSpeed(),
            paused:   false,
            pauseEnd: 0,
            minX:     minX,
            maxX:     maxX,
            maxY:     250,
            bobPhase: 0,
            dir:      1,
            _gif:     ''
        };

        // Store index for fast hover lookup
        el.dataset.petIdx = String(_petInstances.length);

        positionPet(pet);
        setPetGif(pet, 'walk');
        _petInstances.push(pet);

        // Hover interaction: wake up sleeping/paused pets
        el.addEventListener('mouseenter', function() {
            var idx = parseInt(this.dataset.petIdx, 10);
            var p = _petInstances[idx];
            if (!p) return;

            if (p.state === 'sleeping') {
                p.state = 'floor';
                p.y = -2;
                p.paused = false;
                p.speed = randomSpeed();
                p.targetX = Math.random() < 0.8 ? (Math.random() < 0.5 ? p.minX : p.maxX) : p.minX + Math.random() * (p.maxX - p.minX);
                setPetGif(p, 'walk');
                positionPet(p);
            } else if (p.paused) {
                p.paused = false;
                p.speed = randomSpeed();
                p.targetX = Math.random() < 0.8 ? (Math.random() < 0.5 ? p.minX : p.maxX) : p.minX + Math.random() * (p.maxX - p.minX);
                setPetGif(p, 'walk');
            }
        });
    });

    // Start loop (only once globally)
    if (!window._petLoopRunning) {
        window._petLoopRunning = true;
        requestAnimationFrame(petLoop);
    }
}

// ── Main Animation Loop (15fps) ───────────────────────────────────────────

function petLoop(now) {
    requestAnimationFrame(petLoop);

    // Throttle: skip frames to maintain 15fps
    if (!_petLastFrame) _petLastFrame = now;
    if (now - _petLastFrame < _petFrameInterval) return;
    _petLastFrame = now - ((now - _petLastFrame) % _petFrameInterval);

    for (var i = 0; i < _petInstances.length; i++) {
        var pet = _petInstances[i];

        // Skip invisible pets (hidden cards, closed modals)
        if (!pet.el.offsetParent) continue;

        // Refresh boundary dimensions (handles window resize)
        var container = pet.el.closest('.um-pet-container');
        var card = pet.el.closest('.um-grid-card') || pet.el.closest('.um-modal');
        if (container) pet.maxX = container.offsetWidth - 16;
        if (card)      pet.maxY = card.offsetHeight - 32;

        // Sleeping pets just sit — only mouse hover wakes them
        if (pet.state === 'sleeping') {
            applyPetTransform(pet, 0, now);
            continue;
        }

        // Handle paused (idle) state
        if (pet.paused && pet.state !== 'falling') {
            if (now < pet.pauseEnd) {
                applyPetTransform(pet, 0, now);
                continue;
            }
            // Pause ended — 15% chance to fall asleep instead of walking
            if ((pet.state === 'floor' || pet.state === 'roof') && Math.random() < 0.15) {
                pet.state = 'sleeping';
                setPetGif(pet, 'lie');
                applyPetTransform(pet, 0, now);
                continue;
            }
            // Resume walking
            pet.paused = false;
            pet.speed = randomSpeed();
            if (Math.random() < 0.8) {
                pet.targetX = Math.random() < 0.5 ? pet.minX : pet.maxX;
            } else {
                pet.targetX = pet.minX + Math.random() * (pet.maxX - pet.minX);
            }
            setPetGif(pet, 'walk');
        }

        // Dispatch to the correct state handler
        switch (pet.state) {
            case 'floor':       updateFloor(pet, now);   break;
            case 'climb_left':  updateClimb(pet, now);   break;
            case 'climb_right': updateClimb(pet, now);   break;
            case 'roof':        updateRoof(pet, now);    break;
            case 'falling':     updateFalling(pet, now); break;
        }
    }
}

// ── State Handlers ────────────────────────────────────────────────────────

/** FLOOR: Horizontal walk along the bottom edge of the card. */
function updateFloor(pet, now) {
    var dx   = pet.targetX - pet.x;
    var dist = Math.abs(dx);

    // Arrived at target?
    if (dist < 2) {
        // Near the left wall → 80% chance to climb
        if (pet.x <= pet.minX + 10 && Math.random() < 0.8) {
            pet.state = 'climb_left';
            pet.x = pet.minX;
            pet.y = -2;
            pet.targetY = pet.maxY;
            pet.speed = randomSpeed();
            setPetGif(pet, 'walk');
            positionPet(pet);
            applyPetTransform(pet, 0, now);
            return;
        }
        // Near the right wall → 80% chance to climb
        if (pet.x >= pet.maxX - 10 && Math.random() < 0.8) {
            pet.state = 'climb_right';
            pet.x = pet.maxX;
            pet.y = -2;
            pet.targetY = pet.maxY;
            pet.speed = randomSpeed();
            setPetGif(pet, 'walk');
            positionPet(pet);
            applyPetTransform(pet, 0, now);
            return;
        }
        // Normal idle pause
        pet.paused = true;
        pet.pauseEnd = now + randomPause();
        setPetGif(pet, 'idle');
        applyPetTransform(pet, 0, now);
        return;
    }

    // Walk toward target
    var step = Math.min(pet.speed, dist);
    pet.dir = dx > 0 ? 1 : -1;
    pet.x += step * pet.dir;
    pet.x = Math.max(pet.minX, Math.min(pet.x, pet.maxX));

    // Bobbing hop
    pet.bobPhase += 0.48;
    var bobY = Math.abs(Math.sin(pet.bobPhase)) * 3;

    positionPet(pet);
    applyPetTransform(pet, bobY, now);
}

/** CLIMB: Vertical movement up a wall (shared for left and right). */
function updateClimb(pet, now) {
    var dy    = pet.targetY - pet.y;
    var distY = Math.abs(dy);

    // Reached the roof?
    if (distY < 2) {
        var wasLeft = (pet.state === 'climb_left');
        pet.state = 'roof';
        pet.y = pet.maxY;
        pet.dir = wasLeft ? 1 : -1;
        pet.speed = randomSpeed();
        pet.targetX = pet.minX + Math.random() * (pet.maxX - pet.minX);
        setPetGif(pet, 'walk');
        positionPet(pet);
        applyPetTransform(pet, 0, now);
        return;
    }

    // Climb upward
    var stepY = Math.min(pet.speed, distY);
    pet.y += stepY;

    // 0.5% chance to slip and fall
    if (Math.random() < 0.005) {
        pet.state = 'falling';
        pet.vy = 0;
        setPetGif(pet, 'idle');
        positionPet(pet);
        applyPetTransform(pet, 0, now);
        return;
    }

    // Climbing wiggle
    pet.bobPhase += 0.48;
    var bobY = Math.abs(Math.sin(pet.bobPhase)) * 2;

    positionPet(pet);
    applyPetTransform(pet, bobY, now);
}

/** ROOF: Horizontal walk along the top edge of the card. */
function updateRoof(pet, now) {
    var dx   = pet.targetX - pet.x;
    var dist = Math.abs(dx);

    // Arrived at target on roof?
    if (dist < 2) {
        pet.paused = true;
        pet.pauseEnd = now + randomPause();
        setPetGif(pet, 'idle');
        applyPetTransform(pet, 0, now);
        return;
    }

    // Walk
    var step = Math.min(pet.speed, dist);
    pet.dir = dx > 0 ? 1 : -1;
    pet.x += step * pet.dir;

    // 1.5% chance to randomly slip off
    if (Math.random() < 0.015) {
        pet.state = 'falling';
        pet.vy = 0;
        setPetGif(pet, 'idle');
        positionPet(pet);
        applyPetTransform(pet, 0, now);
        return;
    }

    // Fall off if reaching edges
    if (pet.x <= pet.minX || pet.x >= pet.maxX) {
        pet.x = Math.max(pet.minX, Math.min(pet.x, pet.maxX));
        pet.state = 'falling';
        pet.vy = 0;
        setPetGif(pet, 'idle');
        positionPet(pet);
        applyPetTransform(pet, 0, now);
        return;
    }

    pet.bobPhase += 0.48;
    var bobY = Math.abs(Math.sin(pet.bobPhase)) * 3;

    positionPet(pet);
    applyPetTransform(pet, bobY, now);
}

/** FALLING: Gravity-based freefall with bounce on landing. */
function updateFalling(pet, now) {
    pet.vy += 1.2;
    pet.y -= pet.vy;

    // Hit the ground?
    if (pet.y <= -2) {
        pet.y = -2;
        if (pet.vy > 5) {
            // Bounce
            pet.vy = -pet.vy * 0.35;
        } else {
            // Land and rest
            pet.state = 'floor';
            pet.vy = 0;
            pet.paused = true;
            pet.pauseEnd = now + 1000;
            pet.speed = randomSpeed();
            if (Math.random() < 0.8) {
                pet.targetX = Math.random() < 0.5 ? pet.minX : pet.maxX;
            } else {
                pet.targetX = pet.minX + Math.random() * (pet.maxX - pet.minX);
            }
            if (pet.type === 'cat' || pet.type === 'totoro') {
                pet.isLanding = true;
            }
            setPetGif(pet, 'idle');
        }
    }

    positionPet(pet);
    applyPetTransform(pet, 0, now);
}
</script>
