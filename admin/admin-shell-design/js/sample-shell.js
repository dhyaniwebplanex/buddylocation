(function () {
  'use strict';

  var THEME_KEY = 'admin_theme';

  function $(sel, root) {
    return (root || document).querySelector(sel);
  }

  function $all(sel, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(sel));
  }

  function miniKey() {
    var shell = $('.admin-shell');
    return (shell && shell.getAttribute('data-mini-key')) || 'admin_shell_sample_mini';
  }

  function applyMini(on) {
    var shell = $('.admin-shell');
    if (!shell) return;
    shell.classList.toggle('is-mini', !!on);
    var btn = $('#sampleCollapseBtn');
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
    var btn = $('#sampleCollapseBtn');
    if (btn) {
      btn.addEventListener('click', function () {
        var shell = $('.admin-shell');
        applyMini(!shell.classList.contains('is-mini'));
      });
    }
  }

  function initNavDrawer() {
    var shell = $('.admin-shell');
    var openBtn = $('#sampleMenuBtn');
    var backdrop = $('#sampleBackdrop');
    function setOpen(on) {
      if (!shell) return;
      shell.classList.toggle('is-nav-open', !!on);
    }
    if (openBtn) openBtn.addEventListener('click', function () { setOpen(true); });
    if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });
  }

  function initThemeToggle() {
    var btn = $('#sampleThemeBtn');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var cur = document.documentElement.getAttribute('data-theme') || 'light';
      var next = cur === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      document.body.setAttribute('data-theme', next);
      try { localStorage.setItem(THEME_KEY, next); } catch (e) {}
    });
  }

  window.sampleNav = function (tab, el) {
    $all('.sample-nav-item').forEach(function (n) {
      n.classList.toggle('is-active', n === el);
    });
    $all('.sample-panel').forEach(function (p) {
      p.classList.toggle('is-active', p.getAttribute('data-panel') === tab);
    });

    var titles = {
      kit: ['Design Kit', 'Theme, building blocks, and page templates (sample only)'],
      dashboard: ['Dashboard', "Today's enquiries, bookings and payments at a glance"],
      enquiries: ['Enquiries', 'Pipeline and follow-ups'],
      members: ['Members', 'Active and past members'],
      testimonials: ['Testimonials', 'Published member stories'],
      bookings: ['Booking', 'Desk and room bookings'],
      transactions: ['Transactions', 'Payments and invoices'],
      agreements: ['Agreement', 'Contracts and renewals'],
      settings: ['Settings', 'Admin preferences']
    };
    var t = titles[tab] || [tab, ''];
    var titleEl = $('#adminShellTopbarTitle');
    var subEl = $('#adminShellTopbarSubtitle');
    if (titleEl) titleEl.textContent = t[0];
    if (subEl) subEl.textContent = t[1];

    var shell = $('.admin-shell');
    if (shell) shell.classList.remove('is-nav-open');

    if (tab === 'dashboard' || tab === 'kit') {
      setTimeout(function () {
        if (window.SampleCharts) window.SampleCharts.renderAll();
      }, 40);
    }
  };

  function initDonut() {
    /* Area + bar + donut charts: Chart.js via sample-charts.js */
    if (window.SampleCharts && typeof window.SampleCharts.renderAll === 'function') {
      window.SampleCharts.renderAll();
    }
  }

  function initKitNav() {
    $all('.kit-nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        $all('.kit-nav-link').forEach(function (l) { l.classList.remove('is-active'); });
        link.classList.add('is-active');
      });
    });
  }

  var MODAL_FOCUSABLE = 'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';
  var activeModalClose = null;
  var activeModalPrevFocus = null;

  function lucideIcon(name) {
    var common = 'class="ds-toast-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
    if (name === 'success') {
      return '<svg ' + common + '><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';
    }
    if (name === 'error') {
      return '<svg ' + common + '><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>';
    }
    if (name === 'warning') {
      return '<svg ' + common + '><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
    }
    if (name === 'loading') {
      return '<svg ' + common + '><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>';
    }
    /* info */
    return '<svg ' + common + '><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>';
  }

  function lucideInboxSm() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>';
  }

  function bindModal(backdropId, openIds, closeIds, onConfirm) {
    var backdrop = $('#' + backdropId);
    if (!backdrop) return;
    var dialog = backdrop.querySelector('.ds-modal');
    var keyHandler = null;

    function trapTab(e) {
      if (e.key !== 'Tab' || !dialog) return;
      var nodes = dialog.querySelectorAll(MODAL_FOCUSABLE);
      if (!nodes.length) return;
      var first = nodes[0];
      var last = nodes[nodes.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }

    function open() {
      activeModalPrevFocus = document.activeElement;
      backdrop.hidden = false;
      backdrop.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      activeModalClose = close;
      keyHandler = function (e) {
        if (e.key === 'Escape') {
          close();
          return;
        }
        trapTab(e);
      };
      window.addEventListener('keydown', keyHandler);
      window.setTimeout(function () {
        var field = dialog && dialog.querySelector('input:not([disabled]), textarea:not([disabled]), select:not([disabled])');
        (field || dialog || backdrop).focus();
      }, 0);
    }

    function close() {
      backdrop.classList.remove('is-open');
      backdrop.hidden = true;
      if (keyHandler) {
        window.removeEventListener('keydown', keyHandler);
        keyHandler = null;
      }
      if (activeModalClose === close) {
        activeModalClose = null;
        document.body.style.overflow = '';
        if (activeModalPrevFocus && activeModalPrevFocus.focus) {
          try { activeModalPrevFocus.focus(); } catch (err) {}
        }
        activeModalPrevFocus = null;
      }
    }

    (openIds || []).forEach(function (id) {
      var btn = $('#' + id);
      if (btn) btn.addEventListener('click', open);
    });
    (closeIds || []).forEach(function (id) {
      var btn = $('#' + id);
      if (btn) btn.addEventListener('click', close);
    });
    $all('[data-modal-close]', backdrop).forEach(function (btn) {
      btn.addEventListener('click', close);
    });
    backdrop.addEventListener('click', function (e) {
      if (e.target === backdrop) close();
    });
    if (dialog) {
      dialog.addEventListener('click', function (e) {
        e.stopPropagation();
      });
    }
    if (onConfirm) {
      var confirmBtn = onConfirm.btnId ? $('#' + onConfirm.btnId) : null;
      if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
          if (onConfirm.guard && !onConfirm.guard()) return;
          onConfirm.run(close);
        });
      }
    }
    return { open: open, close: close };
  }

  function initFeedbackModals() {
    bindModal('kitConfirmBackdrop', ['kitOpenConfirmBtn'], ['kitConfirmCancel'], {
      btnId: 'kitConfirmSend',
      run: function (close) {
        close();
        showToast('success', 'Confirmed');
      }
    });
    var dangerTyped = $('#kitDangerTyped');
    var dangerConfirm = $('#kitDangerConfirm');
    if (dangerTyped && dangerConfirm) {
      dangerTyped.addEventListener('input', function () {
        dangerConfirm.disabled = dangerTyped.value.trim() !== 'DELETE';
      });
    }
    bindModal('kitDangerBackdrop', ['kitOpenDangerBtn'], ['kitDangerCancel'], {
      btnId: 'kitDangerConfirm',
      guard: function () {
        return dangerTyped && dangerTyped.value.trim() === 'DELETE';
      },
      run: function (close) {
        close();
        if (dangerTyped) dangerTyped.value = '';
        if (dangerConfirm) dangerConfirm.disabled = true;
        showToast('success', 'Customer Deleted');
      }
    });

    var formName = $('#kitModalCustomerName');
    var formSave = $('#kitFormModalSave');
    function syncFormSave() {
      if (formSave) formSave.disabled = !(formName && formName.value.trim());
    }
    if (formName) {
      formName.addEventListener('input', syncFormSave);
      syncFormSave();
    }
    bindModal('kitFormModalBackdrop', ['kitOpenFormModalBtn'], ['kitFormModalCancel'], {
      btnId: 'kitFormModalSave',
      guard: function () {
        return formName && formName.value.trim();
      },
      run: function (close) {
        close();
        if (formName) formName.value = '';
        var catHidden = $('#kitModalCustomerCategory');
        if (catHidden) {
          catHidden.value = '';
          catHidden.dispatchEvent(new Event('change', { bubbles: true }));
        }
        var catDisplay = $('#kitModalCategoryTrigger .ds-listbox-display');
        if (catDisplay) catDisplay.textContent = '';
        var catField = formName && formName.closest('.ds-modal-body');
        if (catField) {
          $all('[data-field]', catField).forEach(function (f) { f.classList.remove('is-filled'); });
        }
        syncFormSave();
        showToast('success', 'Customer Saved');
      }
    });
    bindModal('kitModalBackdrop', [], ['kitModalCancel'], {
      btnId: 'kitModalConfirm',
      run: function (close) {
        close();
        showToast('success', 'Deleted');
      }
    });
  }

  function showToast(kind, message, opts) {
    var host = $('#kitToastHost');
    if (!host) return;
    opts = opts || {};
    var tone = kind === 'loading' ? 'loading' : (kind === 'error' ? 'error' : kind);
    var el = document.createElement('div');
    el.className = 'ds-toast ds-toast-' + tone + (kind === 'loading' ? ' ds-toast-loading' : '');
    el.setAttribute('role', 'status');
    el.innerHTML = lucideIcon(tone) + '<span class="ds-toast-msg">' + message + '</span>';
    if (opts.actionLabel) {
      var action = document.createElement('button');
      action.type = 'button';
      action.className = 'ds-toast-action';
      action.textContent = opts.actionLabel;
      action.addEventListener('click', function () {
        if (opts.onAction) opts.onAction();
        el.remove();
      });
      el.appendChild(action);
    }
    host.appendChild(el);
    var ttl = opts.duration != null ? opts.duration : 4000;
    if (ttl > 0 && kind !== 'loading') {
      setTimeout(function () {
        if (el.parentNode) el.remove();
      }, ttl);
    }
    return el;
  }

  function initKitToasts() {
    $all('[data-kit-toast]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var kind = btn.getAttribute('data-kit-toast');
        if (kind === 'success') showToast('success', 'Customer Saved');
        else if (kind === 'error') showToast('error', 'Something Went Wrong');
        else if (kind === 'info') showToast('info', 'Sync Started In The Background');
        else if (kind === 'warning') showToast('warning', 'Your Plan Renews In 3 Days');
        else if (kind === 'promise') {
          var loading = showToast('loading', 'Saving Customer...', { duration: 0 });
          setTimeout(function () {
            if (loading.parentNode) loading.remove();
            showToast('success', 'Customer Saved');
          }, 1500);
        } else if (kind === 'action') {
          showToast('info', 'Customer Archived', {
            duration: 6000,
            actionLabel: 'Undo',
            onAction: function () { showToast('success', 'Customer Restored'); }
          });
        }
      });
    });
    var fpSave = $('#kitFormPageSave');
    if (fpSave) {
      fpSave.addEventListener('click', function () {
        var loading = showToast('loading', 'Saving Customer...', { duration: 0 });
        setTimeout(function () {
          if (loading.parentNode) loading.remove();
          showToast('success', 'Customer Saved');
        }, 1000);
      });
    }
  }

  function initKitTabs() {
    $all('[data-kit-tabs]').forEach(function (root) {
      $all('.ds-tab', root).forEach(function (tab) {
        tab.addEventListener('click', function () {
          $all('.ds-tab', root).forEach(function (t) {
            var on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
          });
        });
      });
    });
  }

  function initKitSegmented() {
    $all('[data-kit-segmented]').forEach(function (root) {
      $all('.ds-segmented-btn', root).forEach(function (btn) {
        btn.addEventListener('click', function () {
          $all('.ds-segmented-btn', root).forEach(function (b) {
            var on = b === btn;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-checked', on ? 'true' : 'false');
          });
        });
      });
    });
  }

  function initFilterDemo() {
    var form = $('#kitFilterDemo');
    if (!form) return;
    var pills = $('#kitAppliedPills');
    var empty = $('#kitAppliedEmpty');
    var countEl = $('#kitAppliedCount');
    var submitBtn = $('#kitDemoFilterSubmit');
    var rangeError = $('#kitDemoRangeError');
    var appliedCount = 0;
    var appliedChips = [];

    var STATUS_LABELS = {
      booked: 'Booked',
      visited: 'Visited',
      cancelled: 'Cancelled',
      'no-appointment': 'No Appointment',
      pending: 'Pending',
      missed: 'Missed'
    };

    function formatDateChip(iso) {
      if (!iso) return '';
      var parts = String(iso).split('-');
      if (parts.length !== 3) return iso;
      return parts[2] + '/' + parts[1] + '/' + parts[0];
    }

    function readDraft() {
      return {
        q: (($('#kitDemoSearch') || {}).value || '').trim(),
        status: (($('#kitDemoStatusValue') || {}).value || ''),
        category: (($('#kitDemoCategoryValue') || {}).value || ''),
        created_from: (($('#kitDemoCreatedFromValue') || {}).value || ''),
        created_to: (($('#kitDemoCreatedToValue') || {}).value || '')
      };
    }

    function isInvalidRange(values) {
      return !!(values.created_from && values.created_to && values.created_to < values.created_from);
    }

    function activeCount(values) {
      var n = 0;
      if (values.q) n += 1;
      if (values.status) n += 1;
      if (values.category) n += 1;
      if (values.created_from || values.created_to) n += 1;
      return n;
    }

    function chipEntries(values) {
      var out = [];
      if (values.q) out.push({ key: 'Search', val: values.q });
      if (values.status) out.push({ key: 'Status', val: STATUS_LABELS[values.status] || values.status });
      if (values.category) out.push({ key: 'Category', val: values.category });
      if (values.created_from) out.push({ key: 'Created From', val: formatDateChip(values.created_from) });
      if (values.created_to) out.push({ key: 'Created To', val: formatDateChip(values.created_to) });
      return out;
    }

    function syncRangeValidity() {
      var invalid = isInvalidRange(readDraft());
      if (rangeError) rangeError.hidden = !invalid;
      if (submitBtn) submitBtn.disabled = invalid;
      var toHidden = $('#kitDemoCreatedToValue');
      var toField = toHidden && toHidden.closest ? toHidden.closest('.ds-field') : null;
      if (toField) toField.classList.toggle('is-error', invalid);
      return !invalid;
    }

    function renderApplied() {
      if (countEl) countEl.textContent = appliedCount + ' Active Filters';
      if (!pills || !empty) return;
      if (!appliedChips.length) {
        pills.hidden = true;
        pills.innerHTML = '';
        empty.hidden = false;
        return;
      }
      empty.hidden = true;
      pills.hidden = false;
      pills.innerHTML = appliedChips.map(function (a) {
        return '<span class="ds-applied-pill">' + a.key + '<span aria-hidden="true">·</span><strong>' + a.val + '</strong></span>';
      }).join('');
    }

    function commitApplied(values) {
      appliedCount = activeCount(values);
      appliedChips = chipEntries(values);
      renderApplied();
    }

    function clearListbox(hiddenId) {
      var hidden = $(hiddenId);
      if (!hidden) return;
      var root = hidden.closest('[data-kit-listbox]');
      if (!root) return;
      var clearBtn = root.querySelector('.ds-listbox-clear');
      if (clearBtn && !clearBtn.hidden) {
        clearBtn.click();
        return;
      }
      var allOpt = root.querySelector('.ds-listbox-option[data-value=""]');
      if (allOpt) allOpt.click();
    }

    function clearDatePicker(hiddenId) {
      var hidden = $(hiddenId);
      if (!hidden) return;
      var root = hidden.closest('[data-date-picker]');
      var display = root ? root.querySelector('.ds-input-date-display') : null;
      if (display) {
        display.value = '';
        display.dispatchEvent(new Event('input', { bubbles: true }));
        display.dispatchEvent(new Event('blur', { bubbles: true }));
        return;
      }
      if (hidden.value) {
        hidden.value = '';
        hidden.dispatchEvent(new Event('change', { bubbles: true }));
      }
      var field = hidden.closest('.ds-field-float');
      if (field) syncFloatField(field);
    }

    function resetDraft() {
      var search = $('#kitDemoSearch');
      if (search) {
        search.value = '';
        var searchField = search.closest('.ds-field-float');
        if (searchField) syncFloatField(searchField);
      }
      clearListbox('#kitDemoStatusValue');
      clearListbox('#kitDemoCategoryValue');
      clearDatePicker('#kitDemoCreatedFromValue');
      clearDatePicker('#kitDemoCreatedToValue');
      syncRangeValidity();
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!syncRangeValidity()) return;
      commitApplied(readDraft());
    });

    var reset = $('#kitDemoFilterReset');
    if (reset) {
      reset.addEventListener('click', function () {
        resetDraft();
        commitApplied(readDraft());
      });
    }

    form.addEventListener('change', syncRangeValidity);
    form.addEventListener('input', syncRangeValidity);
    syncRangeValidity();
    renderApplied();
  }

  var VALUE_CONTROLS = 'input:not([type=hidden]):not([type=checkbox]):not([type=radio]), textarea, select';

  function controlHasFillValue(control) {
    if (control.type === 'file') {
      return !!(control.files && control.files.length);
    }
    if (control.type === 'date' || control.type === 'time' || control.type === 'datetime-local') {
      return String(control.value || '').trim() !== '';
    }
    return control.value !== '';
  }

  function fieldHasValue(field) {
    if (field.classList.contains('ds-field-float-always')) return true;
    var timeVal = field.querySelector('.ds-time-picker-value');
    if (timeVal && String(timeVal.value || '').trim() !== '') return true;
    var dateVal = field.querySelector('.ds-date-picker-value');
    if (dateVal && String(dateVal.value || '').trim() !== '') return true;
    var listbox = field.querySelector('[data-kit-listbox]');
    if (listbox) {
      var hidden = listbox.querySelector('.ds-listbox-hidden');
      if (hidden && hidden.value !== '') return true;
    }
    var controls = field.querySelectorAll(VALUE_CONTROLS);
    for (var i = 0; i < controls.length; i++) {
      if (controlHasFillValue(controls[i])) return true;
    }
    return false;
  }

  function syncFloatField(field) {
    if (!field.classList.contains('ds-field-float')) return;
    field.classList.toggle('is-filled', fieldHasValue(field));
    var fileInput = field.querySelector('input[type=file][data-kit-control]');
    if (fileInput) {
      var labelEl = field.querySelector('[data-file-label]');
      if (labelEl) {
        labelEl.textContent = fileInput.files && fileInput.files.length
          ? fileInput.files[0].name
          : 'Choose A File';
        labelEl.style.color = fileInput.files && fileInput.files.length ? 'var(--ink-800)' : '';
      }
    }
  }

  function syncListboxFloatState(root) {
    if (!root) return;
    var isMulti = root.classList.contains('ds-listbox-multi');
    var hidden = root.querySelector('.ds-listbox-hidden');
    if (!hidden) return;
    var filled = isMulti
      ? (hidden.value ? hidden.value.split(',').filter(Boolean).length > 0 : false)
      : hidden.value !== '';
    root.classList.toggle('is-filled', filled);
    var field = root.closest('.ds-field-float');
    if (field) syncFloatField(field);
  }

  function initFloatFields() {
    $all('.ds-field-float').forEach(function (field) {
      syncFloatField(field);
      field.addEventListener('focusin', function () {
        field.classList.add('is-focused');
      });
      field.addEventListener('focusout', function () {
        field.classList.remove('is-focused');
        syncFloatField(field);
      });
      field.addEventListener('input', function () {
        syncFloatField(field);
      });
      field.addEventListener('change', function () {
        syncFloatField(field);
      });
    });
  }

  function openNativePicker(input) {
    if (!input || input.disabled || input.readOnly) return;
    if (typeof input.showPicker !== 'function') return;
    try {
      input.showPicker();
    } catch (err) {
      /* NotAllowedError / InvalidStateError when picker already open or gesture missing */
    }
  }

  function timePad2(n) {
    return String(n).padStart(2, '0');
  }

  function timeFrom24(value) {
    var match = /^([01]\d|2[0-3]):([0-5]\d)$/.exec(value || '');
    if (!match) return null;
    var hour = Number(match[1]);
    return {
      h12: hour % 12 === 0 ? 12 : hour % 12,
      minute: Number(match[2]),
      period: hour < 12 ? 'AM' : 'PM'
    };
  }

  function timeTo24(h12, minute, period) {
    var hour = (h12 % 12) + (period === 'PM' ? 12 : 0);
    return timePad2(hour) + ':' + timePad2(minute);
  }

  function formatTime12(value) {
    var parts = timeFrom24(value);
    return parts ? timePad2(parts.h12) + ':' + timePad2(parts.minute) + ' ' + parts.period : '';
  }

  function parseTimeText(text) {
    var trimmed = String(text || '').trim().replace(/\./g, '');
    var match = /^(\d{1,2})(?::(\d{2}))?\s*(?:([ap])m?)?$/i.exec(trimmed);
    if (!match) return null;
    var hour = Number(match[1]);
    var minute = match[2] === undefined ? 0 : Number(match[2]);
    if (minute > 59) return null;
    if (match[3]) {
      if (hour < 1 || hour > 12) return null;
      return timeTo24(hour, minute, match[3].toLowerCase() === 'p' ? 'PM' : 'AM');
    }
    if (match[2] === undefined || hour > 23) return null;
    return timePad2(hour) + ':' + timePad2(minute);
  }

  function minuteOptions(step, current) {
    var safeStep = Math.min(Math.max(Math.floor(step) || 1, 1), 60);
    var minutes = [];
    var i;
    for (i = 0; i < 60; i += safeStep) minutes.push(i);
    if (current !== undefined && minutes.indexOf(current) === -1) minutes.push(current);
    minutes.sort(function (a, b) { return a - b; });
    return minutes;
  }

  function initTimePickers() {
    $all('[data-time-picker]').forEach(function (root) {
      if (root.getAttribute('data-time-picker-mounted') === '1') return;
      root.setAttribute('data-time-picker-mounted', '1');

      var hidden = root.querySelector('.ds-time-picker-value');
      var display = root.querySelector('.ds-input-time-display');
      var panel = root.querySelector('.ds-time-picker-panel');
      var btn = root.querySelector('.ds-time-picker-btn');
      var wrap = root.querySelector('.ds-input-adorn-wrap');
      if (!hidden || !display || !panel || !wrap) return;

      var minuteStep = parseInt(root.getAttribute('data-minute-step') || '5', 10);
      var hourList = panel.querySelector('[data-time-col="hour"] .ds-time-picker-list');
      var minuteList = panel.querySelector('[data-time-col="minute"] .ds-time-picker-list');
      var periodList = panel.querySelector('[data-time-col="period"] .ds-time-picker-list');
      if (!hourList || !minuteList || !periodList) return;

      var HOURS = [];
      var h;
      for (h = 1; h <= 12; h++) HOURS.push(h);
      var PERIODS = ['AM', 'PM'];
      var DEFAULT_PARTS = { h12: 12, minute: 0, period: 'AM' };
      var draft = null;

      function applyParts(next) {
        var base = timeFrom24(hidden.value) || DEFAULT_PARTS;
        var merged = {
          h12: next.h12 !== undefined ? next.h12 : base.h12,
          minute: next.minute !== undefined ? next.minute : base.minute,
          period: next.period !== undefined ? next.period : base.period
        };
        setValue24(timeTo24(merged.h12, merged.minute, merged.period));
      }

      function syncDisplayFromValue() {
        if (draft !== null) return;
        display.value = formatTime12(hidden.value);
      }

      function syncField() {
        var field = root.closest('.ds-field-float');
        if (field) syncFloatField(field);
      }

      function setValue24(next, silent) {
        var prev = hidden.value;
        hidden.value = next || '';
        syncDisplayFromValue();
        if (!silent && hidden.value !== prev) {
          hidden.dispatchEvent(new Event('change', { bubbles: true }));
        }
        syncField();
        refreshSelection();
      }

      function makeOption(list, label, valueKey, selected, onPick) {
        var opt = document.createElement('button');
        opt.type = 'button';
        opt.className = 'ds-time-picker-option';
        opt.setAttribute('role', 'option');
        opt.textContent = label;
        opt.setAttribute('data-value', String(valueKey));
        opt.setAttribute('aria-selected', selected ? 'true' : 'false');
        if (selected) opt.classList.add('is-selected');
        opt.addEventListener('mousedown', function (e) { e.preventDefault(); });
        opt.addEventListener('click', function () { onPick(valueKey); });
        list.appendChild(opt);
        return opt;
      }

      function refreshSelection() {
        var p = timeFrom24(hidden.value);
        var hasVal = !!hidden.value;
        var mins = minuteOptions(minuteStep, hasVal && p ? p.minute : undefined);
        hourList.innerHTML = '';
        minuteList.innerHTML = '';
        periodList.innerHTML = '';
        HOURS.forEach(function (hr) {
          makeOption(hourList, timePad2(hr), hr, hasVal && p && p.h12 === hr, function (v) {
            applyParts({ h12: v });
          });
        });
        mins.forEach(function (mn) {
          makeOption(minuteList, timePad2(mn), mn, hasVal && p && p.minute === mn, function (v) {
            applyParts({ minute: v });
          });
        });
        PERIODS.forEach(function (pd) {
          makeOption(periodList, pd, pd, hasVal && p && p.period === pd, function (v) {
            applyParts({ period: v });
          });
        });
      }

      function scrollSelectedIntoView() {
        $all('.ds-time-picker-list', panel).forEach(function (list) {
          var sel = list.querySelector('.is-selected');
          if (sel && typeof sel.scrollIntoView === 'function') {
            sel.scrollIntoView({ block: 'nearest' });
          }
        });
      }

      function bindScroll(col, dir) {
        var list = col.querySelector('.ds-time-picker-list');
        var scrollBtn = col.querySelector(dir > 0 ? '.ds-time-picker-scroll-down' : '.ds-time-picker-scroll-up');
        if (!list || !scrollBtn) return;
        scrollBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          list.scrollBy({ top: dir * 72, behavior: 'smooth' });
        });
      }

      $all('.ds-time-picker-col[data-time-col="hour"], .ds-time-picker-col[data-time-col="minute"]', panel).forEach(function (col) {
        bindScroll(col, -1);
        bindScroll(col, 1);
      });

      function closePanel() {
        panel.hidden = true;
        root.classList.remove('is-open');
        display.setAttribute('aria-expanded', 'false');
      }

      function openPanel() {
        if (root.closest('.ds-field.is-disabled') || hidden.disabled || display.disabled) return;
        commitDraft();
        refreshSelection();
        panel.hidden = false;
        root.classList.add('is-open');
        display.setAttribute('aria-expanded', 'true');
        scrollSelectedIntoView();
      }

      function togglePanel() {
        if (panel.hidden) openPanel();
        else closePanel();
      }

      function commitDraft() {
        if (draft === null) return;
        var text = draft.trim();
        draft = null;
        if (text === '') {
          setValue24('');
          return;
        }
        var parsed = parseTimeText(text);
        if (parsed !== null) setValue24(parsed);
        else syncDisplayFromValue();
      }

      display.addEventListener('input', function () {
        draft = display.value;
      });
      display.addEventListener('click', function () {
        openPanel();
      });
      display.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && draft !== null) {
          e.preventDefault();
          commitDraft();
        } else if (e.key === 'ArrowDown' && panel.hidden) {
          e.preventDefault();
          commitDraft();
          openPanel();
        } else if (e.key === 'Escape' && !panel.hidden) {
          e.preventDefault();
          closePanel();
        }
      });
      display.addEventListener('blur', function () {
        commitDraft();
      });

      if (btn) {
        btn.addEventListener('click', function () {
          if (panel.hidden) openPanel();
          else closePanel();
          display.focus();
        });
      }

      document.addEventListener('mousedown', function onDoc(e) {
        if (!root.contains(e.target)) closePanel();
      });

      refreshSelection();
      syncDisplayFromValue();
      syncField();
    });
  }

  function datePad2(n) {
    return String(n).padStart(2, '0');
  }

  function dateMake(y, m0, d) {
    var date = new Date(2000, 0, 1);
    date.setFullYear(y, m0, d);
    return date;
  }

  function dateToIso(y, m0, d) {
    var date = dateMake(y, m0, d);
    return String(date.getFullYear()).padStart(4, '0') + '-' + datePad2(date.getMonth() + 1) + '-' + datePad2(date.getDate());
  }

  function dateFromIso(iso) {
    var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
    if (!match) return null;
    var y = Number(match[1]);
    var m = Number(match[2]) - 1;
    var d = Number(match[3]);
    var dim = dateMake(y, m + 1, 0).getDate();
    if (m < 0 || m > 11 || d < 1 || d > dim) return null;
    return { y: y, m: m, d: d };
  }

  function dateTodayIso() {
    var now = new Date();
    return dateToIso(now.getFullYear(), now.getMonth(), now.getDate());
  }

  function formatDateDisplay(iso) {
    var p = dateFromIso(iso);
    return p ? datePad2(p.d) + '/' + datePad2(p.m + 1) + '/' + p.y : '';
  }

  function parseDateDisplay(text) {
    var match = /^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/.exec(String(text || '').trim());
    if (!match) return null;
    var d = Number(match[1]);
    var m = Number(match[2]) - 1;
    var y = Number(match[3]);
    var dim = dateMake(y, m + 1, 0).getDate();
    if (m < 0 || m > 11 || d < 1 || d > dim) return null;
    return dateToIso(y, m, d);
  }

  function dateMonthGrid(year, month0) {
    var lead = dateMake(year, month0, 1).getDay();
    var cells = [];
    var i;
    for (i = 0; i < 42; i++) {
      var date = dateMake(year, month0, i - lead + 1);
      cells.push({
        iso: dateToIso(year, month0, i - lead + 1),
        day: date.getDate(),
        inMonth: date.getMonth() === month0
      });
    }
    return cells;
  }

  function dateMonthLabel(year, month0) {
    return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(dateMake(year, month0, 1));
  }

  function dateMonthNames() {
    return Array.from({ length: 12 }, function (_, m) {
      return new Intl.DateTimeFormat('en-US', { month: 'short' }).format(dateMake(2024, m, 1));
    });
  }

  function dateWeekdayNames() {
    return Array.from({ length: 7 }, function (_, i) {
      return new Intl.DateTimeFormat('en-US', { weekday: 'narrow' }).format(dateMake(2023, 0, 1 + i));
    });
  }

  function dateAddMonthsIso(iso, delta) {
    var p = dateFromIso(iso);
    if (!p) return iso;
    var total = p.y * 12 + p.m + delta;
    var year = Math.floor(total / 12);
    var month = ((total % 12) + 12) % 12;
    var dim = dateMake(year, month + 1, 0).getDate();
    return dateToIso(year, month, Math.min(p.d, dim));
  }

  function initDatePickers() {
    $all('[data-date-picker]').forEach(function (root) {
      if (root.getAttribute('data-date-picker-mounted') === '1') return;
      root.setAttribute('data-date-picker-mounted', '1');

      var hidden = root.querySelector('.ds-date-picker-value');
      var display = root.querySelector('.ds-input-date-display');
      var panel = root.querySelector('.ds-date-picker-panel');
      var btn = root.querySelector('.ds-date-picker-btn');
      var wrap = root.querySelector('.ds-input-adorn-wrap');
      if (!hidden || !display || !panel || !wrap) return;

      var draft = null;
      var monthView = false;
      var focusedIso = hidden.value && dateFromIso(hidden.value) ? hidden.value : dateTodayIso();
      var weekdays = dateWeekdayNames();
      var months = dateMonthNames();

      function syncField() {
        var field = root.closest('.ds-field-float');
        if (field) syncFloatField(field);
      }

      function syncDisplayFromValue() {
        if (draft !== null) return;
        display.value = formatDateDisplay(hidden.value);
      }

      function setValueIso(next, silent) {
        var prev = hidden.value;
        hidden.value = next || '';
        if (next && dateFromIso(next)) focusedIso = next;
        syncDisplayFromValue();
        if (!silent && hidden.value !== prev) {
          hidden.dispatchEvent(new Event('change', { bubbles: true }));
        }
        syncField();
        if (!panel.hidden) renderPanel();
      }

      function commitDraft() {
        if (draft === null) return;
        var text = draft.trim();
        draft = null;
        if (text === '') {
          setValueIso('');
          return;
        }
        var parsed = parseDateDisplay(text);
        if (parsed !== null) setValueIso(parsed);
        else syncDisplayFromValue();
      }

      function closePanel() {
        panel.hidden = true;
        root.classList.remove('is-open');
        display.setAttribute('aria-expanded', 'false');
        monthView = false;
      }

      function openPanel() {
        if (root.closest('.ds-field.is-disabled') || hidden.disabled || display.disabled) return;
        commitDraft();
        focusedIso = hidden.value && dateFromIso(hidden.value) ? hidden.value : dateTodayIso();
        monthView = false;
        renderPanel();
        panel.hidden = false;
        root.classList.add('is-open');
        display.setAttribute('aria-expanded', 'true');
      }

      function renderPanel() {
        var focus = dateFromIso(focusedIso) || dateFromIso(dateTodayIso());
        var today = dateTodayIso();
        var selected = hidden.value;
        var y = focus.y;
        var m = focus.m;
        var html = '';
        html += '<div class="ds-date-picker-header">';
        html += '<button type="button" class="ds-date-picker-month-btn' + (monthView ? ' is-open' : '') + '" data-date-toggle-months aria-expanded="' + (monthView ? 'true' : 'false') + '">';
        html += (monthView ? String(y) : dateMonthLabel(y, m));
        html += ' <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>';
        html += '<div class="ds-date-picker-nav">';
        html += '<button type="button" class="ds-date-picker-nav-btn" data-date-nav="-1" aria-label="' + (monthView ? 'Previous year' : 'Previous month') + '"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>';
        html += '<button type="button" class="ds-date-picker-nav-btn" data-date-nav="1" aria-label="' + (monthView ? 'Next year' : 'Next month') + '"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>';
        html += '</div></div>';

        if (monthView) {
          html += '<div class="ds-date-picker-months">';
          months.forEach(function (name, month) {
            html += '<button type="button" class="ds-date-picker-month-option' + (month === m ? ' is-selected' : '') + '" data-date-month="' + month + '" aria-pressed="' + (month === m ? 'true' : 'false') + '">' + name + '</button>';
          });
          html += '</div>';
        } else {
          html += '<div role="grid" aria-label="' + dateMonthLabel(y, m) + '">';
          html += '<div class="ds-date-picker-weekdays" role="row">';
          weekdays.forEach(function (name) {
            html += '<span class="ds-date-picker-weekday" role="columnheader">' + name + '</span>';
          });
          html += '</div>';
          var cells = dateMonthGrid(y, m);
          var w;
          for (w = 0; w < 6; w++) {
            html += '<div class="ds-date-picker-week" role="row">';
            cells.slice(w * 7, w * 7 + 7).forEach(function (cell) {
              var classes = 'ds-date-picker-day';
              if (!cell.inMonth) classes += ' is-outside';
              if (cell.iso === selected) classes += ' is-selected';
              if (cell.iso === today) classes += ' is-today';
              html += '<button type="button" class="' + classes + '" role="gridcell" data-date-iso="' + cell.iso + '" aria-selected="' + (cell.iso === selected ? 'true' : 'false') + '"' + (cell.iso === today ? ' aria-current="date"' : '') + '>' + cell.day + '</button>';
            });
            html += '</div>';
          }
          html += '</div>';
        }
        panel.innerHTML = html;
      }

      panel.addEventListener('mousedown', function (e) {
        e.preventDefault();
      });

      panel.addEventListener('click', function (e) {
        var toggle = e.target.closest('[data-date-toggle-months]');
        if (toggle) {
          monthView = !monthView;
          renderPanel();
          return;
        }
        var nav = e.target.closest('[data-date-nav]');
        if (nav) {
          var delta = Number(nav.getAttribute('data-date-nav')) * (monthView ? 12 : 1);
          focusedIso = dateAddMonthsIso(focusedIso, delta);
          renderPanel();
          return;
        }
        var monthOpt = e.target.closest('[data-date-month]');
        if (monthOpt) {
          var month = Number(monthOpt.getAttribute('data-date-month'));
          var fp = dateFromIso(focusedIso) || dateFromIso(dateTodayIso());
          var dim = dateMake(fp.y, month + 1, 0).getDate();
          focusedIso = dateToIso(fp.y, month, Math.min(fp.d, dim));
          monthView = false;
          renderPanel();
          return;
        }
        var dayBtn = e.target.closest('[data-date-iso]');
        if (dayBtn) {
          var iso = dayBtn.getAttribute('data-date-iso');
          setValueIso(iso);
          closePanel();
          display.focus();
        }
      });

      display.addEventListener('input', function () {
        draft = display.value;
      });
      display.addEventListener('click', function () {
        openPanel();
      });
      display.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && draft !== null) {
          e.preventDefault();
          commitDraft();
        } else if (e.key === 'ArrowDown' && panel.hidden) {
          e.preventDefault();
          commitDraft();
          openPanel();
        } else if (e.key === 'Escape' && !panel.hidden) {
          e.preventDefault();
          closePanel();
        }
      });
      display.addEventListener('blur', function () {
        commitDraft();
      });

      if (btn) {
        btn.addEventListener('click', function () {
          if (panel.hidden) openPanel();
          else closePanel();
          display.focus();
        });
      }

      document.addEventListener('mousedown', function (e) {
        if (!root.contains(e.target)) closePanel();
      });

      syncDisplayFromValue();
      syncField();
    });
  }

  function initDateTimePickers() {
    $all('.ds-field-float').forEach(function (field) {
      if (field.querySelector('[data-time-picker], [data-date-picker]')) return;
      var input = field.querySelector('input[type="date"], input[type="time"], input[type="datetime-local"]');
      if (!input) return;
      var shell = input.closest('.ds-input-adorn-wrap') || field;

      function onShellActivate(e) {
        if (field.classList.contains('is-disabled') || input.disabled || input.readOnly) return;
        if (e.target.closest('.ds-error-text, .ds-input-adorn-btn, [data-password-toggle]')) return;
        openNativePicker(input);
      }

      shell.addEventListener('pointerdown', onShellActivate);
      var label = field.querySelector('label.ds-label-float[for="' + input.id + '"]');
      if (label) {
        label.addEventListener('click', function (e) {
          if (field.classList.contains('is-disabled') || input.disabled || input.readOnly) return;
          e.preventDefault();
          input.focus();
          openNativePicker(input);
        });
      }
    });
  }

  function initPasswordToggles() {
    $all('[data-password-toggle]').forEach(function (btn) {
      var wrap = btn.closest('.ds-input-adorn-wrap');
      if (!wrap) return;
      var input = wrap.querySelector('input');
      if (!input) return;
      btn.addEventListener('click', function () {
        if (input.disabled) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.title = show ? 'Hide password' : 'Show password';
        var icon = btn.querySelector('i');
        if (icon) {
          icon.className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        }
      });
    });
  }

  function initHintTooltips() {
    var EDGE_GAP = 8;
    $all('.ds-hint-tip-wrap').forEach(function (wrap) {
      var bubble = wrap.querySelector('.ds-hint-tip-bubble');
      if (!bubble) return;
      function keepInView() {
        bubble.style.transform = '';
        var rect = bubble.getBoundingClientRect();
        var viewport = document.documentElement.clientWidth;
        var shift = rect.right > viewport - EDGE_GAP
          ? viewport - EDGE_GAP - rect.right
          : rect.left < EDGE_GAP ? EDGE_GAP - rect.left : 0;
        if (shift) bubble.style.transform = 'translateX(' + Math.round(shift) + 'px)';
        bubble.classList.add('is-visible');
      }
      function hideBubble() {
        bubble.classList.remove('is-visible');
        bubble.style.transform = '';
      }
      wrap.addEventListener('pointerenter', keepInView);
      wrap.addEventListener('focusin', keepInView);
      wrap.addEventListener('pointerleave', hideBubble);
      wrap.addEventListener('focusout', function (e) {
        if (!wrap.contains(e.relatedTarget)) hideBubble();
      });
    });
  }

  function initFormModes() {
    var bars = $all('[data-form-mode]');
    var root = $('#kitFormDemo');
    if (!root || !bars.length) return;

    function setDisabled(ctrl, disabled) {
      if (disabled) ctrl.setAttribute('disabled', 'disabled');
      else ctrl.removeAttribute('disabled');
    }

    function applyMode(mode) {
      bars.forEach(function (b) {
        b.classList.toggle('is-mode-active', b.getAttribute('data-form-mode') === mode);
        if (b.getAttribute('data-form-mode') === mode) {
          b.classList.add('ds-btn-primary');
          b.classList.remove('ds-btn-outline');
        } else {
          b.classList.remove('ds-btn-primary');
          b.classList.add('ds-btn-outline');
        }
      });
      $all('[data-field]', root).forEach(function (field) {
        field.classList.toggle('is-error', mode === 'error');
        field.classList.toggle('is-disabled', mode === 'disabled');
        var err = field.querySelector('.ds-error-text');
        if (err) err.hidden = mode !== 'error';
        $all('[data-kit-control]', field).forEach(function (ctrl) {
          setDisabled(ctrl, mode === 'disabled');
        });
        $all('[data-password-toggle]', field).forEach(function (btn) {
          setDisabled(btn, mode === 'disabled');
        });
        var lb = field.querySelector('[data-kit-listbox]');
        if (lb) {
          lb.classList.toggle('is-disabled', mode === 'disabled');
          $all('.ds-listbox-trigger, .ds-listbox-multi-input, .ds-listbox-chevron, .ds-listbox-clear', lb).forEach(function (el) {
            setDisabled(el, mode === 'disabled');
          });
        }
        var tp = field.querySelector('[data-time-picker]');
        if (tp) {
          $all('.ds-input-time-display, .ds-time-picker-btn', tp).forEach(function (el) {
            setDisabled(el, mode === 'disabled');
          });
        }
        var dp = field.querySelector('[data-date-picker]');
        if (dp) {
          $all('.ds-input-date-display, .ds-date-picker-btn', dp).forEach(function (el) {
            setDisabled(el, mode === 'disabled');
          });
        }
      });
      $all('.ds-check-row [data-kit-control]', root).forEach(function (ctrl) {
        setDisabled(ctrl, mode === 'disabled');
      });
    }

    bars.forEach(function (b) {
      b.addEventListener('click', function () {
        applyMode(b.getAttribute('data-form-mode'));
      });
    });
    applyMode('normal');
  }

  /* ---- Table + pagination (Rainstream DataTable / TableSection parity) ---- */
  var PREVIEW_STATUSES = ['booked', 'visited', 'cancelled', 'no-appointment', 'pending', 'missed'];
  var PREVIEW_CHANNELS = ['voice', 'whatsapp', 'ui', 'campaign'];
  var CUSTOMER_NAMES = [
    'Aarav Patel', 'Diya Shah', 'Vivaan Mehta', 'Ananya Desai', 'Kabir Joshi',
    'Ishita Trivedi', 'Reyansh Bhatt', 'Saanvi Pandya', 'Arjun Parmar', 'Myra Rana',
    'Vihaan Chauhan', 'Kiara Solanki', 'Aditya Vyas', 'Anika Thakkar', 'Rudra Dave',
    'Pari Modi', 'Krish Amin', 'Riya Gandhi', 'Dhruv Raval', 'Navya Kapadia',
    'Yash Bhavsar', 'Tara Mistry', 'Om Sheth', 'Zara Dalal', 'Neel Contractor'
  ];
  var CUSTOMER_CATEGORIES = ['VIP', 'New', 'Follow-up', 'Inactive', 'Diabetic'];
  var BASE_DATE_MS = Date.UTC(2026, 9, 8, 10, 0);
  var DAY_MS = 86400000;

  var ALL_ROWS = CUSTOMER_NAMES.map(function (name, i) {
    return {
      id: 'cust-' + String(i + 1).padStart(3, '0'),
      name: name,
      phone: '+91 98' + String(25000000 + i * 137911).slice(0, 8),
      email: name.toLowerCase().replace(/\s+/g, '.') + '@example.com',
      gender: i % 2 === 0 ? 'male' : 'female',
      age: 18 + ((i * 7) % 60),
      category: CUSTOMER_CATEGORIES[i % CUSTOMER_CATEGORIES.length],
      last_visit: new Date(BASE_DATE_MS - ((i * 3) % 40) * DAY_MS).toISOString().slice(0, 10),
      status: PREVIEW_STATUSES[i % PREVIEW_STATUSES.length],
      channel: PREVIEW_CHANNELS[i % PREVIEW_CHANNELS.length],
      calls: (i * 5) % 23
    };
  });

  var STATUS_DISPLAY = {
    booked: 'Booked',
    visited: 'Visited',
    cancelled: 'Cancelled',
    'no-appointment': 'No Appointment',
    pending: 'Pending',
    missed: 'Missed'
  };

  var tableState = {
    mode: 'data',
    page: 0,
    pageSize: 10,
    tab: 'all',
    search: '',
    sort: null,
    selected: {},
    expanded: {},
    rows: ALL_ROWS.slice()
  };

  function tablePageSize() {
    return tableState.pageSize || 10;
  }

  function nameInitials(name) {
    var parts = (name || '').trim().split(/\s+/).filter(Boolean);
    if (!parts.length) return 'A';
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
  }

  function fmtDateDisplay(iso) {
    if (!iso) return '—';
    var parts = String(iso).slice(0, 10).split('-');
    if (parts.length !== 3) return iso;
    return parts[2] + '/' + parts[1] + '/' + parts[0];
  }

  function statusLabel(status) {
    return STATUS_DISPLAY[status] || status;
  }

  function statusBadgeClass(status) {
    return 'ds-badge ds-badge-lg ds-status-' + status;
  }

  function lucideUsersSm() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
  }

  function lucideAlertSm() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
  }

  function syncTableTabCounts() {
    var tabs = $('#kitTableTabs');
    if (!tabs) return;
    $all('[data-table-tab-count]', tabs).forEach(function (el) {
      var key = el.getAttribute('data-table-tab-count');
      var n = key === 'all'
        ? ALL_ROWS.length
        : ALL_ROWS.filter(function (r) { return r.status === key; }).length;
      el.textContent = String(n);
    });
  }

  /** Matches Rainstream PageNav `pageWindow` (0-based page index). */
  function pageWindow(page, totalPages) {
    if (totalPages <= 7) {
      var all = [];
      for (var i = 0; i < totalPages; i++) all.push(i);
      return all;
    }
    var last = totalPages - 1;
    var start = Math.min(Math.max(1, page - 1), last - 3);
    var end = Math.max(Math.min(last - 1, page + 1), 3);
    var pages = [0];
    if (start > 1) pages.push(null);
    for (var p = start; p <= end; p++) pages.push(p);
    if (end < last - 1) pages.push(null);
    pages.push(last);
    return pages;
  }

  function rowActionsHtml(row) {
    return '<div class="ds-table-actions">' +
      '<button type="button" class="ds-icon-btn ds-icon-btn-sm ds-icon-btn-info" title="View" aria-label="View ' + row.name + '">' +
        '<span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-eye"></i></span></button>' +
      '<button type="button" class="ds-icon-btn ds-icon-btn-sm ds-icon-btn-success" title="Edit" aria-label="Edit ' + row.name + '">' +
        '<span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-pen"></i></span></button>' +
      '<button type="button" class="ds-icon-btn ds-icon-btn-sm ds-icon-btn-danger" title="Delete" aria-label="Delete ' + row.name + '">' +
        '<span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-trash"></i></span></button>' +
      '<div class="ds-action-menu" data-action-menu>' +
        '<button type="button" class="ds-icon-btn ds-icon-btn-sm ds-icon-btn-neutral ds-action-menu-trigger" title="More actions" aria-label="More actions for ' + row.name + '" aria-haspopup="menu" aria-expanded="false">' +
          '<span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-ellipsis-vertical"></i></span></button>' +
        '<div class="ds-action-menu-panel" role="menu" aria-label="More actions" hidden>' +
          '<button type="button" class="ds-action-menu-item" role="menuitem">' +
            '<span class="ds-action-menu-icon ds-icon-btn-neutral"><i class="fa-solid fa-phone"></i></span>Call</button>' +
          '<button type="button" class="ds-action-menu-item" role="menuitem">' +
            '<span class="ds-action-menu-icon ds-icon-btn-neutral"><i class="fa-solid fa-copy"></i></span>Duplicate</button>' +
          '<button type="button" class="ds-action-menu-item" role="menuitem">' +
            '<span class="ds-action-menu-icon ds-icon-btn-warning"><i class="fa-solid fa-box-archive"></i></span>Archive</button>' +
        '</div></div></div>';
  }

  function channelLabel(ch) {
    if (ch === 'voice') return 'Voice';
    if (ch === 'whatsapp') return 'WhatsApp';
    if (ch === 'ui') return 'UI';
    if (ch === 'campaign') return 'Campaign';
    return ch || '—';
  }

  function expandedDetailsHtml(row) {
    return '<div class="ds-table-expand-panel">' +
      '<dl class="ds-table-expand-grid">' +
        '<div><dt>Email</dt><dd>' + row.email + '</dd></div>' +
        '<div><dt>Gender</dt><dd>' + (row.gender === 'male' ? 'Male' : 'Female') + '</dd></div>' +
        '<div><dt>Age</dt><dd>' + row.age + '</dd></div>' +
        '<div><dt>Customer ID</dt><dd>' + row.id + '</dd></div>' +
        '<div><dt>Last Visit</dt><dd>' + fmtDateDisplay(row.last_visit) + '</dd></div>' +
        '<div><dt>Calls</dt><dd>' + row.calls + '</dd></div>' +
        '<div><dt>Channel</dt><dd><span class="ds-badge ds-badge-lg ds-channel-' + row.channel + '">' + channelLabel(row.channel) + '</span></dd></div>' +
      '</dl></div>';
  }

  function selectedIds() {
    return Object.keys(tableState.selected).filter(function (id) { return tableState.selected[id]; });
  }

  function syncBulkBar() {
    var bar = $('#kitTableBulk');
    var countEl = $('#kitTableBulkCount');
    var ids = selectedIds();
    if (!bar) return;
    if (ids.length === 0) {
      bar.hidden = true;
      return;
    }
    bar.hidden = false;
    if (countEl) countEl.textContent = ids.length + ' Selected';
  }

  function syncTableSelectAll(slice) {
    var master = $('#kitTableSelectAll');
    if (!master) return;
    var ids = slice.map(function (r) { return r.id; });
    var selectedHere = ids.filter(function (id) { return tableState.selected[id]; }).length;
    master.checked = ids.length > 0 && selectedHere === ids.length;
    master.indeterminate = selectedHere > 0 && selectedHere < ids.length;
    master.disabled = tableState.mode === 'loading' || ids.length === 0;
  }

  function syncSortHeaders() {
    $all('.ds-table-sort').forEach(function (btn) {
      var key = btn.getAttribute('data-sort-key');
      var active = tableState.sort && tableState.sort.key === key;
      var dir = active ? tableState.sort.dir : null;
      btn.setAttribute('aria-sort', dir === 'asc' ? 'ascending' : dir === 'desc' ? 'descending' : 'none');
      btn.classList.toggle('is-active', !!active);
      btn.classList.toggle('is-desc', dir === 'desc');
    });
  }

  function skeletonRowsHtml(colSpan) {
    var rows = '';
    for (var s = 0; s < 5; s++) {
      rows += '<tr class="ds-skel-table-row" data-testid="skeleton-row">' +
        '<td><div class="ds-skel" style="width:16px;height:16px;border-radius:4px"></div></td>' +
        '<td><div class="ds-skel" style="width:16px;height:16px;border-radius:4px"></div></td>' +
        '<td><div class="ds-skel" style="width:20px;height:14px"></div></td>' +
        '<td><div class="ds-skel-name"><div class="ds-skel ds-skel-avatar"></div><div class="ds-skel" style="width:7rem;height:14px"></div></div></td>' +
        '<td><div class="ds-skel" style="width:6rem;height:14px;max-width:10rem"></div></td>' +
        '<td><div class="ds-skel ds-skel-chip"></div></td>' +
        '<td><div class="ds-skel" style="width:5rem;height:14px;max-width:10rem"></div></td>' +
        '<td><div class="ds-skel ds-skel-chip"></div></td>' +
        '<td><div class="ds-skel-actions">' +
          '<div class="ds-skel ds-skel-avatar" style="width:32px;height:32px"></div>' +
          '<div class="ds-skel ds-skel-avatar" style="width:32px;height:32px"></div>' +
          '<div class="ds-skel ds-skel-avatar" style="width:32px;height:32px"></div>' +
        '</div></td></tr>';
    }
    return rows;
  }

  function renderTable() {
    var tbody = $('#kitEnquiryTbody');
    var meta = $('#kitPaginationMeta');
    var btns = $('#kitPageBtns');
    var bar = $('#kitPaginationBar');
    var colSpan = 9;
    if (!tbody) return;

    syncTableTabCounts();
    syncSortHeaders();
    syncBulkBar();

    if (tableState.mode === 'loading') {
      tbody.innerHTML = skeletonRowsHtml(colSpan);
      if (bar) bar.style.display = 'none';
      syncTableSelectAll([]);
      return;
    }

    if (tableState.mode === 'error') {
      tbody.innerHTML = '<tr><td colspan="' + colSpan + '"><div class="ds-table-error" role="alert">' +
        '<span class="ds-table-error-icon" aria-hidden="true">' + lucideAlertSm() + '</span>' +
        '<p class="ds-table-error-msg">Couldn\'t Load Customers</p>' +
        '<button type="button" class="ds-btn ds-btn-outline ds-btn-sm" id="kitTableRetry">Retry</button>' +
        '</div></td></tr>';
      if (bar) bar.style.display = 'none';
      var retry = $('#kitTableRetry');
      if (retry) retry.addEventListener('click', function () { setTableMode('data'); });
      syncTableSelectAll([]);
      return;
    }

    if (tableState.mode === 'empty' || tableState.rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="' + colSpan + '"><div class="ds-empty ds-empty-sm">' +
        '<div class="ds-empty-icon">' + lucideUsersSm() + '</div>' +
        '<h3>No Customers Found</h3>' +
        '<p>Try a different search or add a new customer.</p>' +
        '<button type="button" class="ds-btn ds-btn-primary ds-btn-lg" id="kitTableAddCustomer">' +
          '<i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add Customer</button>' +
        '</div></td></tr>';
      if (meta) meta.textContent = 'Showing 0 to 0 of 0 entries';
      if (btns) btns.innerHTML = '';
      if (bar) bar.style.display = 'none';
      syncTableSelectAll([]);
      return;
    }

    if (bar) bar.style.display = '';
    var total = tableState.rows.length;
    var pageSize = tablePageSize();
    var totalPages = Math.max(1, Math.ceil(total / pageSize));
    if (tableState.page >= totalPages) tableState.page = totalPages - 1;
    var start = tableState.page * pageSize;
    var slice = tableState.rows.slice(start, start + pageSize);
    var from = start + 1;
    var to = start + slice.length;

    tbody.innerHTML = slice.map(function (r, i) {
      var checked = tableState.selected[r.id] ? ' checked' : '';
      var rowSel = tableState.selected[r.id] ? ' is-selected' : '';
      var isOpen = !!tableState.expanded[r.id];
      var expandCls = isOpen ? ' is-expanded' : '';
      var sr = start + i + 1;
      var main = '<tr class="' + (rowSel + expandCls).trim() + '" data-row-id="' + r.id + '">' +
        '<td class="ds-table-td-check"><input type="checkbox" class="ds-table-check" data-row-check="' + r.id + '" aria-label="Select ' + r.name + '"' + checked + '></td>' +
        '<td class="ds-table-td-expand">' +
          '<button type="button" class="ds-table-expand-btn' + (isOpen ? ' is-open' : '') + '" data-row-expand="' + r.id + '" aria-expanded="' + (isOpen ? 'true' : 'false') + '" aria-label="Expand Row">' +
            '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button></td>' +
        '<td class="ds-table-td-sr">' + sr + '</td>' +
        '<td><div class="ds-table-name-cell">' +
          '<span class="ds-avatar ds-avatar-md" aria-hidden="true">' + nameInitials(r.name) + '</span>' +
          '<span class="ds-table-name-stack">' +
            '<span class="ds-cell-primary">' + r.name + '</span>' +
            '<span class="ds-cell-secondary">' + r.email + '</span>' +
          '</span></div></td>' +
        '<td><span class="ds-cell-phone" dir="ltr">' + r.phone + '</span></td>' +
        '<td><span class="ds-pill">' + r.category + '</span></td>' +
        '<td><span class="ds-cell-nowrap">' + fmtDateDisplay(r.last_visit) + '</span></td>' +
        '<td><span class="' + statusBadgeClass(r.status) + '">' + statusLabel(r.status) + '</span></td>' +
        '<td>' + rowActionsHtml(r) + '</td></tr>';
      if (!isOpen) return main;
      return main + '<tr class="ds-table-expand-row" data-expanded-for="' + r.id + '">' +
        '<td colspan="' + colSpan + '">' + expandedDetailsHtml(r) + '</td></tr>';
    }).join('');

    if (meta) meta.textContent = 'Showing ' + from + ' to ' + to + ' of ' + total + ' entries';

    $all('[data-row-check]', tbody).forEach(function (cb) {
      cb.addEventListener('change', function () {
        var id = cb.getAttribute('data-row-check');
        if (cb.checked) tableState.selected[id] = true;
        else delete tableState.selected[id];
        var tr = cb.closest('tr');
        if (tr) tr.classList.toggle('is-selected', cb.checked);
        syncTableSelectAll(slice);
        syncBulkBar();
      });
    });
    $all('[data-row-expand]', tbody).forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var id = btn.getAttribute('data-row-expand');
        if (tableState.expanded[id]) delete tableState.expanded[id];
        else tableState.expanded[id] = true;
        renderTable();
      });
    });
    syncTableSelectAll(slice);
    mountActionMenus(tbody);

    if (btns) {
      var win = pageWindow(tableState.page, totalPages);
      var html = '<button type="button" class="ds-page-btn" data-page-prev aria-label="Previous page"' +
        (tableState.page === 0 ? ' disabled' : '') + '><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>';
      win.forEach(function (p) {
        if (p === null) {
          html += '<span class="ds-page-ellipsis" aria-hidden="true">…</span>';
        } else {
          html += '<button type="button" class="ds-page-btn' + (p === tableState.page ? ' is-active' : '') +
            '" data-page="' + p + '" aria-label="Page ' + (p + 1) + '"' +
            (p === tableState.page ? ' aria-current="page"' : '') + '>' + (p + 1) + '</button>';
        }
      });
      html += '<button type="button" class="ds-page-btn" data-page-next aria-label="Next page"' +
        (tableState.page >= totalPages - 1 ? ' disabled' : '') + '><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>';
      btns.innerHTML = html;

      var prev = btns.querySelector('[data-page-prev]');
      var next = btns.querySelector('[data-page-next]');
      if (prev) prev.addEventListener('click', function () {
        tableState.page = Math.max(0, tableState.page - 1);
        renderTable();
      });
      if (next) next.addEventListener('click', function () {
        tableState.page = Math.min(totalPages - 1, tableState.page + 1);
        renderTable();
      });
      $all('[data-page]', btns).forEach(function (b) {
        b.addEventListener('click', function () {
          tableState.page = parseInt(b.getAttribute('data-page'), 10);
          renderTable();
        });
      });
    }
  }

  function compareRows(a, b, key, dir) {
    var av = a[key];
    var bv = b[key];
    if (av == null) av = '';
    if (bv == null) bv = '';
    var cmp = String(av).localeCompare(String(bv), undefined, { numeric: true, sensitivity: 'base' });
    return dir === 'desc' ? -cmp : cmp;
  }

  function applyFilters() {
    var q = (tableState.search || '').toLowerCase().trim();
    var filtered = ALL_ROWS.filter(function (r) {
      var matchQ = !q ||
        r.name.toLowerCase().indexOf(q) !== -1 ||
        r.email.toLowerCase().indexOf(q) !== -1 ||
        r.phone.toLowerCase().indexOf(q) !== -1;
      var matchTab = tableState.tab === 'all' || r.status === tableState.tab;
      return matchQ && matchTab;
    });
    if (tableState.sort && tableState.sort.key) {
      var key = tableState.sort.key;
      var dir = tableState.sort.dir;
      filtered = filtered.slice().sort(function (a, b) { return compareRows(a, b, key, dir); });
    }
    tableState.rows = filtered;
    tableState.page = 0;
    if (tableState.mode === 'empty' || tableState.mode === 'loading' || tableState.mode === 'error') {
      /* keep demo mode */
    } else {
      tableState.mode = 'data';
    }
    renderTable();
  }

  function setTableMode(mode) {
    tableState.mode = mode;
    var root = $('#kitTableMode');
    if (root) {
      $all('[data-table-mode]', root).forEach(function (btn) {
        var on = btn.getAttribute('data-table-mode') === mode;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-checked', on ? 'true' : 'false');
      });
    }
    if (mode === 'data') applyFilters();
    else renderTable();
  }

  function initTableTabs() {
    var root = $('#kitTableTabs');
    if (!root) return;
    $all('.ds-tab', root).forEach(function (tab) {
      tab.addEventListener('click', function () {
        $all('.ds-tab', root).forEach(function (t) {
          var on = t === tab;
          t.classList.toggle('is-active', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        tableState.tab = tab.getAttribute('data-table-tab') || 'all';
        if (tableState.mode !== 'loading' && tableState.mode !== 'error') {
          tableState.mode = tableState.mode === 'empty' ? 'empty' : 'data';
        }
        applyFilters();
      });
    });
  }

  function bindTablePageSize() {
    var hidden = $('#kitPageSizeHidden');
    if (!hidden) return;
    hidden.addEventListener('change', function () {
      var n = parseInt(hidden.value, 10);
      if (!n || n === tableState.pageSize) return;
      tableState.pageSize = n;
      tableState.page = 0;
      renderTable();
    });
  }

  function nextSort(key) {
    if (!tableState.sort || tableState.sort.key !== key) return { key: key, dir: 'asc' };
    if (tableState.sort.dir === 'asc') return { key: key, dir: 'desc' };
    return null;
  }

  function initTable() {
    if (!$('#kitEnquiryTbody')) return;
    initTableTabs();
    bindTablePageSize();
    syncTableTabCounts();

    var modeRoot = $('#kitTableMode');
    if (modeRoot) {
      $all('[data-table-mode]', modeRoot).forEach(function (btn) {
        btn.addEventListener('click', function () {
          setTableMode(btn.getAttribute('data-table-mode') || 'data');
        });
      });
    }

    var search = $('#kitTableSearch');
    var searchTimer = null;
    if (search) {
      search.addEventListener('input', function () {
        var val = search.value;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
          tableState.search = val;
          if (tableState.mode === 'empty') {
            /* empty demo ignores filter results */
            renderTable();
            return;
          }
          if (tableState.mode !== 'loading' && tableState.mode !== 'error') tableState.mode = 'data';
          applyFilters();
        }, 300);
      });
    }

    $all('.ds-table-sort').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-sort-key');
        tableState.sort = nextSort(key);
        if (tableState.mode !== 'loading' && tableState.mode !== 'error' && tableState.mode !== 'empty') {
          applyFilters();
        } else {
          syncSortHeaders();
        }
      });
    });

    var selectAll = $('#kitTableSelectAll');
    if (selectAll) {
      selectAll.addEventListener('change', function () {
        var pageSize = tablePageSize();
        var start = tableState.page * pageSize;
        var slice = tableState.rows.slice(start, start + pageSize);
        slice.forEach(function (r) {
          if (selectAll.checked) tableState.selected[r.id] = true;
          else delete tableState.selected[r.id];
        });
        renderTable();
      });
    }

    var bulkClear = $('#kitTableBulkClear');
    if (bulkClear) bulkClear.addEventListener('click', function () {
      tableState.selected = {};
      renderTable();
    });
    var bulkArchive = $('#kitTableBulkArchive');
    if (bulkArchive) bulkArchive.addEventListener('click', function () {
      showToast('success', 'Archive: ' + selectedIds().length + ' Customers');
    });
    var bulkDelete = $('#kitTableBulkDelete');
    if (bulkDelete) bulkDelete.addEventListener('click', function () {
      showToast('success', 'Delete: ' + selectedIds().length + ' Customers');
    });

    applyFilters();
  }
  var STATUS_LABELS = {
    booked: 'Booked',
    confirmed: 'Confirmed',
    rescheduled: 'Rescheduled',
    visited: 'Visited',
    completed: 'Completed',
    active: 'Active',
    pending: 'Pending',
    missed: 'Missed',
    escalated: 'Escalated',
    cancelled: 'Cancelled',
    discontinued: 'Discontinued',
    failed: 'Failed',
    in_progress: 'In Progress',
    no_show: 'No Show',
    'no-appointment': 'No Appointment',
    unknown: 'Unknown'
  };

  function statusSlugClass(prefix, slug) {
    return prefix + slug;
  }

  /* Lucide X / ChevronDown paths — match DS Select adornments (stroke 2, ink-500). */
  function listboxClearIconSvg() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
  }

  function listboxChevronIconSvg() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
  }

  function ensureListboxAdornmentIcons(root) {
    var clearBtn = root.querySelector('.ds-listbox-clear');
    var chevron = root.querySelector('.ds-listbox-chevron');
    if (clearBtn) clearBtn.innerHTML = listboxClearIconSvg();
    if (chevron) chevron.innerHTML = listboxChevronIconSvg();
  }

  function initKitListboxes() {
    $all('[data-kit-listbox]').forEach(function (root) {
      if (root.getAttribute('data-kit-listbox-mounted') === '1') return;
      root.setAttribute('data-kit-listbox-mounted', '1');

      var isMulti = root.classList.contains('ds-listbox-multi');
      var isCombobox = root.classList.contains('ds-listbox-combobox');
      var searchable = root.getAttribute('data-searchable') === 'true' || isCombobox || isMulti;
      var hidden = root.querySelector('.ds-listbox-hidden');
      var panel = root.querySelector('.ds-listbox-panel');
      var trigger = root.querySelector('.ds-listbox-trigger');
      var multiInput = root.querySelector('.ds-listbox-multi-input');
      var chevron = root.querySelector('.ds-listbox-chevron');
      var clearBtn = root.querySelector('.ds-listbox-clear');
      var chipHost = root.querySelector('.ds-listbox-chips');
      var multiShell = root.querySelector('.ds-listbox-multi-shell');
      if (!hidden || !panel || (!trigger && !multiInput)) return;

      ensureListboxAdornmentIcons(root);
      clearBtn = root.querySelector('.ds-listbox-clear');
      chevron = root.querySelector('.ds-listbox-chevron');

      var options = $all('.ds-listbox-option', panel).map(function (btn) {
        var label = btn.textContent.trim();
        if (!btn.querySelector('.ds-listbox-option-check') && isMulti) {
          var check = document.createElement('i');
          check.className = 'fa-solid fa-check ds-listbox-option-check';
          check.setAttribute('aria-hidden', 'true');
          btn.appendChild(check);
        }
        return {
          el: btn,
          value: btn.getAttribute('data-value') || '',
          label: label
        };
      });

      var value = isMulti ? (hidden.value ? hidden.value.split(',').filter(Boolean) : []) : hidden.value;
      var query = '';
      var activeIndex = -1;
      var comboboxSelection = null;
      var suppressOpenOnFocus = false;

      if (isCombobox && value) {
        comboboxSelection = options.find(function (o) { return o.value === value; }) || null;
      }

      function optionLabel(opt) {
        return opt.label || opt.el.textContent.trim();
      }

      function syncClearBtn() {
        if (!clearBtn) return;
        /* DS: × only while a value is selected — empty/placeholder = chevron only.
           Combobox: selectedLabel (not typed query). Multi: one or more chips. */
        var showClear;
        if (isMulti) {
          showClear = value.length > 0;
        } else if (isCombobox) {
          showClear = !!comboboxSelection;
        } else {
          showClear = value !== '';
        }
        clearBtn.hidden = !showClear;
        root.classList.toggle('has-clear', showClear);
      }

      function setHidden(next) {
        var prevRaw = hidden.value;
        if (isMulti) {
          value = next.slice();
          hidden.value = value.join(',');
          root.classList.toggle('is-filled', value.length > 0);
          if (multiShell) {
            if (value.length) multiShell.setAttribute('data-filled', '');
            else multiShell.removeAttribute('data-filled');
          }
        } else {
          value = next;
          hidden.value = value;
          root.classList.toggle('is-filled', value !== '');
        }
        if (hidden.value !== prevRaw) {
          hidden.dispatchEvent(new Event('change', { bubbles: true }));
        }
        syncClearBtn();
        var field = root.closest('.ds-field-float');
        if (field) syncFloatField(field);
      }

      function syncOptions() {
        var q = query.trim().toLowerCase();
        options.forEach(function (opt) {
          var match = !q || optionLabel(opt).toLowerCase().indexOf(q) !== -1;
          opt.el.hidden = !match;
          var selected = isMulti ? value.indexOf(opt.value) !== -1 : value === opt.value;
          opt.el.classList.toggle('is-selected', selected);
          opt.el.setAttribute('aria-selected', selected ? 'true' : 'false');
        });
        var visible = options.filter(function (o) { return !o.el.hidden; });
        var empty = panel.querySelector('.ds-listbox-empty');
        if (!visible.length && q) {
          if (!empty) {
            empty = document.createElement('div');
            empty.className = 'ds-listbox-empty';
            empty.textContent = 'No Matches';
            panel.appendChild(empty);
          }
          empty.hidden = false;
        } else if (empty) {
          empty.hidden = true;
        }
        return visible;
      }

      function renderChips() {
        if (!chipHost) return;
        chipHost.innerHTML = '';
        value.forEach(function (v) {
          var opt = options.find(function (o) { return o.value === v; });
          if (!opt) return;
          var chip = document.createElement('span');
          chip.className = 'ds-listbox-chip';
          chip.appendChild(document.createTextNode(optionLabel(opt)));
          var rm = document.createElement('button');
          rm.type = 'button';
          rm.className = 'ds-listbox-chip-remove';
          rm.setAttribute('aria-label', 'Remove ' + optionLabel(opt));
          rm.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
          rm.addEventListener('click', function (e) {
            e.stopPropagation();
            setHidden(value.filter(function (x) { return x !== v; }));
            renderChips();
            syncOptions();
          });
          chip.appendChild(rm);
          chipHost.appendChild(chip);
        });
      }

      function syncSingleDisplay() {
        if (!trigger || isMulti) return;
        var display = trigger.querySelector('.ds-listbox-display');
        if (!display) return;
        if (isCombobox && comboboxSelection) {
          display.textContent = comboboxSelection.label;
        } else {
          var opt = options.find(function (o) { return o.value === value; });
          display.textContent = opt ? optionLabel(opt) : '';
        }
      }

      function syncComboboxInput() {
        if (!isCombobox || !trigger) return;
        if (comboboxSelection) {
          trigger.value = comboboxSelection.label;
          trigger.readOnly = true;
        } else {
          trigger.readOnly = false;
          trigger.value = query;
        }
        syncClearBtn();
      }

      function close() {
        panel.hidden = true;
        root.classList.remove('is-open');
        if (trigger && trigger.setAttribute) trigger.setAttribute('aria-expanded', 'false');
        if (multiInput) multiInput.setAttribute('aria-expanded', 'false');
        activeIndex = -1;
        options.forEach(function (o) { o.el.classList.remove('is-active'); });
      }

      function open() {
        if (root.classList.contains('is-disabled') || hidden.disabled) return;
        if (suppressOpenOnFocus) return;
        panel.hidden = false;
        root.classList.add('is-open');
        if (trigger && trigger.setAttribute) trigger.setAttribute('aria-expanded', 'true');
        if (multiInput) multiInput.setAttribute('aria-expanded', 'true');
        var visible = syncOptions();
        /* Highlight the selected option on open (DS Select / Combobox). */
        if (!isMulti && value) {
          var selectedIdx = visible.findIndex(function (o) { return o.value === value; });
          if (selectedIdx >= 0) {
            activeIndex = selectedIdx;
            visible.forEach(function (o, i) { o.el.classList.toggle('is-active', i === activeIndex); });
            visible[activeIndex].el.scrollIntoView({ block: 'nearest' });
          }
        }
      }

      function toggle() {
        if (panel.hidden) open();
        else close();
      }

      function pickOption(opt) {
        if (isMulti) {
          var next = value.indexOf(opt.value) !== -1
            ? value.filter(function (x) { return x !== opt.value; })
            : value.concat([opt.value]);
          setHidden(next);
          renderChips();
          syncOptions();
          query = '';
          if (multiInput) multiInput.value = '';
        } else if (isCombobox) {
          comboboxSelection = opt;
          query = '';
          setHidden(opt.value);
          syncComboboxInput();
          syncSingleDisplay();
          close();
        } else {
          setHidden(opt.value);
          syncSingleDisplay();
          close();
          if (trigger && trigger.focus) trigger.focus();
        }
      }

      function moveActive(delta, visible) {
        if (!visible.length) return;
        activeIndex = Math.max(0, Math.min(visible.length - 1, activeIndex + delta));
        visible.forEach(function (o, i) {
          o.el.classList.toggle('is-active', i === activeIndex);
        });
        visible[activeIndex].el.scrollIntoView({ block: 'nearest' });
      }

      function bindKeys(el) {
        el.addEventListener('keydown', function (e) {
          var visible = syncOptions();
          if (e.key === 'Escape') {
            e.preventDefault();
            close();
            return;
          }
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (panel.hidden) open();
            moveActive(1, visible);
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (panel.hidden) open();
            moveActive(-1, visible);
          } else if (e.key === 'Enter' && !panel.hidden && activeIndex >= 0) {
            e.preventDefault();
            pickOption(visible[activeIndex]);
          }
        });
      }

      options.forEach(function (opt) {
        opt.el.addEventListener('mousedown', function (e) { e.preventDefault(); });
        opt.el.addEventListener('click', function () { pickOption(opt); });
        opt.el.addEventListener('mouseenter', function () {
          var visible = syncOptions();
          activeIndex = visible.indexOf(opt);
          visible.forEach(function (o, i) { o.el.classList.toggle('is-active', i === activeIndex); });
        });
      });

      if (trigger && !isMulti) {
        bindKeys(trigger);
        trigger.addEventListener('click', function () {
          toggle();
        });
        if (searchable && isCombobox) {
          trigger.addEventListener('input', function () {
            comboboxSelection = null;
            query = trigger.value;
            setHidden('');
            syncComboboxInput();
            open();
          });
          trigger.addEventListener('focus', function () {
            if (suppressOpenOnFocus) return;
            /* Match Design Preview Select: don't auto-open while a selection is locked in. */
            if (!comboboxSelection) open();
          });
        }
      }

      if (multiInput) {
        bindKeys(multiInput);
        multiInput.addEventListener('input', function () {
          query = multiInput.value;
          open();
          syncOptions();
        });
        multiInput.addEventListener('focus', function () {
          if (!suppressOpenOnFocus) open();
        });
      }

      if (chevron) {
        chevron.addEventListener('mousedown', function (e) { e.preventDefault(); });
        chevron.addEventListener('click', function () {
          if (multiInput) multiInput.focus();
          else if (trigger && trigger.focus) trigger.focus();
          toggle();
        });
      }

      if (clearBtn) {
        /* Match DS Select: mousedown preventDefault keeps focus; clear closes the panel. */
        clearBtn.addEventListener('mousedown', function (e) { e.preventDefault(); });
        clearBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          comboboxSelection = null;
          query = '';
          if (isMulti) {
            setHidden([]);
            renderChips();
            if (multiInput) multiInput.value = '';
          } else {
            setHidden('');
          }
          syncComboboxInput();
          syncSingleDisplay();
          syncOptions();
          suppressOpenOnFocus = true;
          close();
          if (multiInput) multiInput.focus();
          else if (trigger && trigger.focus) trigger.focus();
          close();
          /* Defer unlock so focus/click don't reopen the panel. */
          window.setTimeout(function () { suppressOpenOnFocus = false; }, 0);
        });
      }

      document.addEventListener('mousedown', function onDoc(e) {
        if (!root.contains(e.target)) close();
      });

      renderChips();
      syncSingleDisplay();
      syncComboboxInput();
      syncClearBtn();
      syncOptions();
      syncListboxFloatState(root);
    });
  }

  function initSwitchControls() {
    $all('.ds-switch-btn[data-kit-control]').forEach(function (btn) {
      if (btn.getAttribute('data-switch-mounted') === '1') return;
      btn.setAttribute('data-switch-mounted', '1');
      btn.addEventListener('click', function () {
        if (btn.disabled) return;
        var on = btn.getAttribute('aria-checked') !== 'true';
        btn.setAttribute('aria-checked', on ? 'true' : 'false');
      });
    });
  }

  function initStatusSelects() {
    $all('[data-status-select]').forEach(function (root) {
      if (root.getAttribute('data-status-select-mounted') === '1') return;
      root.setAttribute('data-status-select-mounted', '1');

      var value = root.getAttribute('data-value') || 'unknown';
      var options = (root.getAttribute('data-options') || '').split(',').filter(Boolean);
      var disabled = root.getAttribute('data-disabled') === 'true';

      var trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'ds-status-select-trigger ' + statusSlugClass('ds-status-', value);
      trigger.setAttribute('aria-haspopup', 'listbox');
      trigger.setAttribute('aria-expanded', 'false');
      trigger.setAttribute('aria-label', 'Status');
      if (disabled) trigger.disabled = true;

      var labelSpan = document.createElement('span');
      labelSpan.className = 'ds-status-select-label';
      labelSpan.textContent = STATUS_LABELS[value] || value;
      trigger.appendChild(labelSpan);

      var chevronBtn = document.createElement('button');
      chevronBtn.type = 'button';
      chevronBtn.className = 'ds-listbox-chevron ds-status-select-chevron';
      chevronBtn.tabIndex = -1;
      chevronBtn.setAttribute('aria-hidden', 'true');
      chevronBtn.innerHTML = listboxChevronIconSvg();

      var panel = document.createElement('div');
      panel.className = 'ds-status-select-panel';
      panel.setAttribute('role', 'listbox');
      panel.setAttribute('aria-label', 'Status');
      panel.hidden = true;

      options.forEach(function (opt) {
        var item = document.createElement('button');
        item.type = 'button';
        item.className = 'ds-status-select-option ' + statusSlugClass('ds-status-opt-', opt);
        item.setAttribute('role', 'option');
        item.setAttribute('data-value', opt);
        item.setAttribute('aria-selected', opt === value ? 'true' : 'false');
        var dot = document.createElement('span');
        dot.className = 'ds-status-dot ' + statusSlugClass('ds-status-dot-', opt);
        dot.setAttribute('aria-hidden', 'true');
        item.appendChild(dot);
        item.appendChild(document.createTextNode(STATUS_LABELS[opt] || opt));
        panel.appendChild(item);
      });

      root.appendChild(trigger);
      root.appendChild(chevronBtn);
      root.appendChild(panel);

      function syncTrigger() {
        trigger.className = 'ds-status-select-trigger ' + statusSlugClass('ds-status-', value);
        labelSpan.textContent = STATUS_LABELS[value] || value;
        $all('[role="option"]', panel).forEach(function (o) {
          o.setAttribute('aria-selected', o.getAttribute('data-value') === value ? 'true' : 'false');
        });
      }

      function close() {
        panel.hidden = true;
        root.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        $all('.ds-status-select-option', panel).forEach(function (o) { o.classList.remove('is-active'); });
      }
      function open() {
        panel.hidden = false;
        root.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
      }
      function toggle() {
        if (panel.hidden) open();
        else close();
      }

      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (disabled) return;
        toggle();
      });
      panel.addEventListener('click', function (e) {
        e.stopPropagation();
      });
      $all('.ds-status-select-option', panel).forEach(function (item) {
        item.addEventListener('click', function () {
          var next = item.getAttribute('data-value');
          if (next && next !== value) {
            value = next;
            root.setAttribute('data-value', value);
            syncTrigger();
          }
          close();
          trigger.focus();
        });
      });
      document.addEventListener('mousedown', function onDoc(e) {
        if (!root.contains(e.target)) close();
      });
      root.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          e.preventDefault();
          close();
          trigger.focus();
        }
      });
    });
  }

  function mountActionMenu(root) {
    if (!root || root.getAttribute('data-action-menu-mounted') === '1') return;
    var trigger = root.querySelector('.ds-action-menu-trigger');
    var panel = root.querySelector('.ds-action-menu-panel');
    if (!trigger || !panel) return;
    root.setAttribute('data-action-menu-mounted', '1');

    function close() {
      panel.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
    }
    function open() {
      panel.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      var first = panel.querySelector('[role="menuitem"]');
      if (first) first.focus();
    }
    function toggle() {
      if (panel.hidden) open();
      else close();
    }

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      toggle();
    });
    panel.addEventListener('click', function (e) {
      e.stopPropagation();
    });
    panel.querySelectorAll('[role="menuitem"]').forEach(function (item) {
      item.addEventListener('click', function () {
        close();
        trigger.focus();
      });
    });
    document.addEventListener('mousedown', function onDoc(e) {
      if (!root.contains(e.target)) close();
    });
    root.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        e.preventDefault();
        close();
        trigger.focus();
      }
    });
  }

  function mountActionMenus(scope) {
    var roots = scope ? $all('[data-action-menu]', scope) : $all('[data-action-menu]');
    roots.forEach(mountActionMenu);
  }

  function initActionMenus() {
    mountActionMenus();
  }

  function initAssembledLinks() {
    var shellLink = $('#kitAssembledShellLink');
    if (shellLink) {
      shellLink.addEventListener('click', function (e) {
        e.preventDefault();
        var dashItem = null;
        $all('.sample-nav-item').forEach(function (n) {
          if ((n.getAttribute('onclick') || '').indexOf("'dashboard'") !== -1) dashItem = n;
        });
        if (dashItem) sampleNav('dashboard', dashItem);
      });
    }
  }

  function initJumpButtons() {
    var btn = $('#kitJumpTableBtn');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var kitNav = $all('.sample-nav-item').find
        ? null
        : null;
      var kitItem = null;
      $all('.sample-nav-item').forEach(function (n) {
        if ((n.getAttribute('onclick') || '').indexOf("'kit'") !== -1) kitItem = n;
      });
      if (kitItem) sampleNav('kit', kitItem);
      setTimeout(function () {
        var el = $('#data-table');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
      }, 50);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (window.SampleAccent) window.SampleAccent.initPicker();
    initMini();
    initNavDrawer();
    initThemeToggle();
    initDonut();
    initKitNav();
    initFeedbackModals();
    initKitToasts();
    initKitTabs();
    initKitSegmented();
    initFilterDemo();
    initHintTooltips();
    initTimePickers();
    initDatePickers();
    initDateTimePickers();
    initPasswordToggles();
    initKitListboxes();
    initFloatFields();
    initSwitchControls();
    initFormModes();
    initTable();
    initStatusSelects();
    initActionMenus();
    initJumpButtons();
    initAssembledLinks();
  });
})();
