/**
 * Sample dashboard charts — Chart.js area + bar + donut, accent-aware (DS chart cards).
 */
(function (global) {
  'use strict';

  var charts = [];

  function rgbVar(name, fallback) {
    var raw = getComputedStyle(document.body).getPropertyValue(name).trim();
    if (!raw) return fallback;
    var parts = raw.split(/\s+/).map(Number);
    if (parts.length !== 3 || parts.some(function (n) { return isNaN(n); })) return fallback;
    return '#' + parts.map(function (n) {
      return Math.max(0, Math.min(255, n)).toString(16).padStart(2, '0');
    }).join('');
  }

  function chartColors() {
    var accent = rgbVar('--accent-600', '#4f46e5');
    var accentLight = rgbVar('--accent-400', '#818cf8');
    var accentDark = rgbVar('--accent-900', '#312e81');
    var ink600 = '#637381';
    var ink200 = '#f4f6f8';
    var ink800 = '#212b36';
    return {
      accent: accent,
      accentLight: accentLight,
      accentDark: accentDark,
      ink600: ink600,
      ink200: ink200,
      ink800: ink800,
      grid: 'rgba(145, 158, 171, 0.24)',
      tooltipShadow: '0 0 2px 0 rgba(145,158,171,0.2), 0 12px 24px -4px rgba(145,158,171,0.12)'
    };
  }

  function destroyAll() {
    charts.forEach(function (c) {
      try { c.destroy(); } catch (e) {}
    });
    charts = [];
  }

  function tooltipOpts(c) {
    return {
      backgroundColor: '#fff',
      titleColor: c.ink800,
      bodyColor: '#454f5b',
      titleFont: { family: 'Public Sans, sans-serif', size: 12, weight: '600' },
      bodyFont: { family: 'Public Sans, sans-serif', size: 12 },
      padding: 10,
      cornerRadius: 8,
      borderColor: 'rgba(145, 158, 171, 0.24)',
      borderWidth: 1,
      displayColors: true,
      boxPadding: 4
    };
  }

  function buildArea(canvas, c) {
    var labels = JSON.parse(canvas.getAttribute('data-labels') || '[]');
    var primary = JSON.parse(canvas.getAttribute('data-primary') || '[]');
    var secondary = JSON.parse(canvas.getAttribute('data-secondary') || '[]');
    var primaryLabel = canvas.getAttribute('data-primary-label') || 'Enquiries';
    var secondaryLabel = canvas.getAttribute('data-secondary-label') || 'Bookings';

    return new Chart(canvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: primaryLabel,
            data: primary,
            borderColor: c.accent,
            backgroundColor: hexAlpha(c.accent, 0.12),
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 5,
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: c.accent,
            pointHoverBorderWidth: 2,
            order: 1
          },
          {
            label: secondaryLabel,
            data: secondary,
            borderColor: c.accentLight,
            backgroundColor: hexAlpha(c.accentLight, 0.1),
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 5,
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: c.accentLight,
            pointHoverBorderWidth: 2,
            order: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'circle',
              boxWidth: 8,
              boxHeight: 8,
              padding: 16,
              color: '#454f5b',
              font: { family: 'Public Sans, sans-serif', size: 12 }
            }
          },
          tooltip: tooltipOpts(c)
        },
        scales: {
          x: {
            grid: { display: false, drawBorder: false },
            ticks: {
              color: c.ink600,
              font: { family: 'Public Sans, sans-serif', size: 11 },
              padding: 8
            },
            border: { display: false }
          },
          y: {
            beginAtZero: true,
            grid: {
              color: c.grid,
              drawBorder: false,
              borderDash: [3, 3]
            },
            ticks: {
              color: c.ink600,
              font: { family: 'Public Sans, sans-serif', size: 11 },
              padding: 8,
              stepSize: 20
            },
            border: { display: false }
          }
        }
      }
    });
  }

  function buildBar(canvas, c) {
    var labels = JSON.parse(canvas.getAttribute('data-labels') || '[]');
    var primary = JSON.parse(canvas.getAttribute('data-primary') || '[]');
    var secondary = JSON.parse(canvas.getAttribute('data-secondary') || '[]');
    var primaryLabel = canvas.getAttribute('data-primary-label') || 'Calls';
    var secondaryLabel = canvas.getAttribute('data-secondary-label') || 'Appointments';

    return new Chart(canvas.getContext('2d'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            label: primaryLabel,
            data: primary,
            backgroundColor: c.accent,
            borderRadius: { topLeft: 6, topRight: 6, bottomLeft: 0, bottomRight: 0 },
            borderSkipped: false,
            maxBarThickness: 32,
            order: 1
          },
          {
            label: secondaryLabel,
            data: secondary,
            backgroundColor: c.accentLight,
            borderRadius: { topLeft: 6, topRight: 6, bottomLeft: 0, bottomRight: 0 },
            borderSkipped: false,
            maxBarThickness: 32,
            order: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'rectRounded',
              boxWidth: 10,
              boxHeight: 10,
              padding: 16,
              color: '#454f5b',
              font: { family: 'Public Sans, sans-serif', size: 12 }
            }
          },
          tooltip: tooltipOpts(c)
        },
        scales: {
          x: {
            grid: { display: false, drawBorder: false },
            ticks: {
              color: c.ink600,
              font: { family: 'Public Sans, sans-serif', size: 11 },
              padding: 8
            },
            border: { display: false }
          },
          y: {
            beginAtZero: true,
            grid: {
              color: c.grid,
              drawBorder: false,
              borderDash: [3, 3]
            },
            ticks: {
              color: c.ink600,
              font: { family: 'Public Sans, sans-serif', size: 11 },
              padding: 8,
              stepSize: 20
            },
            border: { display: false }
          }
        }
      }
    });
  }

  function buildDonut(canvas, c) {
    var labels = JSON.parse(canvas.getAttribute('data-labels') || '[]');
    var values = JSON.parse(canvas.getAttribute('data-values') || '[]');
    var colors = [c.accent, c.accentLight, c.accentDark];

    return new Chart(canvas.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: labels,
        datasets: [{
          data: values,
          backgroundColor: colors,
          borderColor: '#fff',
          borderWidth: 3,
          hoverOffset: 6,
          hoverBorderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'rectRounded',
              boxWidth: 10,
              boxHeight: 10,
              padding: 14,
              color: '#454f5b',
              font: { family: 'Public Sans, sans-serif', size: 13, weight: '500' },
              generateLabels: function (chart) {
                var data = chart.data;
                if (!data.labels.length) return [];
                return data.labels.map(function (label, i) {
                  var val = data.datasets[0].data[i];
                  return {
                    text: label + ' · ' + val,
                    fillStyle: data.datasets[0].backgroundColor[i],
                    strokeStyle: data.datasets[0].backgroundColor[i],
                    hidden: false,
                    index: i
                  };
                });
              }
            }
          },
          tooltip: Object.assign(tooltipOpts(c), {
            callbacks: {
              label: function (ctx) {
                return ' ' + ctx.label + ' : ' + ctx.parsed;
              }
            }
          })
        }
      },
      plugins: [{
        id: 'donutCenter',
        afterDraw: function (chart) {
          var total = chart.data.datasets[0].data.reduce(function (a, b) { return a + b; }, 0);
          var ctx = chart.ctx;
          var meta = chart.getDatasetMeta(0);
          if (!meta || !meta.data.length) return;
          var x = meta.data[0].x;
          var y = meta.data[0].y;
          ctx.save();
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillStyle = c.ink800;
          ctx.font = '800 28px Public Sans, sans-serif';
          ctx.fillText(String(total), x, y - 8);
          ctx.fillStyle = c.ink600;
          ctx.font = '500 12px Public Sans, sans-serif';
          ctx.fillText('Total', x, y + 16);
          ctx.restore();
        }
      }]
    });
  }

  function hexAlpha(hex, alpha) {
    var m = /^#?([0-9a-f]{6})$/i.exec(hex);
    if (!m) return hex;
    var int = parseInt(m[1], 16);
    var r = (int >> 16) & 255, g = (int >> 8) & 255, b = int & 255;
    return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
  }

  function renderAll() {
    if (typeof Chart === 'undefined') return;
    destroyAll();
    var c = chartColors();

    $all('canvas[data-chart="area"]').forEach(function (el) {
      charts.push(buildArea(el, c));
    });
    $all('canvas[data-chart="bar"]').forEach(function (el) {
      charts.push(buildBar(el, c));
    });
    $all('canvas[data-chart="donut"]').forEach(function (el) {
      charts.push(buildDonut(el, c));
    });
  }

  function $all(sel) {
    return Array.prototype.slice.call(document.querySelectorAll(sel));
  }

  function init() {
    renderAll();
    document.addEventListener('sample-accent-change', renderAll);
  }

  global.SampleCharts = { init: init, renderAll: renderAll, chartColors: chartColors };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})(window);
