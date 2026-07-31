<style>
/* =========================================================================
   USERS & SETTINGS - HIGH END DESIGN SYSTEM v2
   ========================================================================= */

/* ── Custom Theme Tokens ── */
:root {
  --neon-indigo: #6366f1;
  --neon-indigo-glow: rgba(99, 102, 241, 0.15);
  --glass-bg: rgba(255, 255, 255, 0.85);
  --glass-border: rgba(226, 232, 240, 0.8);
  --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.04);
  --spring-transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  --smooth-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── Layout & View Toggle controls ── */
.um-controls {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-bottom: 24px;
  background: var(--glass-bg);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  padding: 12px 18px;
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  box-shadow: var(--glass-shadow);
}

.um-search-wrapper {
  position: relative;
  flex: 1;
  max-width: 380px;
}
.um-search-input {
  width: 100%;
  padding: 10px 16px 10px 42px;
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  font-family: inherit;
  font-size: 14px;
  outline: none;
  background: #fff;
  transition: var(--smooth-transition);
}
.um-search-input:focus {
  border-color: var(--neon-indigo);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
}
.um-search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: 14px;
  pointer-events: none;
}

/* Tab Switch / Toggle Style */
.um-view-toggle {
  display: inline-flex;
  background: #f1f5f9;
  padding: 4px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
}
.um-toggle-btn {
  background: none;
  border: none;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 700;
  color: #64748b;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: var(--smooth-transition);
}
.um-toggle-btn.active {
  background: #fff;
  color: var(--neon-indigo);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

/* ── Premium Stats Cards with 3D hover and SVGs ── */
.um-stat-card {
  background: var(--glass-bg);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 22px;
  box-shadow: var(--glass-shadow);
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative;
  overflow: hidden;
  transition: var(--spring-transition);
  perspective: 1000px;
}
.um-stat-card:hover {
  transform: translateY(-6px) scale(1.01);
  box-shadow: 0 20px 35px rgba(99, 102, 241, 0.08);
  border-color: rgba(99, 102, 241, 0.25);
}
.um-stat-progress-container {
  width: 54px;
  height: 54px;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.um-stat-svg {
  width: 100%;
  height: 100%;
  transform: rotate(-90deg);
}
.um-stat-circle-bg {
  fill: none;
  stroke: #f1f5f9;
  stroke-width: 3.5;
}
.um-stat-circle-val {
  fill: none;
  stroke: var(--neon-indigo);
  stroke-width: 3.5;
  stroke-linecap: round;
  transition: stroke-dasharray 1s ease-out;
}
.um-stat-center-icon {
  position: absolute;
  font-size: 16px;
  color: var(--neon-indigo);
  display: flex;
  align-items: center;
  justify-content: center;
}

/* ── Glassmorphic Table Layout ── */
.um-table-container {
  transition: var(--smooth-transition);
}
.um-glass-table {
  width: 100%;
  border-collapse: collapse;
}
.um-glass-table thead th {
  background: #f8fafc;
  color: #475569;
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
  padding: 14px 20px;
  border-bottom: 1.5px solid #e2e8f0;
  text-align: left;
}
.um-glass-table tbody td {
  padding: 16px 20px;
  border-bottom: 1px solid #f1f5f9;
  vertical-align: middle;
}
.um-row {
  transition: var(--smooth-transition);
}
.um-row:hover {
  background: rgba(99, 102, 241, 0.02) !important;
}

/* ── Avatars with Real-time Status Glow ── */
.um-avatar {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  font-weight: 800;
  color: #fff;
  flex-shrink: 0;
  position: relative;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}
.um-avatar.admin {
  background: linear-gradient(135deg, #6366f1, #4f46e5);
}
.um-avatar.staff {
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}
.um-online-dot {
  position: absolute;
  bottom: -3px;
  right: -3px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #10b981;
  border: 2px solid #fff;
  box-shadow: 0 0 10px rgba(16, 185, 129, 0.6);
  animation: pulse-glow 2s infinite;
}
@keyframes pulse-glow {
  0%, 100% { transform: scale(1); box-shadow: 0 0 4px rgba(16, 185, 129, 0.6); }
  50% { transform: scale(1.15); box-shadow: 0 0 10px rgba(16, 185, 129, 0.8), 0 0 0 4px rgba(16, 185, 129, 0.15); }
}

/* ── Badges ── */
.um-role-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  border-radius: 20px;
  font-weight: 700;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: .02em;
}
.um-role-badge.role-admin {
  background: #eef2ff;
  color: #4f46e5;
  border: 1px solid #c7d2fe;
}
.um-role-badge.role-staff {
  background: #eff6ff;
  color: #1d4ed8;
  border: 1px solid #bfdbfe;
}

.um-status-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 12px;
  border-radius: 20px;
  font-weight: 700;
  font-size: 11px;
}
.um-status-badge.active {
  background: #ecfdf5;
  color: #047857;
  border: 1px solid #a7f3d0;
}
.um-status-badge.inactive {
  background: #fef2f2;
  color: #b91c1c;
  border: 1px solid #fecaca;
}

/* ── Card/Grid View Styling ── */
.um-grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
  transition: var(--smooth-transition);
}
.um-grid-card {
  background: var(--glass-bg);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 24px;
  box-shadow: var(--glass-shadow);
  display: flex;
  flex-direction: column;
  position: relative;
  transition: var(--spring-transition);
}
.um-grid-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 30px rgba(99, 102, 241, 0.06);
  border-color: rgba(99, 102, 241, 0.2);
}
.um-card-header {
  display: flex;
  align-items: flex-start;
  gap: 16px;
  margin-bottom: 20px;
}
.um-card-details {
  flex: 1;
}
.um-card-meta {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 13px;
  color: #64748b;
  margin-bottom: 20px;
  padding: 14px;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px dashed #e2e8f0;
}

