<?php
declare(strict_types=1);


$page_title = 'Caja Chica y Turnos';
$page_styles = ['/assets/css/pages/cashbox.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1><span data-i18n>💵 Turnos y Movimientos de Caja</span></h1>
        <p class="text-muted"><span data-i18n>Gestión de Caja Chica y Turnos de Trabajo: control de flujo de efectivo, arqueo diario y trazabilidad de ingresos y egresos.</span></p>
    </div>
    <div class="d-flex gap-2" id="cashbox-header-actions" style="display: none;">
        <button type="button" class="btn btn-outline-info" onclick="openModal('modal-new-movement')"><span data-i18n>➕ Registrar Movimiento</span></button>
        <button type="button" class="btn btn-danger" onclick="openCloseShiftModal()"><span data-i18n>🔒 Cerrar Turno / Arqueo</span></button>
    </div>
</div>

<!-- CONTAINER IF NO ACTIVE SHIFT -->
<div id="cashbox-no-shift-container" class="card cashbox-welcome-box" style="display: none;">
    <div class="welcome-icon">🔒</div>
    <h2 class="cashbox-section-title cashbox-section-title--welcome"><span data-i18n>No hay un turno de caja abierto</span></h2>
    <p class="text-muted mb-4"><span data-i18n>Para comenzar a operar cobros en recepción, ventas de tienda o pagos de estancias, debe aperturar un nuevo turno de caja chica.</span></p>

    <form id="form-open-shift" onsubmit="handleOpenShiftSubmit(event)">
        <div class="form-group text-left mb-3">
            <label for="open-initial-cash" class="font-bold"><span data-i18n>Monto Inicial de Caja Chica (Fondo Fijo S/):</span></label>
            <input type="number" step="0.50" id="open-initial-cash" class="form-control" value="100.00" min="0" required>
        </div>

        <div class="form-group text-left mb-3">
            <label for="open-shift-notes"><span data-i18n>Notas / Observaciones de Apertura (Opcional):</span></label>
            <input type="text" id="open-shift-notes" class="form-control" placeholder="Ej: Fondo inicial en billetes de 20 y 10" data-i18n-attrs="placeholder">
        </div>

        <button type="submit" id="btn-submit-open-shift" class="btn btn-success btn-block"><span data-i18n>🔓 Abrir Turno de Caja Chica</span></button>
    </form>
</div>

<!-- CONTAINER IF ACTIVE SHIFT -->
<div id="cashbox-active-shift-container" style="display: none;">
    <!-- 4 Metrics Cards -->
    <div class="cashbox-metrics-grid mb-3">
        <div class="cashbox-metric-card">
            <div class="metric-icon bg-primary-soft">🔓</div>
            <div class="metric-info">
                <span class="metric-title"><span data-i18n>Fondo Inicial</span></span>
                <span class="metric-value" id="metric-initial-cash"><span data-i18n>S/ 0.00</span></span>
            </div>
        </div>

        <div class="cashbox-metric-card">
            <div class="metric-icon bg-success-soft">💰</div>
            <div class="metric-info">
                <span class="metric-title"><span data-i18n>Ingresos del Turno</span></span>
                <span class="metric-value" id="metric-total-incomes"><span data-i18n>S/ 0.00</span></span>
            </div>
        </div>

        <div class="cashbox-metric-card">
            <div class="metric-icon bg-danger-soft">💸</div>
            <div class="metric-info">
                <span class="metric-title"><span data-i18n>Egresos del Turno</span></span>
                <span class="metric-value" id="metric-total-expenses"><span data-i18n>S/ 0.00</span></span>
            </div>
        </div>

        <div class="cashbox-metric-card">
            <div class="metric-icon bg-warning-soft">💵</div>
            <div class="metric-info">
                <span class="metric-title"><span data-i18n>Efectivo en Gaveta</span></span>
                <span class="metric-value text-success" id="metric-expected-cash"><span data-i18n>S/ 0.00</span></span>
            </div>
        </div>
    </div>

    <!-- Shift Details Summary Card -->
    <div class="shift-status-card">
        <div class="shift-status-header">
            <div>
                <h2 class="cashbox-section-title"><span data-i18n>Turno Activo #</span><span id="shift-id-display">--</span></h2>
                <span class="badge badge-success mt-1"><span data-i18n>🟢 EN CURSO</span></span>
            </div>
            <div class="text-right">
                <span class="text-muted" style="font-size: 0.85rem;"><span data-i18n>Apertura:</span></span>
                <strong id="shift-opened-at-display" class="d-block text-info">--</strong>
            </div>
        </div>

        <div class="shift-info-grid">
            <div class="shift-info-item">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Responsable:</span></span>
                <strong id="shift-user-display"><span data-i18n>Recepcionista (Turno #1)</span></strong>
            </div>
            <div class="shift-info-item">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Total Movimientos:</span></span>
                <strong id="shift-movements-count"><span data-i18n>0 registrados</span></strong>
            </div>
            <div class="shift-info-item">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Cobros Digitales (Yape/Card):</span></span>
                <strong id="shift-digital-payments" class="text-info"><span data-i18n>S/ 0.00</span></strong>
            </div>
        </div>
    </div>

    <!-- Movements Table Card -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="cashbox-section-title"><span data-i18n>📜 Movimientos del Turno</span></h2>
            <button type="button" class="btn btn-sm btn-outline-info" onclick="openModal('modal-new-movement')"><span data-i18n>➕ Registrar Movimiento</span></button>
        </div>

        <div class="table-responsive">
            <table class="table" id="table-cashbox-movements">
                <caption class="cashbox-visually-hidden"><span data-i18n>Movimientos registrados en el turno activo</span></caption>
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col"><span data-i18n>Hora</span></th>
                        <th scope="col"><span data-i18n>Tipo</span></th>
                        <th scope="col"><span data-i18n>Concepto / Detalle</span></th>
                        <th scope="col"><span data-i18n>Método</span></th>
                        <th scope="col"><span data-i18n>Monto</span></th>
                    </tr>
                </thead>
                <tbody id="table-cashbox-movements-body">
                    <tr><td colspan="6" class="text-center text-muted py-3"><span data-i18n>Cargando movimientos...</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SECCIÓN: HISTORIAL DE TURNOS DE CAJA (SPEC-0040) -->
<div class="card mt-4" id="cashbox-history-container">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="cashbox-section-title"><span data-i18n>📋 Historial de Turnos de Caja</span></h2>
            <p class="text-muted" style="margin: 0; font-size: 0.85rem;"><span data-i18n>Consulta de turnos cerrados, arqueos históricos y trazabilidad de movimientos</span></p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="btn-export-csv" class="btn btn-sm btn-outline-success" onclick="exportCashboxHistoryCsv()"><span data-i18n>📊 Exportar CSV</span></button>
            <button type="button" id="btn-export-pdf" class="btn btn-sm btn-outline-danger" onclick="exportCashboxHistoryPdf()"><span data-i18n>📄 Exportar PDF</span></button>
        </div>
    </div>

    <!-- Barra de Filtros del Historial -->
    <div class="history-filters-bar mb-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; background: rgba(255,255,255,0.03); padding: 12px; border-radius: 8px;">
        <div class="form-group" style="margin: 0;">
            <label for="history-filter-status" style="font-size: 0.75rem; color: #a0aec0;"><span data-i18n>Estado:</span></label>
            <select id="history-filter-status" class="form-control form-control-sm" onchange="loadCashboxHistory()">
                <option value="" data-i18n>Todos los Estados</option>
                <option value="closed" data-i18n>🔒 Cerrados</option>
                <option value="open" data-i18n>🔓 Abiertos</option>
            </select>
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="history-filter-user-id" style="font-size: 0.75rem; color: #a0aec0;"><span data-i18n>ID Responsable:</span></label>
            <input type="number" id="history-filter-user-id" class="form-control form-control-sm" placeholder="Ej: 1" min="1" oninput="loadCashboxHistory()" data-i18n-attrs="placeholder">
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="history-filter-from" style="font-size: 0.75rem; color: #a0aec0;"><span data-i18n>Desde:</span></label>
            <input type="date" id="history-filter-from" class="form-control form-control-sm" onchange="loadCashboxHistory()">
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="history-filter-to" style="font-size: 0.75rem; color: #a0aec0;"><span data-i18n>Hasta:</span></label>
            <input type="date" id="history-filter-to" class="form-control form-control-sm" onchange="loadCashboxHistory()">
        </div>
    </div>

    <!-- Tabla del Historial -->
    <div class="table-responsive">
        <table class="table" id="table-cashbox-history">
            <caption class="cashbox-visually-hidden"><span data-i18n>Historial y arqueos de turnos de caja</span></caption>
            <thead>
                <tr>
                    <th scope="col"><span data-i18n># Turno</span></th>
                    <th scope="col"><span data-i18n>Responsable</span></th>
                    <th scope="col"><span data-i18n>Apertura</span></th>
                    <th scope="col"><span data-i18n>Cierre</span></th>
                    <th scope="col"><span data-i18n>Fondo Inicial</span></th>
                    <th scope="col"><span data-i18n>Esperado</span></th>
                    <th scope="col"><span data-i18n>Declarado</span></th>
                    <th scope="col"><span data-i18n>Diferencia</span></th>
                    <th scope="col"><span data-i18n>Estado</span></th>
                    <th scope="col"><span data-i18n>Arqueo</span></th>
                    <th scope="col"><span data-i18n>Acción</span></th>
                </tr>
            </thead>
            <tbody id="table-cashbox-history-body">
                <tr><td colspan="11" class="text-center text-muted py-3"><span data-i18n>Cargando historial de turnos...</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: REGISTRAR MOVIMIENTO EXTRAORDINARIO -->
<div id="modal-new-movement" class="modal" role="dialog" aria-modal="true" aria-labelledby="new-movement-title">
    <div class="modal-content" style="max-width: 520px;">
        <button type="button" class="close" onclick="closeModal('modal-new-movement')" aria-label="Cerrar registro de movimiento" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="new-movement-title" class="cashbox-modal-title"><span data-i18n>➕ Registrar Movimiento de Caja</span></h2>

        <form id="form-new-movement" onsubmit="handleNewMovementSubmit(event)">
            <div class="form-group">
                <label for="movement-type"><span data-i18n>Tipo de Movimiento *</span></label>
                <select id="movement-type" class="form-control" onchange="updateMovementCategories()">
                    <option value="expense" data-i18n>💸 Egreso / Salida de Dinero</option>
                    <option value="income" data-i18n>💰 Ingreso / Entrada Extraordinaria</option>
                </select>
            </div>

            <div class="form-group">
                <label for="movement-category"><span data-i18n>Categoría</span></label>
                <select id="movement-category" class="form-control">
                    <option value="petty_expense" data-i18n>Gasto Menor / Insumos Urgentes</option>
                    <option value="delivery_taxi" data-i18n>Movilidad / Envíos</option>
                    <option value="services" data-i18n>Pago de Servicios</option>
                    <option value="other" data-i18n>Otro Egreso</option>
                </select>
            </div>

            <div class="form-group">
                <label for="movement-concept"><span data-i18n>Concepto / Detalle *</span></label>
                <input type="text" id="movement-concept" class="form-control" placeholder="Ej: Compra de focos para recepción" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label for="movement-amount"><span data-i18n>Monto (S/) *</span></label>
                    <input type="number" step="0.10" id="movement-amount" class="form-control" placeholder="0.00" min="0.10" required>
                </div>
                <div class="form-group">
                    <label for="movement-payment-method"><span data-i18n>Método de Pago</span></label>
                    <select id="movement-payment-method" class="form-control">
                        <option value="cash" data-i18n>💵 Efectivo</option>
                        <option value="yape" data-i18n>🟣 Yape / Plin</option>
                        <option value="card" data-i18n>💳 Tarjeta</option>
                        <option value="transfer" data-i18n>🏦 Transferencia</option>
                    </select>
                </div>
            </div>

            <button type="submit" id="btn-submit-movement" class="btn btn-primary btn-block mt-3"><span data-i18n>💾 Registrar Movimiento</span></button>
        </form>
    </div>
</div>

<!-- MODAL: CERRAR TURNO / ARQUEO -->
<div id="modal-close-shift" class="modal" role="dialog" aria-modal="true" aria-labelledby="close-shift-title">
    <div class="modal-content" style="max-width: 560px;">
        <button type="button" class="close" onclick="closeModal('modal-close-shift')" aria-label="Cerrar arqueo de caja" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="close-shift-title" class="cashbox-modal-title"><span data-i18n>🔒 Cierre de Turno y Arqueo de Caja</span></h2>

        <div class="arqueo-comparison-grid">
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Fondo Inicial:</span></span>
                <strong id="arqueo-initial-cash" class="text-info"><span data-i18n>S/ 0.00</span></strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Efectivo Esperado:</span></span>
                <strong id="arqueo-expected-cash" class="text-success"><span data-i18n>S/ 0.00</span></strong>
            </div>
        </div>

        <form id="form-close-shift-modal" onsubmit="handleCloseShiftModalSubmit(event)">
            <div class="form-group">
                <label for="close-real-cash-declared" class="font-bold"><span data-i18n>Efectivo Real Contado en Gaveta (S/) *</span></label>
                <input type="number" step="0.01" id="close-real-cash-declared" class="form-control" placeholder="0.00" min="0" required oninput="calculateArqueoDifference()">
            </div>

            <div class="form-group">
                <label for="close-real-yape-declared"><span data-i18n>Yape Real Verificado (S/) *</span></label>
                <input type="number" step="0.01" id="close-real-yape-declared" class="form-control" placeholder="0.00" min="0" required>
            </div>

            <div class="form-group">
                <label for="close-real-plin-declared"><span data-i18n>Plin Real Verificado (S/) *</span></label>
                <input type="number" step="0.01" id="close-real-plin-declared" class="form-control" placeholder="0.00" min="0" required>
            </div>

            <div class="form-group">
                <label for="close-real-card-declared"><span data-i18n>Tarjeta Real Verificada (S/) *</span></label>
                <input type="number" step="0.01" id="close-real-card-declared" class="form-control" placeholder="0.00" min="0" required>
            </div>

            <div class="form-group">
                <label for="close-real-transfer-declared"><span data-i18n>Transferencia Real Verificada (S/) *</span></label>
                <input type="number" step="0.01" id="close-real-transfer-declared" class="form-control" placeholder="0.00" min="0" required>
            </div>

            <div id="arqueo-diff-display" class="arqueo-difference-box balanced" role="status" aria-live="polite"><span data-i18n>
                DIFERENCIA: S/ 0.00 (CUADRADO)
            </span></div>

            <div class="form-group">
                <label for="close-shift-notes"><span data-i18n>Observaciones de Cierre (Opcional):</span></label>
                <textarea id="close-shift-notes" class="form-control" rows="2" placeholder="Ej: Se deja sencillo para el siguiente turno." data-i18n-attrs="placeholder"></textarea>
            </div>

            <button type="submit" id="btn-submit-close-shift" class="btn btn-danger btn-block mt-3"><span data-i18n>🔒 Confirmar Cierre y Sellado de Turno</span></button>
        </form>
    </div>
</div>

<!-- MODAL: DETALLE DE TURNO CERRADO (SPEC-0040) -->
<div id="modal-shift-detail" class="modal" role="dialog" aria-modal="true" aria-labelledby="shift-detail-title">
    <div class="modal-content" style="max-width: 760px;">
        <button type="button" class="close" onclick="closeModal('modal-shift-detail')" aria-label="Cerrar detalle del turno" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="shift-detail-title" class="cashbox-modal-title"><span data-i18n>🔍 Detalle de Turno #</span><span id="detail-shift-id">---</span></h2>

        <div class="shift-detail-header-grid mb-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Responsable:</span></span>
                <strong id="detail-shift-user">---</strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Apertura:</span></span>
                <strong id="detail-shift-opened-at">---</strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Cierre:</span></span>
                <strong id="detail-shift-closed-at">---</strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Fondo Inicial:</span></span>
                <strong id="detail-shift-initial-cash" class="text-info"><span data-i18n>S/ 0.00</span></strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Efectivo Esperado:</span></span>
                <strong id="detail-shift-expected-cash" class="text-success"><span data-i18n>S/ 0.00</span></strong>
            </div>
            <div class="arqueo-box">
                <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;"><span data-i18n>Efectivo Declarado:</span></span>
                <strong id="detail-shift-declared-cash"><span data-i18n>S/ 0.00</span></strong>
            </div>
        </div>

        <div id="detail-shift-diff-box" class="arqueo-difference-box balanced mb-3" role="status" aria-live="polite"><span data-i18n>
            DIFERENCIA: S/ 0.00
        </span></div>

        <div id="detail-shift-notes-box" class="mb-3 text-muted" style="font-size: 0.85rem; font-style: italic;">
            <!-- Notas de cierre -->
        </div>

        <h3 class="cashbox-detail-subtitle"><span data-i18n>📜 Movimientos Registrados</span></h3>
        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
            <table class="table" id="table-detail-movements">
                <caption class="cashbox-visually-hidden"><span data-i18n>Movimientos registrados en el turno seleccionado</span></caption>
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col"><span data-i18n>Hora</span></th>
                        <th scope="col"><span data-i18n>Tipo</span></th>
                        <th scope="col"><span data-i18n>Concepto / Detalle</span></th>
                        <th scope="col"><span data-i18n>Método</span></th>
                        <th scope="col"><span data-i18n>Monto</span></th>
                    </tr>
                </thead>
                <tbody id="table-detail-movements-body">
                    <tr><td colspan="6" class="text-center text-muted py-3"><span data-i18n>Cargando movimientos...</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="/assets/js/pages/cashbox.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
