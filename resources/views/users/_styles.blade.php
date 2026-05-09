<style>
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }

/* Avatars */
.um-avatar {
    width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 15px; font-weight: 700; color: #fff; flex-shrink: 0; position: relative;
}
.um-avatar.admin { background: linear-gradient(135deg, #6366f1, #4f46e5); }
.um-avatar.staff { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.um-online-dot {
    position: absolute; bottom: 0; right: 0; width: 12px; height: 12px; border-radius: 50%;
    background: #10b981; border: 2.5px solid #fff; animation: pulse-dot 2s infinite;
}
@keyframes pulse-dot { 0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,.4); } 50% { box-shadow: 0 0 0 6px rgba(16,185,129,0); } }

/* Role Badges */
.um-role-badge {
    display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px;
    font-weight: 700; font-size: 12px;
}
.um-role-badge.role-admin { background: #eef2ff; color: #4338ca; border: 1.5px solid #c7d2fe; }
.um-role-badge.role-staff { background: #eff6ff; color: #1d4ed8; border: 1.5px solid #bfdbfe; }

/* Status Badges */
.um-status-badge {
    display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px;
    font-weight: 700; font-size: 11px;
}
.um-status-badge.active { background: #ecfdf5; color: #047857; border: 1.5px solid #a7f3d0; }
.um-status-badge.inactive { background: #fef2f2; color: #b91c1c; border: 1.5px solid #fecaca; }

/* Action Buttons */
.um-action-btn {
    width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid #e2e8f0; background: #fff;
    cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 13px;
    transition: all .2s; color: #64748b;
}
.um-action-btn.activity:hover { background: #eef2ff; border-color: #c7d2fe; color: #6366f1; }
.um-action-btn.edit:hover { background: #fefce8; border-color: #fde68a; color: #d97706; }
.um-action-btn.danger:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
.um-action-btn.success:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }

.um-you-badge {
    display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px;
    font-weight: 700; font-size: 11px; background: #f1f5f9; color: #94a3b8; border: 1.5px solid #e2e8f0;
}

/* Activity Feed */
.um-activity-item {
    display: flex; align-items: center; gap: 14px; padding: 14px 22px;
    border-bottom: 1px solid #f1f5f9; transition: background .15s;
}
.um-activity-item:hover { background: #fafbfc; }
.um-activity-item:last-child { border-bottom: none; }
.um-activity-icon {
    width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center;
    justify-content: center; font-size: 14px; flex-shrink: 0;
}
.um-activity-icon.login { background: #ecfdf5; color: #059669; }
.um-activity-icon.logout { background: #fef2f2; color: #dc2626; }
.um-activity-icon.create { background: #eef2ff; color: #6366f1; }
.um-activity-icon.update { background: #fefce8; color: #d97706; }
.um-activity-icon.delete { background: #fef2f2; color: #dc2626; }

.um-action-tag {
    padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .04em; flex-shrink: 0;
}
.um-action-tag.login { background: #ecfdf5; color: #047857; }
.um-action-tag.logout { background: #fef2f2; color: #b91c1c; }
.um-action-tag.create { background: #eef2ff; color: #4338ca; }
.um-action-tag.update { background: #fefce8; color: #92400e; }
.um-action-tag.delete { background: #fef2f2; color: #b91c1c; }

/* Modals */
.um-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px);
    z-index: 9999; display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: opacity .3s ease;
}
.um-overlay.show { opacity: 1; pointer-events: auto; }
.um-modal {
    background: #fff; border-radius: 20px; padding: 36px; max-width: 480px; width: 90%;
    box-shadow: 0 25px 60px rgba(0,0,0,.2); transform: scale(.9); transition: transform .3s ease;
    position: relative; max-height: 90vh; overflow-y: auto;
}
.um-overlay.show .um-modal { transform: scale(1); }
.um-modal-close {
    position: absolute; top: 16px; right: 16px; width: 36px; height: 36px; border-radius: 50%;
    border: 2px solid #e2e8f0; background: #f8fafc; cursor: pointer; display: flex;
    align-items: center; justify-content: center; font-size: 16px; color: #64748b; transition: all .2s;
}
.um-modal-close:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

/* Activity Modal Stats */
.um-act-stats {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px;
}
.um-act-stat {
    text-align: center; padding: 14px; border-radius: 12px; background: #f8fafc; border: 1.5px solid #e2e8f0;
}
.um-act-stat .val { font-family: 'Sora', sans-serif; font-size: 22px; font-weight: 800; color: #1e293b; }
.um-act-stat .lbl { font-size: 11px; color: #94a3b8; font-weight: 600; margin-top: 2px; }

.um-log-entry {
    display: flex; align-items: center; gap: 12px; padding: 10px 0;
    border-bottom: 1px solid #f1f5f9; font-size: 13px;
}
.um-log-entry:last-child { border-bottom: none; }
</style>