/* ── Interactive Custom Action Buttons ── */
.um-action-btn {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  border: 1.5px solid #e2e8f0;
  background: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  transition: var(--spring-transition);
  color: #64748b;
  position: relative;
}
.um-action-btn:hover {
  transform: scale(1.08);
}
.um-action-btn.activity:hover {
  background: #eef2ff;
  border-color: #c7d2fe;
  color: #6366f1;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
}
.um-action-btn.edit:hover {
  background: #fefce8;
  border-color: #fde68a;
  color: #d97706;
  box-shadow: 0 4px 12px rgba(217, 119, 6, 0.15);
}
.um-action-btn.danger:hover {
  background: #fef2f2;
  border-color: #fecaca;
  color: #dc2626;
  box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
}
.um-action-btn.success:hover {
  background: #ecfdf5;
  border-color: #a7f3d0;
  color: #059669;
  box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
}
.um-you-badge {
  display: inline-flex;
  align-items: center;
  padding: 6px 14px;
  border-radius: 10px;
  font-weight: 700;
  font-size: 11px;
  background: #f1f5f9;
  color: #94a3b8;
  border: 1.5px solid #e2e8f0;
}

/* ── Activity Feed item design ── */
.um-activity-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 16px 24px;
  border-bottom: 1px solid #f1f5f9;
  transition: var(--smooth-transition);
}
.um-activity-item:hover {
  background: rgba(99, 102, 241, 0.01);
}
.um-activity-item:last-child {
  border-bottom: none;
}
.um-activity-icon {
  width: 38px;
  height: 38px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
  flex-shrink: 0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.02);
}
.um-activity-icon.login { background: #ecfdf5; color: #10b981; }
.um-activity-icon.logout { background: #fef2f2; color: #ef4444; }
.um-activity-icon.create { background: #eef2ff; color: #6366f1; }
.um-activity-icon.update { background: #fefce8; color: #f59e0b; }
.um-activity-icon.delete { background: #fef2f2; color: #ef4444; }

.um-action-tag {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .06em;
  flex-shrink: 0;
}
.um-action-tag.login { background: #ecfdf5; color: #047857; }
.um-action-tag.logout { background: #fef2f2; color: #b91c1c; }
.um-action-tag.create { background: #eef2ff; color: #4338ca; }
.um-action-tag.update { background: #fefce8; color: #92400e; }
.um-action-tag.delete { background: #fef2f2; color: #b91c1c; }

/* ── Interactive Glassmorphic Modals ── */
.um-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.35);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.um-overlay.show {
  opacity: 1;
  pointer-events: auto;
}
.um-modal {
  background: rgba(255, 255, 255, 0.97);
  border: 1px solid rgba(255, 255, 255, 0.7);
  border-radius: 24px;
  padding: 36px;
  max-width: 520px;
  width: 92%;
  box-shadow: 0 30px 70px rgba(15, 23, 42, 0.15), 0 0 0 1px rgba(15, 23, 42, 0.02);
  transform: scale(0.9) translateY(20px);
  transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  position: relative;
  max-height: 92vh;
  overflow-y: auto;
  /* Completely invisible scrollbar */
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.um-modal::-webkit-scrollbar { display: none; }
.um-overlay.show .um-modal {
  transform: scale(1) translateY(0);
}
.um-modal-close {
  position: absolute;
  top: 18px;
  right: 18px;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1.5px solid #e2e8f0;
  background: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  color: #64748b;
  transition: var(--spring-transition);
  z-index: 5;
}
.um-modal-close:hover {
  background: #fee2e2;
  border-color: #fca5a5;
  color: #dc2626;
  transform: rotate(90deg);
}

/* ── Interactive Forms (Floating Labels & Glowing Focus) ── */
.um-field-container {
  position: relative;
  margin-bottom: 20px;
}
.um-floating-label {
  display: block;
  font-weight: 700;
  font-size: 12px;
  color: #475569;
  margin-bottom: 7px;
  text-transform: uppercase;
  letter-spacing: .02em;
}
.um-input {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 12px;
  font-family: inherit;
  font-size: 14.5px;
  color: #0f172a;
  background: #fff;
  outline: none;
  transition: var(--smooth-transition);
  /* Remove scrollbar arrows from select elements */
  -moz-appearance: none;
  -webkit-appearance: none;
}
.um-input:focus {
  border-color: var(--neon-indigo);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
}
.um-checkbox-wrapper {
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  user-select: none;
  padding: 12px;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  transition: var(--smooth-transition);
}
.um-checkbox-wrapper:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
}
.um-checkbox {
  width: 20px;
  height: 20px;
  accent-color: var(--neon-indigo);
  cursor: pointer;
}

/* Modal Buttons */
.um-submit-btn {
  width: 100%;
  padding: 14px;
  border-radius: 14px;
  font-family: inherit;
  font-weight: 700;
  font-size: 15px;
  color: #fff;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: var(--spring-transition);
}
.um-submit-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(99, 102, 241, 0.25);
}

/* =============================================
   ACTIVITY MODAL v2 — WIDE HALF-SCREEN PANEL
   ============================================= */

/* The activity modal is much wider now */
.um-modal.um-modal-wide {
  max-width: 780px;
  width: 52vw;
  min-width: 540px;
  padding: 0;
  overflow: hidden;
}

/* Profile header band — gradient top */
.um-act-header {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #7c3aed 100%);
  padding: 32px 36px 28px;
  color: #fff;
  position: relative;
  overflow: hidden;
}
.um-act-header::after {
  content: '';
  position: absolute;
  top: -30%;
  right: -10%;
  width: 220px;
  height: 220px;
  border-radius: 50%;
  background: rgba(255,255,255,0.06);
}
.um-act-header-inner {
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative;
  z-index: 2;
}
.um-act-avatar {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  font-weight: 800;
  color: #6366f1;
  background: rgba(255,255,255,0.95);
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  flex-shrink: 0;
  position: relative;
}
.um-act-avatar .um-online-dot-white {
  position: absolute;
  bottom: -2px;
  right: -2px;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  background: #10b981;
  border: 3px solid #6366f1;
  box-shadow: 0 0 8px rgba(16,185,129,0.5);
}
.um-act-header-info h3 {
  margin: 0;
  font-size: 20px;
  font-weight: 800;
  color: #fff;
}
.um-act-header-info .um-act-email {
  font-size: 13px;
  color: rgba(255,255,255,0.75);
  margin-top: 3px;
  font-weight: 500;
}
.um-act-header-badge {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 6px;
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .05em;
  background: rgba(255,255,255,0.2);
  color: #fff;
  margin-top: 6px;
  backdrop-filter: blur(4px);
}

/* Body area */
.um-act-body {
  padding: 28px 36px 32px;
  max-height: calc(92vh - 120px);
  overflow-y: auto;
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.um-act-body::-webkit-scrollbar { display: none; }

/* Stats grid — 4-column */
.um-act-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-bottom: 28px;
}
.um-act-stat {
  text-align: center;
  padding: 18px 12px;
  border-radius: 16px;
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  position: relative;
  transition: var(--smooth-transition);
}
.um-act-stat:hover {
  border-color: #cbd5e1;
  background: #fff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
.um-act-stat .val {
  font-family: 'Sora', sans-serif;
  font-size: 24px;
  font-weight: 800;
  color: #1e293b;
}
.um-act-stat .lbl {
  font-size: 10px;
  color: #94a3b8;
  font-weight: 700;
  margin-top: 4px;
  text-transform: uppercase;
  letter-spacing: .02em;
}

/* ── Donut Chart Section ── */
.um-chart-section {
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  border-radius: 18px;
  padding: 24px;
  margin-bottom: 28px;
}
.um-chart-section-title {
  font-size: 13px;
  font-weight: 800;
  color: #334155;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.um-chart-section-title i {
  color: var(--neon-indigo);
}
.um-chart-layout {
  display: flex;
  align-items: center;
  gap: 32px;
}
.um-donut-wrap {
  position: relative;
  width: 160px;
  height: 160px;
  flex-shrink: 0;
}
.um-donut-center {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
}
.um-donut-center .big {
  font-size: 28px;
  font-weight: 800;
  color: #1e293b;
  line-height: 1;
}
.um-donut-center .small {
  font-size: 10px;
  font-weight: 700;
  color: #94a3b8;
  text-transform: uppercase;
  letter-spacing: .04em;
  margin-top: 2px;
}

/* Legend pills that double as filter buttons */
.um-chart-legend {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.um-legend-pill {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 12px;
  background: #fff;
  border: 1.5px solid #e2e8f0;
  cursor: pointer;
  transition: var(--smooth-transition);
  user-select: none;
}
.um-legend-pill:hover {
  border-color: #cbd5e1;
  box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  transform: translateX(3px);
}
.um-legend-pill.active {
  border-color: var(--neon-indigo);
  background: #eef2ff;
  box-shadow: 0 2px 10px rgba(99,102,241,0.1);
}
.um-legend-dot {
  width: 12px;
  height: 12px;
  border-radius: 4px;
  flex-shrink: 0;
}
.um-legend-label {
  flex: 1;
  font-size: 12.5px;
  font-weight: 700;
  color: #334155;
  text-transform: capitalize;
}
.um-legend-count {
  font-size: 14px;
  font-weight: 800;
  color: #1e293b;
  min-width: 24px;
  text-align: right;
}

/* ── Session Info Cards ── */
.um-session-cards {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 28px;
}
.um-session-card {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px 18px;
  border-radius: 14px;
  border: 1.5px solid;
  transition: var(--smooth-transition);
}
.um-session-card:hover { transform: translateY(-2px); }
.um-session-card.green {
  background: #ecfdf5;
  border-color: #a7f3d0;
}
.um-session-card.amber {
  background: #fffbeb;
  border-color: #fde68a;
}
.um-session-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
}
.um-session-icon.green { background: #d1fae5; color: #059669; }
.um-session-icon.amber { background: #fef3c7; color: #d97706; }
.um-session-card-info .sc-label {
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
}
.um-session-card.green .sc-label { color: #047857; }
.um-session-card.amber .sc-label { color: #92400e; }
.um-session-card-info .sc-value {
  font-size: 13px;
  font-weight: 700;
  margin-top: 3px;
}
.um-session-card.green .sc-value { color: #065f46; }
.um-session-card.amber .sc-value { color: #78350f; }

/* ── Timeline Section Header with active filter label ── */
.um-timeline-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}
.um-timeline-title {
  font-size: 13px;
  font-weight: 800;
  color: #334155;
  display: flex;
  align-items: center;
  gap: 8px;
}
.um-timeline-title i { color: #f59e0b; }
.um-timeline-filter-label {
  font-size: 11px;
  font-weight: 700;
  padding: 4px 12px;
  border-radius: 8px;
  background: #eef2ff;
  color: #4f46e5;
  border: 1px solid #c7d2fe;
}

/* ── The vertical timeline — redesigned ── */
.um-timeline-scroll {
  max-height: 380px;
  overflow-y: auto;
  padding-right: 4px;
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.um-timeline-scroll::-webkit-scrollbar { display: none; }

.um-timeline {
  position: relative;
  padding-left: 28px;
  margin-top: 4px;
}
.um-timeline::before {
  content: '';
  position: absolute;
  left: 8px;
  top: 8px;
  bottom: 8px;
  width: 3px;
  background: linear-gradient(to bottom, var(--neon-indigo), #e2e8f0);
  border-radius: 2px;
}
.um-timeline-entry {
  position: relative;
  margin-bottom: 16px;
  animation: timelineSlideIn 0.35s ease-out both;
}
.um-timeline-entry:last-child {
  margin-bottom: 0;
}
.um-timeline-dot {
  position: absolute;
  left: -28px;
  top: 5px;
  width: 19px;
  height: 19px;
  border-radius: 50%;
  background: #fff;
  border: 4px solid var(--neon-indigo);
  box-shadow: 0 0 0 4px #fff;
  transition: var(--spring-transition);
}
.um-timeline-entry:hover .um-timeline-dot {
  transform: scale(1.2);
  background: var(--neon-indigo);
}
.um-timeline-body {
  background: #fff;
  border: 1.5px solid #e2e8f0;
  padding: 14px 18px;
  border-radius: 14px;
  transition: var(--smooth-transition);
}
.um-timeline-entry:hover .um-timeline-body {
  border-color: rgba(99,102,241,0.2);
  box-shadow: 0 4px 12px rgba(99,102,241,0.04);
}

@keyframes timelineSlideIn {
  from { opacity: 0; transform: translateX(-12px); }
  to { opacity: 1; transform: translateX(0); }
}
.um-timeline-entry:nth-child(1) { animation-delay: 0.05s; }
.um-timeline-entry:nth-child(2) { animation-delay: 0.1s; }
.um-timeline-entry:nth-child(3) { animation-delay: 0.15s; }
.um-timeline-entry:nth-child(4) { animation-delay: 0.2s; }
.um-timeline-entry:nth-child(5) { animation-delay: 0.25s; }
.um-timeline-entry:nth-child(6) { animation-delay: 0.3s; }
.um-timeline-entry:nth-child(7) { animation-delay: 0.35s; }
.um-timeline-entry:nth-child(8) { animation-delay: 0.4s; }
.um-timeline-entry:nth-child(9) { animation-delay: 0.45s; }
.um-timeline-entry:nth-child(10) { animation-delay: 0.5s; }

/* SVG Chart Elements */
.um-chart-bar {
  transition: height 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), fill 0.3s;
  cursor: pointer;
}
.um-chart-bar:hover {
  fill: #4f46e5;
}

/* ── Custom Alert / Confirm Box Animation ── */
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-6px); }
  40%, 80% { transform: translateX(6px); }
}
.shake-animate {
  animation: shake 0.3s ease-in-out;
}

/* ── Donut segment animation ── */
@keyframes donutDraw {
  from { stroke-dashoffset: var(--circumference); }
  to { stroke-dashoffset: var(--target-offset); }
}

/* ── Edit/Create Modal — Segmented sections ── */
.um-form-section {
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  border-radius: 16px;
  padding: 20px;
  margin-bottom: 20px;
}
.um-form-section-title {
  font-size: 11px;
  font-weight: 800;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.um-form-section-title i {
  font-size: 13px;
  color: var(--neon-indigo);
}
.um-form-section .um-field-container:last-child {
  margin-bottom: 0;
}

/* Input icon prefix */
.um-input-icon-wrap {
  position: relative;
}
.um-input-icon-wrap .um-input {
  padding-left: 42px;
}
.um-input-icon-wrap .input-prefix-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 14px;
  color: #94a3b8;
  pointer-events: none;
  transition: color 0.2s;
}
.um-input-icon-wrap .um-input:focus ~ .input-prefix-icon,
.um-input-icon-wrap:focus-within .input-prefix-icon {
  color: var(--neon-indigo);
}

/* ── Empty state for timeline ── */
.um-empty-timeline {
  padding: 40px;
  text-align: center;
  color: #94a3b8;
  font-size: 13px;
  background: #f8fafc;
  border-radius: 14px;
  border: 1.5px dashed #e2e8f0;
}
.um-empty-timeline i {
  font-size: 28px;
  margin-bottom: 10px;
  display: block;
  opacity: .4;
}

/* ── Profile Personalization Pickers ── */
.avatar-picker-grid, .theme-picker-grid, .pet-picker-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 8px;
  margin-bottom: 6px;
}

/* Avatar Pickers */
.avatar-option {
  position: relative;
  cursor: pointer;
}
.avatar-option input[type="radio"] {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}
.avatar-option-preview {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  border: 2px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  color: #64748b;
  background: #fff;
  transition: var(--spring-transition);
  object-fit: cover;
}
.avatar-option-preview.initial-preview {
  background: #f1f5f9;
  border-style: dashed;
  font-family: 'Sora', sans-serif;
  text-transform: uppercase;
}
.avatar-option-preview.upload-preview {
  background: #f8fafc;
  color: #94a3b8;
  font-size: 16px;
}
.avatar-option input[type="radio"]:checked + .avatar-option-preview {
  border-color: var(--user-accent, #6366f1);
  transform: scale(1.15);
  box-shadow: 0 6px 16px color-mix(in srgb, var(--user-accent, #6366f1) 20%, transparent);
}

/* Color/Theme Pickers */
.theme-option {
  position: relative;
  cursor: pointer;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.theme-option input[type="radio"] {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}
.theme-color-dot {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: var(--theme-color);
  border: 2px solid #fff;
  box-shadow: 0 0 0 1.5px #e2e8f0;
  transition: var(--spring-transition);
  display: inline-block;
}
.theme-option input[type="radio"]:checked + .theme-color-dot {
  transform: scale(1.2);
  box-shadow: 0 0 0 2px var(--theme-color), 0 4px 10px rgba(0,0,0,0.15);
}

/* Pet Pickers */
.pet-option {
  position: relative;
  cursor: pointer;
}
.pet-option input[type="radio"] {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}
.pet-option-preview {
  padding: 6px 14px;
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  font-size: 12px;
  font-weight: 700;
  color: #475569;
  background: #fff;
  display: flex;
  align-items: center;
  gap: 6px;
  transition: var(--spring-transition);
}
.pet-option-preview.none-preview {
  background: #f8fafc;
}
.pet-option input[type="radio"]:checked + .pet-option-preview {
  border-color: var(--user-accent, #6366f1);
  background: color-mix(in srgb, var(--user-accent, #6366f1) 8%, transparent);
  color: var(--user-accent, #6366f1);
  transform: translateY(-2px);
  box-shadow: 0 4px 10px color-mix(in srgb, var(--user-accent, #6366f1) 10%, transparent);
}

/* ── Dynamic Theme Variable Overrides ── */
.um-avatar {
  background: linear-gradient(135deg, var(--user-accent, #6366f1), color-mix(in srgb, var(--user-accent, #6366f1) 80%, #000)) !important;
}
.um-role-badge.role-admin, .um-role-badge.role-staff {
  background: color-mix(in srgb, var(--user-accent, #6366f1) 8%, transparent) !important;
  color: var(--user-accent, #6366f1) !important;
  border: 1px solid color-mix(in srgb, var(--user-accent, #6366f1) 25%, transparent) !important;
}
.um-online-dot {
  box-shadow: 0 0 10px var(--user-accent, #6366f1);
}
.um-grid-card {
  border-top: 3px solid var(--user-accent, #6366f1);
}
.um-action-btn:hover {
  border-color: color-mix(in srgb, var(--user-accent, #6366f1) 35%, transparent) !important;
  color: var(--user-accent, #6366f1) !important;
  background: color-mix(in srgb, var(--user-accent, #6366f1) 8%, transparent) !important;
  box-shadow: 0 4px 12px color-mix(in srgb, var(--user-accent, #6366f1) 15%, transparent) !important;
}

/* ── Pet walking animations ── */
.um-pet-container {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 36px;
  pointer-events: none;
  overflow: visible;
  z-index: 10;
}
.um-grid-card {
  position: relative;
  overflow: visible !important;
  padding-bottom: 40px !important;
}
.um-pet {
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 32px;
  height: 32px;
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  image-rendering: pixelated;
  transform-origin: center;
  pointer-events: auto;
  cursor: grab;
  /* No CSS animation — JavaScript handles all movement */
  transition: none;
}

/* Subtle hop keyframe used by JS for the bobbing effect */
@keyframes pet-hop {
  0%, 100% { transform: var(--pet-dir, scaleX(1)) translateY(0); }
  50%      { transform: var(--pet-dir, scaleX(1)) translateY(-3px); }
}

.um-pet-container.modal-pet {
  border-top: none;
  bottom: 0;
  height: 36px;
  background: transparent;
  padding: 0 36px;
  box-sizing: border-box;
}
</style>
