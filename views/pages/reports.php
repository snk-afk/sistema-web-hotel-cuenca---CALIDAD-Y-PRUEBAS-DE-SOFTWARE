<?php
declare(strict_types=1);

$page_title = 'Reportes y Métricas';
$page_styles = ['/assets/css/pages/reports.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><span data-i18n>📈 Cuadro de Mando y Reportes Ejecutivos</span></h2>
        <p class="text-muted"><span data-i18n>Reportes Ejecutivos: indicadores clave de rendimiento hotelero (KPIs), ingresos, egresos y utilidad neta.</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="/api/reports/export/pdf" id="btn-export-pdf" target="_blank" class="btn btn-danger"><span data-i18n>📄 Descargar Informe PDF</span></a>
        <a href="/api/reports/export/csv" id="btn-export-csv" class="btn btn-success"><span data-i18n>📥 Exportar CSV (Excel)</span></a>
    </div>
</div>

<!-- Filter Bar -->
<div class="reports-filter-container">
    <div class="quick-filter-group">
        <button class="quick-filter-btn active" data-range="all" onclick="applyQuickReportFilter('all', this)"><span data-i18n>Todo el Histórico</span></button>
        <button class="quick-filter-btn" data-range="month" onclick="applyQuickReportFilter('month', this)"><span data-i18n>Este Mes</span></button>
        <button class="quick-filter-btn" data-range="week" onclick="applyQuickReportFilter('week', this)"><span data-i18n>Esta Semana</span></button>
        <button class="quick-filter-btn" data-range="today" onclick="applyQuickReportFilter('today', this)"><span data-i18n>Hoy</span></button>
    </div>

    <form id="form-report-date-filter" class="date-range-group" onsubmit="handleCustomDateReportFilter(event)">
        <label for="report-filter-from" class="text-muted" style="font-size: 0.82rem;"><span data-i18n>Desde:</span></label>
        <input type="date" id="report-filter-from">
        <label for="report-filter-to" class="text-muted" style="font-size: 0.82rem;"><span data-i18n>Hasta:</span></label>
        <input type="date" id="report-filter-to">
        <button type="submit" class="btn btn-sm btn-primary"><span data-i18n>🔍 Filtrar</span></button>
    </form>
</div>

<!-- 4 Executive KPIs Grid -->
<div class="reports-metrics-grid mb-3">
    <div class="reports-metric-card">
        <div class="reports-metric-header">
            <span class="reports-metric-title"><span data-i18n>Tasa de Ocupación</span></span>
            <span class="reports-metric-icon">🏨</span>
        </div>
        <div class="reports-metric-value" id="kpi-occupancy-rate">0.0 %</div>
        <span class="reports-metric-subtitle" id="kpi-occupancy-rooms-count"><span data-i18n>0 de 0 habitaciones ocupadas</span></span>
        <div class="occupancy-progress-bar">
            <div class="occupancy-progress-fill" id="kpi-occupancy-fill" style="width: 0%;"></div>
        </div>
    </div>

    <div class="reports-metric-card">
        <div class="reports-metric-header">
            <span class="reports-metric-title"><span data-i18n>ADR (Tarifa Promedio Diaria)</span></span>
            <span class="reports-metric-icon">🏷️</span>
        </div>
        <div class="reports-metric-value text-info" id="kpi-adr-value"><span data-i18n>S/ 0.00</span></div>
        <span class="reports-metric-subtitle"><span data-i18n>Ingreso promedio por hab. ocupada</span></span>
    </div>

    <div class="reports-metric-card">
        <div class="reports-metric-header">
            <span class="reports-metric-title"><span data-i18n>RevPAR (Ingreso por Hab. Disp.)</span></span>
            <span class="reports-metric-icon">📊</span>
        </div>
        <div class="reports-metric-value text-primary" id="kpi-revpar-value"><span data-i18n>S/ 0.00</span></div>
        <span class="reports-metric-subtitle"><span data-i18n>Ingreso total entre inventario de habs</span></span>
    </div>

    <div class="reports-metric-card">
        <div class="reports-metric-header">
            <span class="reports-metric-title"><span data-i18n>Utilidad Operativa Neta</span></span>
            <span class="reports-metric-icon">💰</span>
        </div>
        <div class="reports-metric-value text-success" id="kpi-net-profit"><span data-i18n>S/ 0.00</span></div>
        <span class="reports-metric-subtitle"><span data-i18n>Total Ingresos − Total Egresos</span></span>
    </div>
</div>

<!-- Financial Summary Table Card -->
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 style="color: #ffffff; margin: 0;"><span data-i18n>📊 Estado de Rendimiento Financiero Consolidado</span></h3>
        <span class="badge badge-info" id="report-period-label"><span data-i18n>Período: Histórico Completo</span></span>
    </div>

    <div class="table-responsive">
        <table class="financial-summary-table">
            <thead>
                <tr>
                    <th><span data-i18n>Centro de Ingreso / Concepto</span></th>
                    <th style="text-align: right;"><span data-i18n>Monto Consolidado (S/)</span></th>
                    <th style="text-align: right; width: 120px;"><span data-i18n>Participación</span></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span data-i18n>🛏️ Ingresos por Hospedaje / Alojamiento</span></td>
                    <td style="text-align: right;"><strong id="fin-acc-income"><span data-i18n>S/ 0.00</span></strong></td>
                    <td style="text-align: right;" class="text-muted" id="fin-acc-share">0.0%</td>
                </tr>
                <tr>
                    <td><span data-i18n>🛒 Ingresos por Ventas POS Tienda / Minibar</span></td>
                    <td style="text-align: right;"><strong id="fin-store-income"><span data-i18n>S/ 0.00</span></strong></td>
                    <td style="text-align: right;" class="text-muted" id="fin-store-share">0.0%</td>
                </tr>
                <tr>
                    <td><span data-i18n>🚗 Otros Ingresos No Operativos (Cochera, Lavandería, Eventos)</span></td>
                    <td style="text-align: right;"><strong id="fin-other-income"><span data-i18n>S/ 0.00</span></strong></td>
                    <td style="text-align: right;" class="text-muted" id="fin-other-share">0.0%</td>
                </tr>
                <tr class="total-income-row">
                    <td><strong><span data-i18n>TOTAL INGRESOS OPERATIVOS BRUTOS</span></strong></td>
                    <td style="text-align: right;"><strong class="text-success" id="fin-total-income"><span data-i18n>S/ 0.00</span></strong></td>
                    <td style="text-align: right;"><span class="badge badge-success">100.0%</span></td>
                </tr>
                <tr>
                    <td><span data-i18n>💸 Egresos, Gastos de Caja Chica y Mantenimiento Menor</span></td>
                    <td style="text-align: right;"><strong class="text-danger" id="fin-total-expenses"><span data-i18n>- S/ 0.00</span></strong></td>
                    <td style="text-align: right;" class="text-muted" id="fin-expenses-share">--</td>
                </tr>
                <tr class="net-profit-row">
                    <td><strong><span data-i18n>UTILIDAD OPERATIVA NETA FINAL</span></strong></td>
                    <td style="text-align: right;"><strong id="fin-net-profit" class="text-success"><span data-i18n>S/ 0.00</span></strong></td>
                    <td style="text-align: right;"><span class="badge badge-primary" id="fin-profit-margin"><span data-i18n>Margen: 0%</span></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="/assets/js/pages/reports.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
