/* ============================================================
   SWCMS - Main App JavaScript
   Municipality of Balilihan, Bohol
   ============================================================ */

const API = 'http://localhost:3000/api';

const BARANGAYS = [
  'Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur',
  'Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur',
  'Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)',
  'Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande',
  'Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog',
  'Sagasa','Sal-ing','San Isidro','San Roque','Santo Niño','Tagustusan'
];

const REGIONS = ['Region VII - Central Visayas'];
const PROVINCES = ['Bohol'];
const DISTRICTS = ['1st District','2nd District','3rd District'];
const MUNICIPALITY = 'Balilihan';

// ============================================================
// AUTH
// ============================================================
const Auth = {
  getUser() { try { return JSON.parse(localStorage.getItem('swcms_user')); } catch { return null; } },
  setUser(u) { localStorage.setItem('swcms_user', JSON.stringify(u)); },
  logout() { localStorage.removeItem('swcms_user'); window.location.href = 'index.html'; },
  require() {
    if (!this.getUser()) { window.location.href = 'index.html'; return false; }
    return true;
  }
};

// ============================================================
// API HELPER
// ============================================================
async function apiFetch(path, options = {}) {
  const user = Auth.getUser();
  const headers = { 'Content-Type': 'application/json' };
  if (user?.token) headers['Authorization'] = `Bearer ${user.token}`;
  try {
    const res = await fetch(API + path, { headers, ...options });
    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Request failed');
    return data;
  } catch (err) {
    showToast(err.message, 'error');
    throw err;
  }
}

// ============================================================
// TOAST
// ============================================================
function showToast(msg, type = 'success') {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle' };
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<i class="fas ${icons[type] || 'fa-info-circle'}"></i><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(20px)'; toast.style.transition = '.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}

// ============================================================
// MODAL HELPERS
// ============================================================
function openModal(id) {
  const el = document.getElementById(id);
  if (el) { el.classList.add('show'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
  const el = document.getElementById(id);
  if (el) { el.classList.remove('show'); document.body.style.overflow = ''; }
}
// Close modal on overlay click
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) closeModal(e.target.id);
});

// ============================================================
// TABS
// ============================================================
function initTabs(containerSelector) {
  const containers = document.querySelectorAll(containerSelector || '.tab-container');
  containers.forEach(container => {
    const btns = container.querySelectorAll('.tab-btn');
    const panels = container.querySelectorAll('.tab-panel');
    btns.forEach((btn, i) => {
      btn.addEventListener('click', () => {
        btns.forEach(b => b.classList.remove('active'));
        panels.forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        if (panels[i]) panels[i].classList.add('active');
      });
    });
    if (btns.length > 0) { btns[0].classList.add('active'); if (panels[0]) panels[0].classList.add('active'); }
  });
}

// ============================================================
// BARANGAY DROPDOWN POPULATE
// ============================================================
function populateBarangayDropdowns() {
  document.querySelectorAll('select.barangay-select').forEach(sel => {
    const val = sel.getAttribute('data-value') || '';
    sel.innerHTML = `<option value="">-- Select Barangay --</option>` +
      BARANGAYS.map(b => `<option value="${b}" ${b===val?'selected':''}>${b}</option>`).join('');
  });
}

