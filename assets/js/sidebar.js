/* ================================================================
   sidebar.js — Toggle sidebar open/close, persist state
   Include AFTER Bootstrap JS on every page
================================================================ */

(function () {
  const STORAGE_KEY = 'masavu_sb_open';
  const SB_WIDTH    = '260px';
  const SB_ZERO     = '0';

  function applyState(open, animate) {
    const body    = document.body;
    const topbar  = document.querySelector('.topbar');
    const footer  = document.querySelector('footer');
    const main    = document.querySelector('.main-content');

    if (!animate) {
      body.style.transition    = 'none';
      if (topbar) topbar.style.transition = 'none';
      if (footer) footer.style.transition = 'none';
      if (main)   main.style.transition   = 'none';
    }

    if (open) {
      body.classList.remove('sidebar-collapsed');
    } else {
      body.classList.add('sidebar-collapsed');
    }

    if (!animate) {
      // Re-enable transitions after a tick
      requestAnimationFrame(() => {
        body.style.transition    = '';
        if (topbar) topbar.style.transition = '';
        if (footer) footer.style.transition = '';
        if (main)   main.style.transition   = '';
      });
    }
  }

  function toggleSidebar() {
    const isOpen = !document.body.classList.contains('sidebar-collapsed');
    const newState = !isOpen;
    localStorage.setItem(STORAGE_KEY, newState ? '1' : '0');
    applyState(newState, true);
    updateIcon(newState);
  }

  function updateIcon(open) {
    const btn = document.getElementById('toggleSidebar');
    if (!btn) return;
    // Keep it as bi-list always — it's a hamburger regardless of state
    btn.className = 'bi bi-list';
  }

  function initSidebar() {
    const stored = localStorage.getItem(STORAGE_KEY);
    // Default: open (1). Only collapse if explicitly stored as '0'
    const open = stored !== '0';
    applyState(open, false);

    const btn = document.getElementById('toggleSidebar');
    if (btn) btn.addEventListener('click', toggleSidebar);
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSidebar);
  } else {
    initSidebar();
  }

  // Expose globally so pages can call if needed
  window.toggleSidebar = toggleSidebar;
})();
