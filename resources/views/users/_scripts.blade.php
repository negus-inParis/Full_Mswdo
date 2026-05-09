{{--
    User Management — JavaScript
    =============================
    Handles modal open/close for Create, Edit, and Activity modals.
    The Activity modal fetches per-user log data via AJAX from:
        GET /users/{id}/activity-logs
--}}

<script>
// =========================================================================
// CREATE MODAL
// =========================================================================

/**
 * Open the "Create New User" modal.
 * Called by the "New User" button in the page header.
 */
function openCreateModal() {
    document.getElementById('createModal').classList.add('show');
}

// =========================================================================
// EDIT MODAL
// =========================================================================

/**
 * Open the "Edit User" modal pre-filled with the given user's data.
 *
 * @param {number}  id       - User ID (sets the form action URL)
 * @param {string}  name     - Full name
 * @param {string}  email    - Email address
 * @param {string}  role     - 'Admin' or 'Staff'
 * @param {boolean} isActive - Current active status
 */
function openEditModal(id, name, email, role, isActive) {
    document.getElementById('editForm').action = '/users/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value = role;
    document.getElementById('editActive').checked = isActive;
    // Clear any previous password input
    var pwField = document.getElementById('editForm').querySelector('[name="new_password"]');
    if (pwField) pwField.value = '';
    document.getElementById('editModal').classList.add('show');
}

// =========================================================================
// ACTIVITY LOG MODAL (AJAX)
// =========================================================================

/**
 * Open the Activity modal and fetch the user's activity log via AJAX.
 * Displays a loading spinner while fetching, then renders:
 *   - User header (avatar, name, email, role)
 *   - Summary stats (total logins, total actions, online status)
 *   - Last login / last logout cards
 *   - Scrollable recent activity list
 *
 * @param {number} userId - ID of the user to load activity for
 */
function openActivityModal(userId) {
    var modal   = document.getElementById('activityModal');
    var content = document.getElementById('activityContent');

    modal.classList.add('show');
    content.innerHTML = '<div style="padding:40px;text-align:center;color:#94a3b8;">'
        + '<i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>'
        + '<p style="margin-top:12px;">Loading activity...</p></div>';

    fetch('/users/' + userId + '/activity-logs')
        .then(function(r) { return r.json(); })
        .then(function(data) { renderActivityModal(content, data); })
        .catch(function() {
            content.innerHTML = '<div style="padding:40px;text-align:center;color:#ef4444;">'
                + '<i class="fas fa-exclamation-triangle" style="font-size:24px;"></i>'
                + '<p style="margin-top:12px;">Failed to load activity data.</p></div>';
        });
}

/**
 * Render the activity modal content from the JSON response.
 * Separated from openActivityModal for readability.
 */
function renderActivityModal(container, data) {
    var html = '';

    // --- User header ---
    html += '<div style="text-align:center;margin-bottom:20px;">';
    html += '<div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:22px;font-weight:700;">';
    html += data.user.name.charAt(0).toUpperCase();
    html += '</div>';
    html += '<h3 style="font-size:20px;font-weight:800;color:#1e293b;margin:0;">' + escapeHtml(data.user.name) + '</h3>';
    html += '<p style="font-size:13px;color:#64748b;margin:4px 0 0;">' + escapeHtml(data.user.email) + ' &middot; ' + escapeHtml(data.user.role) + '</p>';
    html += '</div>';

    // --- Summary stats ---
    html += '<div class="um-act-stats">';
    html += '<div class="um-act-stat"><div class="val">' + data.stats.total_logins + '</div><div class="lbl">Total Logins</div></div>';
    html += '<div class="um-act-stat"><div class="val">' + data.stats.total_actions + '</div><div class="lbl">Actions</div></div>';
    html += '<div class="um-act-stat"><div class="val" style="font-size:14px;">';
    html += data.stats.is_online
        ? '<span style="color:#10b981;">&bull; Online</span>'
        : '<span style="color:#94a3b8;">&bull; Offline</span>';
    html += '</div><div class="lbl">Status</div></div>';
    html += '</div>';

    // --- Last login / logout cards ---
    html += '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px;">';
    html += '<div style="padding:10px 14px;border-radius:10px;background:#ecfdf5;border:1.5px solid #a7f3d0;">';
    html += '<div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;letter-spacing:.04em;">Last Login</div>';
    html += '<div style="font-size:13px;font-weight:600;color:#065f46;margin-top:4px;">' + (data.stats.last_login || 'Never') + '</div>';
    html += '</div>';
    html += '<div style="padding:10px 14px;border-radius:10px;background:#fef2f2;border:1.5px solid #fecaca;">';
    html += '<div style="font-size:11px;font-weight:700;color:#b91c1c;text-transform:uppercase;letter-spacing:.04em;">Last Logout</div>';
    html += '<div style="font-size:13px;font-weight:600;color:#991b1b;margin-top:4px;">' + (data.stats.last_logout || 'Never') + '</div>';
    html += '</div>';
    html += '</div>';

    // --- Activity log list ---
    html += '<div style="font-size:13px;font-weight:700;color:#1e293b;margin-bottom:10px;">Recent Activity</div>';
    html += '<div style="max-height:250px;overflow-y:auto;border:1.5px solid #e2e8f0;border-radius:12px;">';

    if (data.logs.length === 0) {
        html += '<div style="padding:24px;text-align:center;color:#94a3b8;font-size:13px;">No activity recorded yet.</div>';
    } else {
        data.logs.forEach(function(log) {
            var iconMap  = { login: 'fa-sign-in-alt', logout: 'fa-sign-out-alt', create: 'fa-plus', update: 'fa-pen', delete: 'fa-trash' };
            var colorMap = { login: '#047857', logout: '#b91c1c', create: '#4338ca', update: '#d97706', delete: '#dc2626' };
            var icon  = iconMap[log.action]  || 'fa-circle';
            var color = colorMap[log.action] || '#64748b';

            html += '<div class="um-log-entry" style="padding:10px 14px;">';
            html += '<i class="fas ' + icon + '" style="color:' + color + ';font-size:12px;width:20px;text-align:center;flex-shrink:0;"></i>';
            html += '<div style="flex:1;min-width:0;">';
            html += '<div style="font-weight:600;color:#1e293b;">' + escapeHtml(log.description || log.action) + '</div>';
            html += '<div style="font-size:11px;color:#94a3b8;">' + escapeHtml(log.time_ago);
            if (log.module) html += ' &middot; ' + log.module.toUpperCase();
            html += '</div></div>';
            html += '<div style="font-size:11px;color:#94a3b8;flex-shrink:0;text-align:right;">' + escapeHtml(log.performed_at) + '</div>';
            html += '</div>';
        });
    }

    html += '</div>';
    container.innerHTML = html;
}

// =========================================================================
// MODAL UTILITIES
// =========================================================================

/**
 * Close any modal by its overlay element ID.
 */
function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}

/**
 * Simple HTML escaping to prevent XSS when inserting user-generated
 * content (names, descriptions) into innerHTML.
 */
function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

// =========================================================================
// EVENT LISTENERS (attached after DOM is ready)
// =========================================================================

document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking the dark overlay background
    document.querySelectorAll('.um-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.classList.remove('show');
            }
        });
    });

    // Close any open modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.um-overlay.show').forEach(function(m) {
                m.classList.remove('show');
            });
        }
    });
});
</script>