// ============================================================
// DYNAMIC FAMILY MEMBER TABLE
// ============================================================
function initDynamicTable(tableId, addBtnId, rowTemplate) {
  const table = document.getElementById(tableId);
  const addBtn = document.getElementById(addBtnId);
  if (!table || !addBtn) return;
  let rowCount = 0;
  addBtn.addEventListener('click', () => {
    rowCount++;
    const tbody = table.querySelector('tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = rowTemplate(rowCount);
    tbody.appendChild(tr);
    tr.querySelector('.remove-row')?.addEventListener('click', () => tr.remove());
    tr.querySelectorAll('.age-calc').forEach(inp => {
      inp.addEventListener('change', () => calcAge(inp));
    });
  });
}

function calcAge(dobInput) {
  const dob = new Date(dobInput.value);
  if (isNaN(dob)) return;
  const age = Math.floor((Date.now() - dob) / (365.25 * 24 * 3600 * 1000));
  const ageField = dobInput.closest('tr')?.querySelector('.age-display') ||
                   document.getElementById(dobInput.getAttribute('data-age-target'));
  if (ageField) ageField.value = age;
}

// ============================================================
// GLOBAL SEARCH
// ============================================================
function initGlobalSearch() {
  const input = document.getElementById('globalSearch');
  const dropdown = document.getElementById('searchResults');
  if (!input) return;
  let debounceTimer;
  input.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    const q = input.value.trim();
    if (q.length < 2) { dropdown?.classList.remove('show'); return; }
    debounceTimer = setTimeout(async () => {
      try {
        const data = await apiFetch(`/search?q=${encodeURIComponent(q)}`);
        renderSearchResults(data, dropdown);
      } catch {}
    }, 300);
  });
  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !dropdown?.contains(e.target)) {
      dropdown?.classList.remove('show');
    }
  });
}

function renderSearchResults(results, dropdown) {
  if (!dropdown) return;
  if (!results.length) {
    dropdown.innerHTML = `<div class="search-result-item"><span class="sr-name text-muted">No results found</span></div>`;
    dropdown.classList.add('show'); return;
  }
  dropdown.innerHTML = results.map(r => `
    <div class="search-result-item" onclick="openFamilyProfile(${r.family_id})">
      <div class="sr-name">${r.full_name}</div>
      <div class="sr-meta"><i class="fas fa-map-marker-alt"></i> ${r.barangay} &bull; Family ID: ${r.family_id}</div>
    </div>`).join('');
  dropdown.classList.add('show');
}

function openFamilyProfile(familyId) {
  window.location.href = `faced.html?family_id=${familyId}&view=profile`;
}

// ============================================================
// SIDEBAR ACTIVE STATE
// ============================================================
function initSidebarActive() {
  const page = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-item').forEach(item => {
    if (item.getAttribute('href') === page) item.classList.add('active');
  });
  const user = Auth.getUser();
  if (user) {
    const nameEl = document.getElementById('sidebarUserName');
    const roleEl = document.getElementById('sidebarUserRole');
    const avatarEl = document.getElementById('sidebarAvatar');
    if (nameEl) nameEl.textContent = user.name || 'User';
    if (roleEl) roleEl.textContent = user.role || 'Staff';
    if (avatarEl) avatarEl.textContent = (user.name || 'U').charAt(0).toUpperCase();
  }
}

// ============================================================
// STATUS BADGE HELPER
// ============================================================
function statusBadge(status) {
  const map = {
    'Pending': 'badge-pending', 'Approved': 'badge-approved',
    'Released': 'badge-released', 'Rejected': 'badge-rejected',
    'Cancelled': 'badge-cancelled', 'Active': 'badge-active',
    'Deceased': 'badge-deceased', 'New': 'badge-blue',
    'Renewal': 'badge-purple', 'Disapproved': 'badge-rejected'
  };
  return `<span class="badge ${map[status] || 'badge-blue'}">${status}</span>`;
}

