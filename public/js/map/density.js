// ==================================
// DENSITY INDEX — Doughnut Chart + Top Populated + Summary Stats
// ==================================

// ---- Choropleth color helpers (used by barangays.js for map fill) ----
function getDensityColor(count) {
    if (count === 0 || count === undefined) return '#ecfdf5';
    if (count <= 25)  return '#6ee7b7';
    if (count <= 75)  return '#34d399';
    if (count <= 150) return '#059669';
    return '#065f46';
}

function getTextColor(count) {
    if (count === 0 || count === undefined) return '#065f46';
    if (count <= 25) return '#065f46';
    return '#ffffff';
}

// ---- Category definitions ----
var DENSITY_CATS = [
    { key: 'zero',     color: '#e2e8f0', label: '0',        fullLabel: '0 Families' },
    { key: 'low',      color: '#6ee7b7', label: '1–25',     fullLabel: '1–25 Fam' },
    { key: 'medium',   color: '#34d399', label: '26–75',    fullLabel: '26–75 Fam' },
    { key: 'high',     color: '#059669', label: '76–150',   fullLabel: '76–150 Fam' },
    { key: 'veryHigh', color: '#065f46', label: '151+',     fullLabel: '151+ Fam' }
];

var ALL_BARANGAYS = [
    'Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur',
    'Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur',
    'Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)',
    'Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande',
    'Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog',
    'Sagasa','Sal-ing','San Isidro','San Roque','Santo Niño','Tagustusan'
];

var densityChartInstance = null;

// ---- Toggle the density card ----
function toggleDensityPanel() {
    var card = document.getElementById('densityFlyout');
    var btn  = document.getElementById('btnDensityIndex');
    if (!card) return;

    var isOpen = card.classList.toggle('open');
    if (btn) btn.classList.toggle('active', isOpen);

    // Render on first open
    if (isOpen && !densityChartInstance) {
        renderDensityDashboard();
    }
}

// ---- Main render function ----
function renderDensityDashboard() {
    // 1. Tally category counts
    var counts = { zero: 0, low: 0, medium: 0, high: 0, veryHigh: 0 };
    var totalFamilies = 0;
    var populated = 0;

    ALL_BARANGAYS.forEach(function(name) {
        var c = (typeof barangayCounts !== 'undefined' && barangayCounts[name]) ? barangayCounts[name] : 0;
        totalFamilies += c;
        if (c > 0) populated++;
        if (c === 0)       counts.zero++;
        else if (c <= 25)  counts.low++;
        else if (c <= 75)  counts.medium++;
        else if (c <= 150) counts.high++;
        else               counts.veryHigh++;
    });

    // 2. Render summary stats
    var statsRow = document.getElementById('densityStatsRow');
    if (statsRow) {
        statsRow.innerHTML =
            '<div class="density-stat-item">' +
                '<div class="density-stat-value">' + totalFamilies + '</div>' +
                '<div class="density-stat-label">Families</div>' +
            '</div>' +
            '<div class="density-stat-item">' +
                '<div class="density-stat-value">' + populated + '</div>' +
                '<div class="density-stat-label">Populated</div>' +
            '</div>' +
            '<div class="density-stat-item">' +
                '<div class="density-stat-value">' + (ALL_BARANGAYS.length - populated) + '</div>' +
                '<div class="density-stat-label">Empty</div>' +
            '</div>';
    }

    // 3. Render donut center text
    var donutCenter = document.getElementById('densityDonutCenter');
    if (donutCenter) {
        donutCenter.innerHTML =
            '<span class="donut-big">' + ALL_BARANGAYS.length + '</span>' +
            '<span class="donut-label">Barangays</span>';
    }

    // 4. Render top populated list
    var topListEl = document.getElementById('densityTopList');
    if (topListEl && typeof barangayCounts !== 'undefined') {
        var sorted = [];
        for (var bName in barangayCounts) {
            if (barangayCounts[bName] > 0) {
                sorted.push({ name: bName, count: barangayCounts[bName] });
            }
        }
        sorted.sort(function(a, b) { return b.count - a.count; });
        sorted = sorted.slice(0, 5);

        var html = '<div class="density-top-title"><i class="fas fa-trophy" style="color:#eab308; font-size:9px;"></i> Top Populated</div>';
        var maxC = sorted.length > 0 ? sorted[0].count : 1;

        if (sorted.length === 0) {
            html += '<div style="font-size:10px; color:#94a3b8; font-style:italic;">No data yet</div>';
        } else {
            sorted.forEach(function(b) {
                var pct = Math.round((b.count / maxC) * 100);
                html +=
                    '<div class="density-top-item">' +
                        '<div class="density-top-row">' +
                            '<span>' + b.name + '</span>' +
                            '<span class="density-top-count">' + b.count + '</span>' +
                        '</div>' +
                        '<div class="density-top-bar">' +
                            '<div class="density-top-bar-fill" style="width:' + pct + '%;"></div>' +
                        '</div>' +
                    '</div>';
            });
        }
        topListEl.innerHTML = html;
    }

    // 5. Render compact legend
    var legendEl = document.getElementById('densityLegendGrid');
    if (legendEl) {
        var legendHtml = '';
        DENSITY_CATS.forEach(function(cat) {
            legendHtml +=
                '<div class="density-legend-chip">' +
                    '<div class="density-legend-dot" style="background:' + cat.color + ';"></div>' +
                    '<span>' + cat.fullLabel + '</span>' +
                    '<span class="density-legend-count">' + counts[cat.key] + '</span>' +
                '</div>';
        });
        legendEl.innerHTML = legendHtml;
    }

    // 6. Render doughnut chart
    var canvas = document.getElementById('densityDonutChart');
    if (!canvas) return;

    var chartData  = DENSITY_CATS.map(function(cat) { return counts[cat.key]; });
    var chartColors = DENSITY_CATS.map(function(cat) { return cat.color; });
    var chartLabels = DENSITY_CATS.map(function(cat) { return cat.fullLabel; });

    // If all zeros, show a single grey slice so donut isn't empty
    var allZero = chartData.every(function(v) { return v === 0; });
    if (allZero) {
        chartData  = [1];
        chartColors = ['#e2e8f0'];
        chartLabels = ['No data'];
    }

    densityChartInstance = new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartData,
                backgroundColor: chartColors,
                borderColor: '#fff',
                borderWidth: 2.5,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: false,
            cutout: '62%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.92)',
                    titleFont: { family: "'DM Sans', sans-serif", size: 11, weight: '700' },
                    bodyFont:  { family: "'DM Sans', sans-serif", size: 11 },
                    padding: 8,
                    cornerRadius: 8,
                    displayColors: true,
                    boxWidth: 8,
                    boxHeight: 8,
                    callbacks: {
                        label: function(ctx) {
                            var total = ALL_BARANGAYS.length;
                            var pct = ((ctx.raw / total) * 100).toFixed(0);
                            return ' ' + ctx.raw + ' barangays (' + pct + '%)';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                duration: 700,
                easing: 'easeOutQuart'
            }
        }
    });
}

// ---- Legacy no-ops ----
function renderDensityMicroChart() {}
function highlightDensityBracket() {}
function resetDensityHighlight() {}
