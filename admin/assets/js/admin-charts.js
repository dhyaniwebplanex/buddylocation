/**
 * Admin dashboard charts — Chart.js area (weekly activity) + donut (enquiry pipeline).
 * Ported from the design-kit chart patterns; live admin only (light, brand indigo #4F46E5).
 *
 * API: window.AdminCharts.renderWeekly({ labels, enquiries, bookings })
 *      window.AdminCharts.renderPipeline({ labels, values })
 */
(function (global) {
    'use strict';

    var FONT = 'Public Sans, sans-serif';
    var state = { weekly: null, pipeline: null };
    var instances = { weekly: null, pipeline: null };

    function cssVar(name, fallback) {
        var el = document.body || document.documentElement;
        var raw = getComputedStyle(el).getPropertyValue(name).trim();
        return /^#[0-9a-f]{6}$/i.test(raw) ? raw : fallback;
    }

    function hexAlpha(hex, alpha) {
        var m = /^#?([0-9a-f]{6})$/i.exec(hex);
        if (!m) return hex;
        var n = parseInt(m[1], 16);
        return 'rgba(' + ((n >> 16) & 255) + ',' + ((n >> 8) & 255) + ',' + (n & 255) + ',' + alpha + ')';
    }

    function colors() {
        return {
            accent: cssVar('--brand-600', '#4F46E5'),
            accentLight: cssVar('--brand-400', '#818CF8'),
            accentDark: '#312E81',
            ink600: '#637381',
            ink700: '#454f5b',
            ink800: '#212b36',
            grid: 'rgba(145, 158, 171, 0.24)'
        };
    }

    function tooltipOpts(c) {
        return {
            backgroundColor: '#fff',
            titleColor: c.ink800,
            bodyColor: c.ink700,
            titleFont: { family: FONT, size: 12, weight: '600' },
            bodyFont: { family: FONT, size: 12 },
            padding: 10,
            cornerRadius: 8,
            borderColor: 'rgba(145, 158, 171, 0.24)',
            borderWidth: 1,
            displayColors: true,
            boxPadding: 4
        };
    }

    function parseAttr(canvas, name, fallback) {
        try {
            return JSON.parse(canvas.getAttribute(name) || '') || fallback;
        } catch (e) {
            return fallback;
        }
    }

    function destroy(key) {
        if (instances[key]) {
            try { instances[key].destroy(); } catch (e) { /* noop */ }
            instances[key] = null;
        }
    }

    function buildArea(canvas, data, c) {
        function series(label, values, color, order) {
            return {
                label: label,
                data: values,
                borderColor: color,
                backgroundColor: hexAlpha(color, order === 1 ? 0.12 : 0.1),
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: color,
                pointHoverBorderWidth: 2,
                order: order
            };
        }
        var enquiries = data.enquiries || [];
        var bookings = data.bookings || [];
        var max = Math.max.apply(null, enquiries.concat(bookings).concat([0]));
        var step = max <= 5 ? 1 : max <= 20 ? 5 : max <= 60 ? 10 : 20;
        var datasets = [];
        if (data.showEnquiries !== false) {
            datasets.push(series(data.enquiryLabel || 'Enquiries', enquiries, c.accent, 1));
        }
        if (data.showBookings !== false) {
            datasets.push(series(
                data.bookingLabel || 'Bookings',
                bookings,
                data.showEnquiries === false ? c.accent : c.accentLight,
                data.showEnquiries === false ? 1 : 2
            ));
        }

        return new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: datasets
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
                            color: c.ink700,
                            font: { family: FONT, size: 12 },
                            // Hollow circles: keep the stroke, clear the fill.
                            generateLabels: function (chart) {
                                return chart.data.datasets.map(function (ds, i) {
                                    return {
                                        text: ds.label,
                                        fillStyle: '#fff',
                                        strokeStyle: ds.borderColor,
                                        lineWidth: 2,
                                        pointStyle: 'circle',
                                        hidden: !chart.isDatasetVisible(i),
                                        datasetIndex: i,
                                        fontColor: c.ink700
                                    };
                                });
                            }
                        }
                    },
                    tooltip: tooltipOpts(c)
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: c.ink600, font: { family: FONT, size: 11 }, padding: 8 }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: c.grid, borderDash: [3, 3] },
                        border: { display: false, dash: [3, 3] },
                        ticks: {
                            color: c.ink600,
                            font: { family: FONT, size: 11 },
                            padding: 8,
                            stepSize: step,
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    function buildDonut(canvas, data, c) {
        var colorsRamp = [c.accent, c.accentLight, c.accentDark];

        return new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.values,
                    backgroundColor: colorsRamp,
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
                            color: c.ink700,
                            font: { family: FONT, size: 13, weight: '500' },
                            generateLabels: function (chart) {
                                var d = chart.data;
                                if (!d.labels.length) return [];
                                return d.labels.map(function (label, i) {
                                    var color = d.datasets[0].backgroundColor[i];
                                    return {
                                        text: label + ' \u00b7 ' + d.datasets[0].data[i],
                                        fillStyle: color,
                                        strokeStyle: color,
                                        hidden: false,
                                        index: i,
                                        fontColor: c.ink700
                                    };
                                });
                            }
                        }
                    },
                    tooltip: Object.assign(tooltipOpts(c), {
                        callbacks: {
                            label: function (ctx) { return ' ' + ctx.label + ' : ' + ctx.parsed; }
                        }
                    })
                }
            },
            plugins: [{
                id: 'donutCenter',
                afterDraw: function (chart) {
                    var meta = chart.getDatasetMeta(0);
                    if (!meta || !meta.data.length) return;
                    var total = chart.data.datasets[0].data.reduce(function (a, b) { return a + b; }, 0);
                    var x = meta.data[0].x;
                    var y = meta.data[0].y;
                    var ctx = chart.ctx;
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = c.ink800;
                    ctx.font = '800 28px ' + FONT;
                    ctx.fillText(String(total), x, y - 8);
                    ctx.fillStyle = c.ink600;
                    ctx.font = '500 12px ' + FONT;
                    ctx.fillText('Total', x, y + 16);
                    ctx.restore();
                }
            }]
        });
    }

    function weeklyFromCanvas(canvas) {
        return {
            labels: parseAttr(canvas, 'data-labels', []),
            enquiries: parseAttr(canvas, 'data-primary', []),
            bookings: parseAttr(canvas, 'data-secondary', [])
        };
    }

    function pipelineFromCanvas(canvas) {
        return {
            labels: parseAttr(canvas, 'data-labels', []),
            values: parseAttr(canvas, 'data-values', [])
        };
    }

    function draw(key) {
        if (typeof Chart === 'undefined') return;
        var canvas = document.getElementById(key === 'weekly' ? 'dashWeekChart' : 'dashPipelineDonut');
        if (!canvas) return;
        var c = colors();
        destroy(key);
        if (key === 'weekly') {
            instances.weekly = buildArea(canvas, state.weekly || weeklyFromCanvas(canvas), c);
        } else {
            instances.pipeline = buildDonut(canvas, state.pipeline || pipelineFromCanvas(canvas), c);
        }
    }

    function num(v) { return Number(v) || 0; }

    function renderWeekly(data) {
        data = data || {};
        state.weekly = {
            labels: data.labels || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            enquiries: (data.enquiries || []).map(num),
            bookings: (data.bookings || []).map(num),
            showEnquiries: data.showEnquiries !== false,
            showBookings: data.showBookings !== false,
            enquiryLabel: data.enquiryLabel || 'Enquiries',
            bookingLabel: data.bookingLabel || 'Bookings'
        };
        draw('weekly');
    }

    function renderPipeline(data) {
        data = data || {};
        state.pipeline = {
            labels: data.labels || ['New', 'Active', 'Closed'],
            values: (data.values || []).map(num)
        };
        draw('pipeline');
    }

    function renderAll() {
        draw('weekly');
        draw('pipeline');
    }

    function resize() {
        Object.keys(instances).forEach(function (k) {
            if (instances[k]) { try { instances[k].resize(); } catch (e) { /* noop */ } }
        });
    }

    global.AdminCharts = {
        renderWeekly: renderWeekly,
        renderPipeline: renderPipeline,
        renderAll: renderAll,
        resize: resize
    };

    // Initial paint (zeros / canvas defaults) once Chart.js and DOM are ready.
    function init() { renderAll(); }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    // Chart.js CDN may finish after this script on slow networks: retry once on load.
    window.addEventListener('load', function () {
        if (typeof Chart !== 'undefined' && !instances.weekly && !instances.pipeline) renderAll();
    });
})(window);