// ============================================================
// FORMAT HELPERS
// ============================================================
function fmt(val, fallback = '—') { return val || fallback; }
function fmtDate(d) { if (!d) return '—'; const dt = new Date(d); return isNaN(dt) ? d : dt.toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'}); }
function fmtCurrency(v) { return '₱' + (parseFloat(v)||0).toLocaleString('en-PH', {minimumFractionDigits:2}); }

// ============================================================
// CONFIRM DIALOG
// ============================================================
function confirmAction(msg) { return window.confirm(msg); }

// ============================================================
// PRINT
// ============================================================
function printReport(title) {
  document.title = `${title} - SWCMS Balilihan`;
  window.print();
}

// ============================================================
// PAGINATION HELPER
// ============================================================
function renderPagination(containerId, total, page, limit, onPage) {
  const container = document.getElementById(containerId);
  if (!container) return;
  const pages = Math.ceil(total / limit);
  if (pages <= 1) { container.innerHTML = ''; return; }
  let html = `<button class="page-btn" onclick="(${onPage})(${page-1})" ${page===1?'disabled':''}><i class="fas fa-chevron-left"></i></button>`;
  for (let p = 1; p <= pages; p++) {
    if (p === 1 || p === pages || (p >= page-1 && p <= page+1)) {
      html += `<button class="page-btn ${p===page?'active':''}" onclick="(${onPage})(${p})">${p}</button>`;
    } else if (p === page-2 || p === page+2) {
      html += `<span class="page-btn" style="border:none;cursor:default">…</span>`;
    }
  }
  html += `<button class="page-btn" onclick="(${onPage})(${page+1})" ${page===pages?'disabled':''}><i class="fas fa-chevron-right"></i></button>`;
  container.innerHTML = html;
}

// ============================================================
// SIDEBAR HTML (shared across pages)
// ============================================================
function renderSidebar(activePage) {
  const navItems = [
    { href: 'dashboard.html', icon: 'fa-chart-bar', label: 'Dashboard', cls: '' },
    { href: 'faced.html', icon: 'fa-folder-open', label: 'FACED', cls: 'mod-faced' },
    { href: 'aics.html', icon: 'fa-file-alt', label: 'AICS', cls: 'mod-aics' },
    { href: 'senior.html', icon: 'fa-id-badge', label: 'Senior Citizen', cls: 'mod-senior' },
    { href: 'solo_parent.html', icon: 'fa-file', label: 'Solo Parent', cls: 'mod-solo' },
    { href: 'eccd.html', icon: 'fa-cube', label: 'ECCD', cls: 'mod-eccd' },
    { href: 'pwd.html', icon: 'fa-wheelchair', label: 'PWD', cls: 'mod-pwd' },
    { href: 'reports.html', icon: 'fa-print', label: 'Reports', cls: '' },
    { href: 'users.html', icon: 'fa-cog', label: 'Users & Settings', cls: '' },
  ];
  return `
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
      ${navItems.map(item => `
        <a href="${item.href}" class="nav-item ${item.cls} ${item.href === activePage ? 'active' : ''}">
          <span class="nav-icon"><i class="fas ${item.icon}"></i></span>
          <span>${item.label}</span>
        </a>
      `).join('')}
    </nav>
    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar" id="sidebarAvatar">A</div>
        <div class="user-details">
          <div class="user-name" id="sidebarUserName">Admin</div>
          <div class="user-role" id="sidebarUserRole">Administrator</div>
        </div>
        <button class="btn-logout" onclick="Auth.logout()" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
      </div>
    </div>
  </aside>`;
}

// ============================================================
// TOPBAR HTML
// ============================================================
function renderTopbar(title) {
  return `
  <header class="topbar no-print">
    <div class="topbar-title">${title}</div>
    <div class="topbar-search">
      <i class="fas fa-search search-icon"></i>
      <input type="text" id="globalSearch" placeholder="Search family by name…" autocomplete="off">
      <div class="search-results-dropdown" id="searchResults"></div>
    </div>
  </header>`;
}

// ============================================================
// INIT ON DOM READY
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
  initSidebarActive();
  populateBarangayDropdowns();
  initTabs();
  initGlobalSearch();

  // Auto-calculate age from birthdate fields
  document.querySelectorAll('.dob-input').forEach(inp => {
    inp.addEventListener('change', () => {
      const targetId = inp.getAttribute('data-age-target');
      if (!targetId) return;
      const target = document.getElementById(targetId);
      if (!target) return;
      const age = Math.floor((Date.now() - new Date(inp.value)) / (365.25*24*3600*1000));
      target.value = isNaN(age) ? '' : age;
    });
  });
});