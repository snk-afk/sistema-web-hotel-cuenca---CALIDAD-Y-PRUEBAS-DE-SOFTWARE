<?php
declare(strict_types=1);


$page_title = 'Estados de Cuenta / Folios';
$page_styles = ['/assets/css/pages/folios.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1><span data-i18n>📋 Estados de Cuenta / Folios</span></h1>
        <p class="text-muted"><span data-i18n>Auditoría financiera de cargos, abonos y saldos pendientes por estancia.</span></p>
    </div>
    <a href="/" class="btn btn-primary"><span data-i18n>📊 Ir al Mapa de Habitaciones</span></a>
</div>

<!-- Metrics Cards -->
<div class="folio-metrics-grid mb-3">
    <div class="folio-metric-card">
        <div class="metric-icon bg-primary-soft">📂</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Folios Abiertos</span></span>
            <span class="metric-value" id="metric-folios-open">0</span>
        </div>
    </div>

    <div class="folio-metric-card">
        <div class="metric-icon bg-warning-soft">💳</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Cargos Acumulados</span></span>
            <span class="metric-value" id="metric-total-charges"><span data-i18n>S/ 0.00</span></span>
        </div>
    </div>

    <div class="folio-metric-card">
        <div class="metric-icon bg-success-soft">💰</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Abonos Recibidos</span></span>
            <span class="metric-value" id="metric-total-payments"><span data-i18n>S/ 0.00</span></span>
        </div>
    </div>

    <div class="folio-metric-card">
        <div class="metric-icon bg-danger-soft">⚠️</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Deuda Pendiente</span></span>
            <span class="metric-value" id="metric-pending-balance"><span data-i18n>S/ 0.00</span></span>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="card">
    <!-- Status Filter Tabs -->
    <div class="folios-tabs-bar">
        <button type="button" class="tab-btn active" data-status="all" aria-pressed="true" onclick="filterFoliosByTab('all', this)"><span data-i18n>
            Todos </span><span class="tab-counter" id="tab-count-all">0</span>
        </button>
        <button type="button" class="tab-btn" data-status="open" aria-pressed="false" onclick="filterFoliosByTab('open', this)"><span data-i18n>
            📂 Abiertos </span><span class="tab-counter" id="tab-count-open">0</span>
        </button>
        <button type="button" class="tab-btn" data-status="closed" aria-pressed="false" onclick="filterFoliosByTab('closed', this)"><span data-i18n>
            🔒 Cerrados </span><span class="tab-counter" id="tab-count-closed">0</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="reservations-filter-bar mb-3">
        <div class="search-box flex-1">
            <span class="search-icon">🔍</span>
            <label for="filter-folios-input" class="folios-visually-hidden"><span data-i18n>Buscar folios</span></label>
            <input type="text" id="filter-folios-input" class="search-input" placeholder="Buscar por habitación, huésped, ID de folio..." onkeyup="filterFoliosTable()" data-i18n-attrs="placeholder">
        </div>
    </div>

    <!-- Folios Table -->
    <div class="table-responsive">
        <table class="table" id="table-folios">
            <caption class="folios-visually-hidden"><span data-i18n>Estados de cuenta y folios por estancia</span></caption>
            <thead>
                <tr>
                    <th scope="col"><span data-i18n>Folio #</span></th>
                    <th scope="col"><span data-i18n>Habitación</span></th>
                    <th scope="col"><span data-i18n>Huésped</span></th>
                    <th scope="col"><span data-i18n>Estado</span></th>
                    <th scope="col"><span data-i18n>Total Cargos</span></th>
                    <th scope="col"><span data-i18n>Total Abonos</span></th>
                    <th scope="col"><span data-i18n>Saldo Pendiente</span></th>
                    <th scope="col"><span data-i18n>Acciones</span></th>
                </tr>
            </thead>
            <tbody id="table-folios-body">
                <tr class="empty-row">
                    <td colspan="8" class="text-center text-muted py-3"><span data-i18n>Cargando folios...</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: DETALLE DEL FOLIO -->
<div id="modal-folio-detail" class="modal">
    <div class="modal-content" style="max-width: 720px;">
        <button type="button" class="close" aria-label="Cerrar detalle del folio" onclick="closeModal('modal-folio-detail'); clearFolioUrlParams();" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="folio-detail-title" style="color: #ffffff; margin-bottom: 1rem;"><span data-i18n>📋 Detalle del Folio</span></h3>

        <!-- Financial Summary -->
        <div class="folio-summary-grid">
            <div class="folio-summary-box">
                <span class="summary-label"><span data-i18n>Total Cargos</span></span>
                <span class="summary-value text-charges" id="folio-detail-charges"><span data-i18n>S/ 0.00</span></span>
            </div>
            <div class="folio-summary-box">
                <span class="summary-label"><span data-i18n>Total Abonos</span></span>
                <span class="summary-value text-payments" id="folio-detail-payments"><span data-i18n>S/ 0.00</span></span>
            </div>
            <div class="folio-summary-box">
                <span class="summary-label"><span data-i18n>Saldo Pendiente</span></span>
                <span class="summary-value" id="folio-detail-balance"><span data-i18n>S/ 0.00</span></span>
            </div>
        </div>

        <!-- Charges Table -->
        <div class="folio-detail-section">
            <h4><span data-i18n>📝 Cargos Registrados</span></h4>
            <div class="table-responsive">
                <table class="table">
                    <caption class="folios-visually-hidden"><span data-i18n>Cargos registrados en el folio</span></caption>
                    <thead>
                        <tr>
                            <th scope="col"><span data-i18n>Tipo</span></th>
                            <th scope="col"><span data-i18n>Descripción</span></th>
                            <th scope="col"><span data-i18n>Cant.</span></th>
                            <th scope="col"><span data-i18n>P. Unit.</span></th>
                            <th scope="col"><span data-i18n>Total</span></th>
                        </tr>
                    </thead>
                    <tbody id="folio-charges-body">
                        <tr><td colspan="5" class="text-center text-muted"><span data-i18n>Sin cargos registrados.</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="folio-detail-section">
            <h4><span data-i18n>💰 Abonos / Pagos</span></h4>
            <div class="table-responsive">
                <table class="table">
                    <caption class="folios-visually-hidden"><span data-i18n>Abonos y pagos registrados en el folio</span></caption>
                    <thead>
                        <tr>
                            <th scope="col"><span data-i18n>Tipo</span></th>
                            <th scope="col"><span data-i18n>Monto</span></th>
                            <th scope="col"><span data-i18n>Método</span></th>
                            <th scope="col"><span data-i18n>Referencia</span></th>
                            <th scope="col"><span data-i18n>Fecha</span></th>
                        </tr>
                    </thead>
                    <tbody id="folio-payments-body">
                        <tr><td colspan="5" class="text-center text-muted"><span data-i18n>Sin abonos registrados.</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="/assets/js/pages/folios.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
