<style>
:root { --sc-primary: #7c3aed; --sc-dark: #5b21b6; --sc-light: #f5f3ff; --sc-shadow: rgba(124,58,237,.25); }
body[data-theme="male"] { --sc-primary: #3b82f6; --sc-dark: #1d4ed8; --sc-light: #eff6ff; --sc-shadow: rgba(59,130,246,.25); }
body[data-theme="female"] { --sc-primary: #ec4899; --sc-dark: #be185d; --sc-light: #fdf2f8; --sc-shadow: rgba(236,72,153,.25); }
.topbar { height: auto !important; min-height: 80px; padding-top: 14px !important; padding-bottom: 14px !important; }
.topbar-title { width: 100%; font-size: unset !important; font-weight: unset !important; }
.section-card { border: 2px solid #e2e8f0; border-radius: 14px; margin-bottom: 24px; overflow: hidden; background: #fff; }
.section-header { padding: 14px 20px; font-weight: 800; font-size: 15px; text-transform: uppercase; letter-spacing: .5px; color: #334155; background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 10px; }
.section-header i { color: var(--sc-primary); }
.section-body { padding: 20px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group label { display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 6px; }
.form-group .form-control { width: 100%; padding: 10px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: border-color .2s, box-shadow .2s; }
.form-group .form-control:focus { border-color: var(--sc-primary); outline: none; box-shadow: 0 0 0 3px var(--sc-shadow); }
.text-danger { color: #ef4444; }
.validation-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.validation-overlay.show { opacity: 1; pointer-events: auto; }
.validation-box { background: #fff; border-radius: 16px; padding: 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,.2); }
/* Dynamic tables — spacious flat design */
.dynamic-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; table-layout: fixed; }
.dynamic-table th { background: linear-gradient(135deg, #f8fafc, #f1f5f9); font-size: 11px; text-transform: uppercase; letter-spacing: .5px; padding: 12px 14px; font-weight: 800; color: #475569; border-bottom: 2px solid #e2e8f0; text-align: left; }
.dynamic-table td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; }
.dynamic-table tr:last-child td { border-bottom: none; }
.dynamic-table input, .dynamic-table select { width: 100%; border: 2px solid transparent; padding: 9px 10px; background: transparent; outline: none; font-size: 13px; border-radius: 6px; transition: all .2s; box-sizing: border-box; }
.dynamic-table input:focus, .dynamic-table select:focus { background: #fff; border-color: var(--sc-primary); box-shadow: 0 0 0 3px var(--sc-shadow); }
.dynamic-table tr:hover td { background: var(--sc-light); }
/* Family table column widths */
.dynamic-table .col-name { width: 25%; }
.dynamic-table .col-age { width: 10%; }
.dynamic-table .col-sex { width: 12%; }
.dynamic-table .col-status { width: 15%; }
.dynamic-table .col-rel { width: 15%; }
.dynamic-table .col-edu { width: 15%; }
.dynamic-table .col-action { width: 8%; }
/* Org table column widths */
.dynamic-table .col-org-name { width: 40%; }
.dynamic-table .col-org-pos { width: 25%; }
.dynamic-table .col-org-period { width: 27%; }
.btn-remove-row { background: #fee2e2; color: #dc2626; border: none; border-radius: 6px; padding: 6px 10px; cursor: pointer; transition: all 0.2s; font-size: 11px; font-weight: bold; }
.btn-remove-row:hover { background: #dc2626; color: #fff; }
</style>
