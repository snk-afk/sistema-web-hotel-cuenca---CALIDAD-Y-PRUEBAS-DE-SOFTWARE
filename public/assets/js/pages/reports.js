/**
 * CS-Hotel: Executive Reports & KPIs Frontend Logic
 */

let currentReportFilter = { from: null, to: null, label: 'Todo el Histórico' };

document.addEventListener('DOMContentLoaded', () => {
    
document.addEventListener('DOMContentLoaded', () => {
    loadReportsData().catch(error => {
        console.error('Error al cargar los reportes:', error);
    });
});

});

async function loadReportsData() {
    let occupancyUrl = '/api/reports/occupancy';
    let financialUrl = '/api/reports/financial';
    let exportUrl = '/api/reports/export/csv';
    let exportPdfUrl = '/api/reports/export/pdf';

    const params = new URLSearchParams();
    if (currentReportFilter.from) params.append('from', currentReportFilter.from);
    if (currentReportFilter.to) params.append('to', currentReportFilter.to);

    const qs = params.toString();
    if (qs) {
        occupancyUrl += `?${qs}`;
        financialUrl += `?${qs}`;
        exportUrl += `?${qs}`;
        exportPdfUrl += `?${qs}`;
    }

    const exportBtn = document.getElementById('btn-export-csv');
    if (exportBtn) exportBtn.href = exportUrl;

    const exportPdfBtn = document.getElementById('btn-export-pdf');
    if (exportPdfBtn) exportPdfBtn.href = exportPdfUrl;

    try {
        const [occRes, finRes] = await Promise.all([
            fetch(occupancyUrl),
            fetch(financialUrl)
        ]);

        const occData = await occRes.json();
        const finData = await finRes.json();

        if (occData.status === 'success' && occData.data) {
            renderOccupancyKpis(occData.data);
        }

        if (finData.status === 'success' && finData.data) {
            renderFinancialSummary(finData.data);
        }
    } catch (e) {
        console.error('Error cargando reportes ejecutivos:', e);
    }
}

function renderOccupancyKpis(data) {
    const rate = Number.parseFloat(data.occupancy_rate) || 0;
    const occupied = Number.parseInt(data.occupied_rooms, 10) || 0;
    const total = Number.parseInt(data.total_rooms, 10) || 0;
    const adr = Number.parseFloat(data.adr) || 0;
    const revpar = Number.parseFloat(data.revpar) || 0;

    HotelI18n.setText(document.getElementById('kpi-occupancy-rate'), HotelI18n.message("{0} %", [rate.toFixed(1)]));
    HotelI18n.setText(document.getElementById('kpi-occupancy-rooms-count'), HotelI18n.message("{0} de {1} habitaciones ocupadas", [occupied, total]));
    document.getElementById('kpi-occupancy-fill').style.width = `${Math.min(100, rate)}%`;

    HotelI18n.setText(document.getElementById('kpi-adr-value'), HotelI18n.message("S/ {0}", [adr.toFixed(2)]));
    HotelI18n.setText(document.getElementById('kpi-revpar-value'), HotelI18n.message("S/ {0}", [revpar.toFixed(2)]));
}

