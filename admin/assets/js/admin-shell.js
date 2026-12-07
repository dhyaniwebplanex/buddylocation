/**
 * Live admin shell — mini sidebar (320/88) + nav drawer helpers.
 * Does not load sample-shell.js. Storage key from #adminShell[data-mini-key].
 */
(function (global) {
  'use strict';

  function $(sel, root) {
    return (root || document).querySelector(sel);
  }

  function miniKey() {
    var shell = $('.admin-shell') || $('#adminShell');
    return (shell && shell.getAttribute('data-mini-key')) || 'admin_shell_mini';
  }

  function applyMini(on) {
    var shell = $('#adminShell') || $('.admin-shell');
    if (!shell) return;
    shell.classList.toggle('is-mini', !!on);
    var btn = $('#adminShellCollapseBtn');
    if (btn) {
      var label = on ? 'Expand sidebar' : 'Collapse sidebar';
      btn.setAttribute('title', label);
      btn.setAttribute('aria-label', label);
      btn.setAttribute('aria-expanded', on ? 'false' : 'true');
    }
    try {
      localStorage.setItem(miniKey(), on ? '1' : '0');
    } catch (e) {}
  }

  function initMini() {
    var preferred = false;
    try {
      preferred = localStorage.getItem(miniKey()) === '1';
    } catch (e) {}
    applyMini(preferred);
    var btn = $('#adminShellCollapseBtn');
    if (btn && !btn._adminShellMiniBound) {
      btn._adminShellMiniBound = true;
      btn.addEventListener('click', function () {
        var shell = $('#adminShell') || $('.admin-shell');
        if (!shell) return;
        applyMini(!shell.classList.contains('is-mini'));
      });
    }
  }

  function toggleAdminShellNav() {
    var shell = $('#adminShell');
    var btn = $('#adminShellMenuBtn');
    if (!shell) return;
    var open = shell.classList.toggle('is-nav-open');
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  function closeAdminShellNav() {
    var shell = $('#adminShell');
    var btn = $('#adminShellMenuBtn');
    if (shell) shell.classList.remove('is-nav-open');
    if (btn) btn.setAttribute('aria-expanded', 'false');
  }

  function init() {
    initMini();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  global.AdminShell = {
    miniKey: miniKey,
    applyMini: applyMini,
    initMini: initMini,
    toggleNav: toggleAdminShellNav,
    closeNav: closeAdminShellNav
  };

  global.toggleAdminShellNav = toggleAdminShellNav;
  global.closeAdminShellNav = closeAdminShellNav;
})(typeof window !== 'undefined' ? window : this);
