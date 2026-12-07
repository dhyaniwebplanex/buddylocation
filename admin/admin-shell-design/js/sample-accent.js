/**
 * Accent ramp + ThemePicker (port of rainstream accent.ts / presets).
 * Scoped to body.admin-shell-sample.
 */
(function (global) {
  'use strict';

  var STORAGE_KEY = 'admin_shell_sample_accent';
  var STEPS = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900];
  var LIGHTEN = { 50: 1, 100: 0.9, 200: 0.75, 300: 0.55, 400: 0.35, 500: 0.17 };
  var DARKEN = { 700: 0.2, 800: 0.4, 900: 0.55 };
  var LIGHTEST = 97;
  var DARKEST = 15;
  var CONTRAST_LIGHT = '255 255 255';
  var CONTRAST_DARK = '33 43 54';
  var TEXT_MIN_CONTRAST = 4.5;
  var WHITE_MIN_CONTRAST = 3;

  var PRESETS = [
    { id: 'indigo', label: 'Indigo', hex: '#4F46E5' },
    { id: 'red', label: 'Red', hex: '#FF4842' },
    { id: 'blue', label: 'Blue', hex: '#1890FF' },
    { id: 'green', label: 'Green', hex: '#00AB55' },
    { id: 'orange', label: 'Orange', hex: '#FB8C00' },
    { id: 'teal', label: 'Teal', hex: '#0D9488' }
  ];

  function hexToRgb(hex) {
    var m = /^#?([0-9a-f]{6})$/i.exec(String(hex).trim());
    if (!m) return null;
    var int = parseInt(m[1], 16);
    return [(int >> 16) & 255, (int >> 8) & 255, int & 255];
  }

  function rgbToHsl(rgb) {
    var r = rgb[0] / 255, g = rgb[1] / 255, b = rgb[2] / 255;
    var max = Math.max(r, g, b), min = Math.min(r, g, b);
    var l = (max + min) / 2;
    var d = max - min;
    var s = d === 0 ? 0 : d / (1 - Math.abs(2 * l - 1));
    var h = 0;
    if (d !== 0) {
      if (max === r) h = ((g - b) / d) % 6;
      else if (max === g) h = (b - r) / d + 2;
      else h = (r - g) / d + 4;
      h *= 60;
      if (h < 0) h += 360;
    }
    return [h, s * 100, l * 100];
  }

  function hslToRgb(h, s, l) {
    s /= 100; l /= 100;
    var c = (1 - Math.abs(2 * l - 1)) * s;
    var x = c * (1 - Math.abs(((h / 60) % 2) - 1));
    var m = l - c / 2;
    var r = 0, g = 0, b = 0;
    if (h < 60) { r = c; g = x; b = 0; }
    else if (h < 120) { r = x; g = c; b = 0; }
    else if (h < 180) { r = 0; g = c; b = x; }
    else if (h < 240) { r = 0; g = x; b = c; }
    else if (h < 300) { r = x; g = 0; b = c; }
    else { r = c; g = 0; b = x; }
    return [Math.round((r + m) * 255), Math.round((g + m) * 255), Math.round((b + m) * 255)];
  }

  function luminance(rgb) {
    function lin(v) {
      var c = v / 255;
      return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
    }
    return 0.2126 * lin(rgb[0]) + 0.7152 * lin(rgb[1]) + 0.0722 * lin(rgb[2]);
  }

  function contrastRatio(a, b) {
    return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
  }

  function pickContrast(rgb) {
    return contrastRatio(luminance(rgb), 1) >= WHITE_MIN_CONTRAST ? CONTRAST_LIGHT : CONTRAST_DARK;
  }

  function pickTextShade(rgb) {
    var hsl = rgbToHsl(rgb);
    var h = hsl[0], s = hsl[1], l = hsl[2];
    var shade = rgb;
    for (var next = l; contrastRatio(luminance(shade), 1) < TEXT_MIN_CONTRAST && next > 0; next -= 1) {
      shade = hslToRgb(h, s, next);
    }
    return shade;
  }

  function buildAccentRamp(hex) {
    var rgb = hexToRgb(hex);
    if (!rgb) return null;
    var hsl = rgbToHsl(rgb);
    var h = hsl[0], s = hsl[1], l = hsl[2];
    var vars = {};
    for (var i = 0; i < STEPS.length; i++) {
      var step = STEPS[i];
      var shade;
      if (step === 600) shade = rgb;
      else if (step < 600) shade = hslToRgb(h, s, l + (LIGHTEST - l) * LIGHTEN[step]);
      else shade = hslToRgb(h, s, l - (l - DARKEST) * DARKEN[step]);
      vars['--accent-' + step] = shade.join(' ');
    }
    vars['--accent-contrast'] = pickContrast(rgb);
    vars['--accent-text'] = pickTextShade(rgb).join(' ');
    return vars;
  }

  function applyAccent(hex, target) {
    var vars = buildAccentRamp(hex);
    if (!vars) return;
    var el = target || document.body;
    var style = el.style;
    Object.keys(vars).forEach(function (name) {
      style.setProperty(name, vars[name]);
    });
    el.setAttribute('data-accent', hex.toUpperCase());
  }

  function getStoredAccent() {
    try {
      return localStorage.getItem(STORAGE_KEY) || PRESETS[0].hex;
    } catch (e) {
      return PRESETS[0].hex;
    }
  }

  function setStoredAccent(hex) {
    try {
      localStorage.setItem(STORAGE_KEY, hex);
    } catch (e) {}
  }

  function syncPickerUI(hex) {
    var root = document.getElementById('sampleThemePicker');
    if (!root) return;
    var upper = String(hex).toUpperCase();
    var presetMatch = false;
    var buttons = root.querySelectorAll('[data-accent-hex]');
    buttons.forEach(function (btn) {
      var on = btn.getAttribute('data-accent-hex').toUpperCase() === upper;
      if (on) presetMatch = true;
      btn.classList.toggle('is-selected', on);
      btn.setAttribute('aria-checked', on ? 'true' : 'false');
    });
    var custom = document.getElementById('sampleAccentCustom');
    var wrap = document.getElementById('sampleAccentCustomWrap');
    if (custom) {
      // Native color inputs expect lowercase #rrggbb
      custom.value = '#' + upper.replace(/^#/, '').toLowerCase();
    }
    if (wrap) {
      var customOn = !presetMatch;
      wrap.classList.toggle('is-selected', customOn);
      // DS: rainbow when a preset is active; solid chosen hex when custom
      wrap.style.background = customOn
        ? upper
        : 'conic-gradient(red, yellow, lime, cyan, blue, magenta, red)';
    }
  }

  function setAccent(hex) {
    var rgb = hexToRgb(hex);
    if (!rgb) return;
    var normalized = '#' + rgb.map(function (n) {
      return n.toString(16).padStart(2, '0');
    }).join('').toUpperCase();
    applyAccent(normalized, document.body);
    setStoredAccent(normalized);
    syncPickerUI(normalized);
    document.dispatchEvent(new CustomEvent('sample-accent-change', { detail: { hex: normalized } }));
  }

  function initPicker() {
    var root = document.getElementById('sampleThemePicker');
    if (!root) return;
    root.querySelectorAll('[data-accent-hex]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        setAccent(btn.getAttribute('data-accent-hex'));
      });
    });
    var custom = document.getElementById('sampleAccentCustom');
    if (custom) {
      function onCustomColor() {
        setAccent(custom.value);
      }
      custom.addEventListener('input', onCustomColor);
      custom.addEventListener('change', onCustomColor);
    }
    setAccent(getStoredAccent());
  }

  // Boot before paint when script is sync in head
  function bootFromStorage() {
    applyAccent(getStoredAccent(), document.body);
  }

  global.SampleAccent = {
    PRESETS: PRESETS,
    STORAGE_KEY: STORAGE_KEY,
    buildAccentRamp: buildAccentRamp,
    applyAccent: applyAccent,
    setAccent: setAccent,
    getStoredAccent: getStoredAccent,
    initPicker: initPicker,
    bootFromStorage: bootFromStorage
  };

  if (document.body && document.body.classList.contains('admin-shell-sample')) {
    bootFromStorage();
  }
})(window);