function renderFinancialSummary(data) {
    const acc = Number.parseFloat(data.accommodation_income) || 0;
    const store = Number.parseFloat(data.store_income) || 0;
    const other = Number.parseFloat(data.other_income) || 0;
    const totalIncome = Number.parseFloat(data.total_income) || 0;
    const totalExp = Number.parseFloat(data.total_expenses) || 0;
    const netProfit = Number.parseFloat(data.net_profit) || 0;

    // Header KPI
    const kpiProfit = document.getElementById('kpi-net-profit');
    HotelI18n.setText(kpiProfit, HotelI18n.message("{0} S/ {1}", [netProfit >= 0 ? '+' : '', netProfit.toFixed(2)]));
    kpiProfit.className = `reports-metric-value ${netProfit >= 0 ? 'text-success' : 'text-danger'}`;

    // Table values
    HotelI18n.setText(document.getElementById('fin-acc-income'), HotelI18n.message("S/ {0}", [acc.toFixed(2)]));
    HotelI18n.setText(document.getElementById('fin-store-income'), HotelI18n.message("S/ {0}", [store.toFixed(2)]));
    HotelI18n.setText(document.getElementById('fin-other-income'), HotelI18n.message("S/ {0}", [other.toFixed(2)]));
    HotelI18n.setText(document.getElementById('fin-total-income'), HotelI18n.message("S/ {0}", [totalIncome.toFixed(2)]));
    HotelI18n.setText(document.getElementById('fin-total-expenses'), HotelI18n.message("- S/ {0}", [totalExp.toFixed(2)]));

    const finNet = document.getElementById('fin-net-profit');
    HotelI18n.setText(finNet, HotelI18n.message("{0} S/ {1}", [netProfit >= 0 ? '+' : '', netProfit.toFixed(2)]));
    finNet.className = netProfit >= 0 ? 'text-success' : 'text-danger';

    // Shares
    const accShare = totalIncome > 0 ? ((acc / totalIncome) * 100).toFixed(1) : '0.0';
    const storeShare = totalIncome > 0 ? ((store / totalIncome) * 100).toFixed(1) : '0.0';
    const otherShare = totalIncome > 0 ? ((other / totalIncome) * 100).toFixed(1) : '0.0';
    const expShare = totalIncome > 0 ? ((totalExp / totalIncome) * 100).toFixed(1) : '0.0';
    const margin = totalIncome > 0 ? ((netProfit / totalIncome) * 100).toFixed(1) : '0.0';

    HotelI18n.setText(document.getElementById('fin-acc-share'), HotelI18n.message("{0}%", [accShare]));
    HotelI18n.setText(document.getElementById('fin-store-share'), HotelI18n.message("{0}%", [storeShare]));
    HotelI18n.setText(document.getElementById('fin-other-share'), HotelI18n.message("{0}%", [otherShare]));
    HotelI18n.setText(document.getElementById('fin-expenses-share'), HotelI18n.message("{0}% de ingresos", [expShare]));
    HotelI18n.setText(document.getElementById('fin-profit-margin'), HotelI18n.message("Margen: {0}%", [margin]));
}

// ─── FILTER HANDLERS ───────────────────────────────────────

function applyQuickReportFilter(range, btn) {
    const allButtons = document.querySelectorAll('.quick-filter-btn');
    allButtons.forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    const todayStr = `${y}-${m}-${d}`;

    if (range === 'today') {
        currentReportFilter = { from: todayStr, to: todayStr, label: 'Hoy' };
    } else if (range === 'week') {
        const firstDay = new Date(now.setDate(now.getDate() - now.getDay() + 1));
        const fy = firstDay.getFullYear();
        const fm = String(firstDay.getMonth() + 1).padStart(2, '0');
        const fd = String(firstDay.getDate()).padStart(2, '0');
        currentReportFilter = { from: `${fy}-${fm}-${fd}`, to: todayStr, label: 'Esta Semana' };
    } else if (range === 'month') {
        currentReportFilter = { from: `${y}-${m}-01`, to: todayStr, label: 'Este Mes' };
    } else {
        currentReportFilter = { from: null, to: null, label: 'Todo el Histórico' };
    }

    document.getElementById('report-filter-from').value = currentReportFilter.from || '';
    document.getElementById('report-filter-to').value = currentReportFilter.to || '';
    HotelI18n.setText(document.getElementById('report-period-label'), HotelI18n.message("Período: {0}", [HotelI18n.message(currentReportFilter.label)]));

    
document.addEventListener('DOMContentLoaded', () => {
    loadReportsData().catch(error => {
        console.error('Error al cargar los reportes:', error);
    });
});

}

function handleCustomDateReportFilter(event) {
    event.preventDefault();

    const fromVal = document.getElementById('report-filter-from').value;
    const toVal = document.getElementById('report-filter-to').value;

    const allButtons = document.querySelectorAll('.quick-filter-btn');
    allButtons.forEach(b => b.classList.remove('active'));

    currentReportFilter = {
        from: fromVal || null,
        to: toVal || null,
        label: HotelI18n.message('{0} a {1}', [fromVal || HotelI18n.message('Inicio'), toVal || HotelI18n.message('Hoy')])
    };

    HotelI18n.setText(document.getElementById('report-period-label'), HotelI18n.message("Período: {0}", [HotelI18n.message(currentReportFilter.label)]));
    
document.addEventListener('DOMContentLoaded', () => {
    loadReportsData().catch(error => {
        console.error('Error al cargar los reportes:', error);
    });
});

}
