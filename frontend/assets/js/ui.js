/**
 * Doukkane — UI Helpers
 * Toast notifications, modals, renderers.
 */
const UI = (() => {
  function toast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }
    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px">${type === 'success' ? 'check_circle' : type === 'error' ? 'error' : 'warning'}</span> ${escapeHtml(message)}`;
    container.appendChild(el);
    requestAnimationFrame(() => el.classList.add('show'));
    setTimeout(() => { el.classList.remove('show'); setTimeout(() => el.remove(), 300); }, 3500);
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  function formatMoney(amount, currency = 'MAD') {
    return new Intl.NumberFormat('fr-MA', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount) + ' ' + currency;
  }

  function formatDate(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr);
    return d.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
  }

  function formatDateTime(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr);
    return d.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  }

  function showModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add('active');
  }

  function hideModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.remove('active');
  }

  function renderPagination(container, page, totalPages, onPageChange) {
    if (totalPages <= 1) { container.innerHTML = ''; return; }
    let html = `<span class="pagination-info">Page ${page} sur ${totalPages}</span><div class="pagination-btns">`;
    html += `<button class="pagination-btn" ${page <= 1 ? 'disabled' : ''} data-page="${page - 1}">&laquo;</button>`;
    const start = Math.max(1, page - 2);
    const end = Math.min(totalPages, page + 2);
    for (let i = start; i <= end; i++) {
      html += `<button class="pagination-btn ${i === page ? 'active' : ''}" data-page="${i}">${i}</button>`;
    }
    html += `<button class="pagination-btn" ${page >= totalPages ? 'disabled' : ''} data-page="${page + 1}">&raquo;</button>`;
    html += '</div>';
    container.innerHTML = html;
    container.querySelectorAll('.pagination-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const p = parseInt(btn.dataset.page);
        if (!isNaN(p) && p >= 1 && p <= totalPages) onPageChange(p);
      });
    });
  }

  function renderNav(activePage) {
    const user = Auth.getUser();
    if (!user) return '';
    const perms = user.permissions || [];
    const isAdmin = Auth.isAdmin();

    const tabs = [
      { id: 'dashboard', label: 'Accueil', icon: 'home', perm: 'dashboard_consulter' },
      { id: 'articles', label: 'Articles', icon: 'inventory_2', perm: 'articles_consulter' },
      { id: 'categories', label: 'Catégories', icon: 'category', perm: 'categories_gerer' },
      { id: 'caisse', label: 'Caisse', icon: 'point_of_sale', perm: 'vente' },
      { id: 'factures', label: 'Factures', icon: 'receipt_long', perm: 'factures_consulter' },
      { id: 'utilisateurs', label: 'Utilisateurs', icon: 'people', perm: 'utilisateurs_gerer' },
      { id: 'parametres', label: 'Paramètres', icon: 'settings', perm: 'parametres_gerer' },
    ];

    const visibleTabs = tabs.filter(t => perms.includes(t.perm));

    let html = `
    <header class="topbar">
      <span class="topbar-brand">Doukkane</span>
      <div class="topbar-search">
        <span class="material-symbols-outlined search-icon">search</span>
        <input type="text" placeholder="Rechercher..." id="global-search" />
      </div>
      <div class="topbar-right">
        <button class="topbar-btn" title="Notifications"><span class="material-symbols-outlined">notifications</span></button>
        <div class="topbar-avatar" title="${escapeHtml(user.prenom + ' ' + user.nom)}">${Auth.getInitials()}</div>
        <button class="topbar-btn" id="btn-logout" title="Déconnexion"><span class="material-symbols-outlined">logout</span></button>
      </div>
    </header>
    <nav class="menubar">
      <div class="menubar-inner">`;

    for (const tab of visibleTabs) {
      const active = tab.id === activePage ? ' active' : '';
      const href = tab.id === 'dashboard' ? '/frontend/pages/dashboard.html' :
                   `/frontend/pages/${tab.id}.html`;
      html += `<a class="menubar-link${active}" href="${href}">${tab.label}</a>`;
    }

    html += `</div></nav>`;
    return html;
  }

  function initNav(activePage) {
    const navEl = document.getElementById('app-nav');
    if (navEl) navEl.innerHTML = renderNav(activePage);

    const logoutBtn = document.getElementById('btn-logout');
    if (logoutBtn) logoutBtn.addEventListener('click', () => Auth.logout());
  }

  return { toast, escapeHtml, formatMoney, formatDate, formatDateTime, showModal, hideModal, renderPagination, initNav, renderNav };
})();
