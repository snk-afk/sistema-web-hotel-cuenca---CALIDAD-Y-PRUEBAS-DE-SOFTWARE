<?php

declare(strict_types=1);

$page_title = 'Libro Maestro de Reservas';
$page_styles = ['/assets/css/pages/reservations.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1><span data-i18n>📜 Libro Maestro & Historial de Reservas</span></h1>
        <p class="text-muted"><span data-i18n>Gestión de Reservas: auditoría, trazabilidad y control de reservas históricas y futuras.</span></p>
    </div>
    <a href="/" class="btn btn-primary"><span data-i18n>📊 Ir al Mapa de Habitaciones</span></a>
</div>

<!-- Metrics Cards -->
<div class="reservation-metrics-grid mb-3">
    <div class="reservation-metric-card">
        <div class="metric-icon bg-primary-soft">📌</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Reservas Activas</span></span>
            <span class="metric-value"><?= (int) ($metrics['active_reservations'] ?? 0) ?></span>
        </div>
    </div>

    <div class="reservation-metric-card">
        <div class="metric-icon bg-warning-soft">⏳</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Pendientes (Sin Anticipo)</span></span>
            <span class="metric-value"><?= (int) ($metrics['pending_count'] ?? 0) ?></span>
        </div>
    </div>

    <div class="reservation-metric-card">
        <div class="metric-icon bg-success-soft">✅</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Confirmadas (Con Anticipo)</span></span>
            <span class="metric-value"><?= (int) ($metrics['confirmed_count'] ?? 0) ?></span>
        </div>
    </div>

    <div class="reservation-metric-card">
        <div class="metric-icon bg-info-soft">💰</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Anticipos Recaudados</span></span>
            <span class="metric-value"><span data-i18n>S/ </span><?= number_format((float) ($metrics['total_advance_amount'] ?? 0), 2) ?></span>
        </div>
    </div>
</div>

<!-- Reservations Main Card -->
<div class="card">
    <!-- Status Filter Tabs -->
    <div class="reservations-tabs-bar">
        <button type="button" class="tab-btn active" data-status="all" aria-pressed="true" onclick="filterByTab('all', this)"><span data-i18n>
            Todos </span><span class="tab-counter"><?= (int) ($metrics['total_reservations'] ?? 0) ?></span>
        </button>
        <button type="button" class="tab-btn" data-status="pending" aria-pressed="false" onclick="filterByTab('pending', this)"><span data-i18n>
            ⏳ Pendientes </span><span class="tab-counter"><?= (int) ($metrics['pending_count'] ?? 0) ?></span>
        </button>
        <button type="button" class="tab-btn" data-status="confirmed" aria-pressed="false" onclick="filterByTab('confirmed', this)"><span data-i18n>
            ✅ Confirmadas </span><span class="tab-counter"><?= (int) ($metrics['confirmed_count'] ?? 0) ?></span>
        </button>
        <button type="button" class="tab-btn" data-status="checked_in" aria-pressed="false" onclick="filterByTab('checked_in', this)"><span data-i18n>
            🏨 Hospedados </span><span class="tab-counter"><?= (int) ($metrics['checked_in_count'] ?? 0) ?></span>
        </button>
            <button type="button" class="tab-btn" data-status="cancelled" aria-pressed="false" onclick="filterByTab('cancelled', this)"><span data-i18n>
                ❌ Canceladas </span><span class="tab-counter"><?= (int) ($metrics['cancelled_count'] ?? 0) ?></span>
            </button>
            <button type="button" class="tab-btn" data-status="no_show" aria-pressed="false" onclick="filterByTab('no_show', this)"><span data-i18n>
                🚫 No-show
            </span></button>
    </div>

    <!-- Filter & Search Bar -->
    <div class="reservations-filter-bar mb-3">
        <div class="search-box flex-1">
            <span class="search-icon">🔍</span>
            <label for="filter-reservations-input" class="reservations-visually-hidden"><span data-i18n>Buscar reservas</span></label>
            <input type="text" id="filter-reservations-input" class="search-input" placeholder="Buscar por huésped, documento, habitación o ID de reserva..." onkeyup="filterReservationsTable()" data-i18n-attrs="placeholder">
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="data-table" id="table-reservations">
            <caption class="reservations-visually-hidden"><span data-i18n>Libro maestro e historial de reservas</span></caption>
            <thead>
                <tr>
                    <th scope="col"><span data-i18n>ID</span></th>
                    <th scope="col"><span data-i18n>Huésped</span></th>
                    <th scope="col"><span data-i18n>Habitación</span></th>
                    <th scope="col"><span data-i18n>Rango de Fechas</span></th>
                    <th scope="col"><span data-i18n>Tarifa</span></th>
                    <th scope="col"><span data-i18n>Anticipo</span></th>
                    <th scope="col"><span data-i18n>Estado</span></th>
                    <th scope="col"><span data-i18n>Acciones</span></th>
                </tr>
            </thead>
            <tbody id="table-reservations-body">
                <?php if (empty($reservations)): ?>
                    <tr class="empty-row">
                        <td colspan="8" class="text-center py-4 text-muted"><span data-i18n>
                            No hay reservas registradas en este momento. Haz clic en </span><strong><span data-i18n>➕ Nueva Reserva</span></strong><span data-i18n> para crear una.
                        </span></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reservations as $res): ?>
                        <tr data-status="<?= htmlspecialchars($res['status'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars(strtolower($res['guest_name'] . ' ' . $res['guest_document_number'] . ' ' . $res['room_number'] . ' ' . $res['id']), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
                            <td><strong>#<?= (int) $res['id'] ?></strong></td>
                            <td>
                                <div class="guest-cell-title"><?= htmlspecialchars($res['guest_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
                                <div class="guest-cell-meta">
                                    <span class="badge badge-secondary"><?= htmlspecialchars($res['guest_document_type'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>: <?= htmlspecialchars($res['guest_document_number'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                    <?php if (!empty($res['guest_phone'])): ?>
                                        <span>📞 <?= htmlspecialchars($res['guest_phone'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="room-tag"><span data-i18n>
                                    🚪 Hab. </span><?= htmlspecialchars($res['room_number'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem; margin-top: 2px;">
                                    <?= htmlspecialchars($res['category_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?><span data-i18n> (Piso </span><?= htmlspecialchars($res['room_floor'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>)
                                </div>
                            </td>
                            <td>
                                <div class="date-range-box">
                                    <div class="date-row">
                                        <span class="date-label"><span data-i18n>IN:</span></span>
                                        <span class="date-value"><?= date('d/m/Y H:i', strtotime($res['reserved_check_in_at'])) ?></span>
                                    </div>
                                    <div class="date-row">
                                        <span class="date-label"><span data-i18n>OUT:</span></span>
                                        <span class="date-value"><?= date('d/m/Y H:i', strtotime($res['reserved_check_out_at'])) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><strong><?= htmlspecialchars($res['tariff_name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong></div>
                                <div class="text-muted" style="font-size: 0.8rem;"><span data-i18n>S/ </span><?= number_format((float) $res['tariff_price'], 2) ?> (<?= (int) $res['tariff_duration_hours'] ?><span data-i18n>h)</span></div>
                            </td>
                            <td>
                                <?php if ((float) $res['advance_payment'] > 0): ?>
                                    <span class="advance-amount-pill"><span data-i18n>S/ </span><?= number_format((float) $res['advance_payment'], 2) ?></span>
                                <?php else: ?>
                                    <span class="advance-zero-pill"><span data-i18n>Sin anticipo</span></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $status_map = [
                                        'pending' => ['label' => 'Pendiente', 'class' => 'status-badge-pending', 'icon' => '⏳'],
                                        'confirmed' => ['label' => 'Confirmada', 'class' => 'status-badge-confirmed', 'icon' => '✅'],
                                        'checked_in' => ['label' => 'Hospedado', 'class' => 'status-badge-checked_in', 'icon' => '🏨'],
                                        'cancelled' => ['label' => 'Cancelada', 'class' => 'status-badge-cancelled', 'icon' => '❌'],
                                        'no_show' => ['label' => 'No-show', 'class' => 'status-badge-no_show', 'icon' => '🚫'],
                                        'pending_refund' => ['label' => 'Devolución pendiente', 'class' => 'status-badge-pending_refund', 'icon' => '💸'],
                                    ];
                                    $current_status = $status_map[$res['status']] ?? ['label' => $res['status'], 'class' => 'status-badge-pending', 'icon' => '📌'];
                                ?>
                                <span class="reservation-status-badge <?= $current_status['class'] ?>" data-i18n>
                                    <?= $current_status['icon'] ?> <?= $current_status['label'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-secondary" onclick='openViewReservationModal(<?= json_encode($res, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'><span data-i18n>👁️ Ver</span></button>
                                    <?php if (in_array($res['status'], ['pending', 'confirmed'], true)): ?>
                                        <button class="btn btn-sm btn-success" onclick="quickCheckinReservation(<?= (int) $res['id'] ?>, '<?= htmlspecialchars($res['room_number'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>')"><span data-i18n>🏨 Check-in</span></button>
                                        <button class="btn btn-sm btn-danger" onclick="quickCancelReservation(<?= (int) $res['id'] ?>)"><span data-i18n>❌ Cancelar</span></button>
                                        <button class="btn btn-sm btn-warning" onclick="quickNoShowReservation(<?= (int) $res['id'] ?>)"><span data-i18n>🚫 No-show</span></button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: FICHA, AUDITORÍA Y DETALLE DE RESERVA -->
<div id="modal-view-reservation" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <button type="button" class="close" aria-label="Cerrar detalle de la reserva" onclick="closeModal('modal-view-reservation'); clearModalUrlParams();" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="view-res-title" style="color: #ffffff; margin-bottom: 1rem;"><span data-i18n>📜 Detalle de la Reserva</span></h3>
        
        <input type="hidden" id="view-res-id">
        <input type="hidden" id="view-res-room-number">

        <div class="card mb-3 p-3" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-color);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="font-bold text-muted"><span data-i18n>ESTADO ACTUAL:</span></span>
                <span id="view-res-status-badge"></span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <span class="font-bold text-muted"><span data-i18n>ANTICIPO ABONADO:</span></span>
                <span id="view-res-advance" class="font-bold text-success" style="font-size: 1.2rem;"></span>
            </div>
        </div>

        <div class="mb-3">
            <h4 class="mb-1 text-primary reservation-detail-heading"><span data-i18n>👤 Datos del Huésped</span></h4>
            <p class="mb-0 font-bold" id="view-res-guest-name" style="color: #ffffff; font-size: 1.05rem;"></p>
            <p class="text-muted mb-0" id="view-res-guest-doc"></p>
            <p class="text-muted mb-0" id="view-res-guest-phone"></p>
        </div>

        <hr style="border-color: var(--border-color);">

        <div class="mb-3">
            <h4 class="mb-1 text-primary reservation-detail-heading"><span data-i18n>🚪 Habitación & Tarifa</span></h4>
            <p class="mb-0 font-bold" id="view-res-room" style="color: #ffffff;"></p>
            <p class="text-muted mb-0" id="view-res-tariff"></p>
        </div>

        <hr style="border-color: var(--border-color);">

        <div class="mb-3">
            <h4 class="mb-1 text-primary reservation-detail-heading"><span data-i18n>🕒 Horario Reservado</span></h4>
            <p class="mb-0"><strong><span data-i18n>Entrada:</span></strong> <span id="view-res-checkin"></span></p>
            <p class="mb-0"><strong><span data-i18n>Salida Estimada:</span></strong> <span id="view-res-checkout"></span></p>
        </div>

        <div class="mb-3" id="view-res-notes-container" style="display: none;">
            <hr style="border-color: var(--border-color);">
            <h4 class="mb-1 text-primary reservation-detail-heading"><span data-i18n>📝 Notas / Requerimientos</span></h4>
            <p class="mb-0 fst-italic" id="view-res-notes" style="color: #94a3b8;"></p>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="border-top: 1px solid var(--border-color);">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modal-view-reservation'); clearModalUrlParams();"><span data-i18n>Cerrar</span></button>
            <div class="d-flex gap-2" id="view-res-actions">
                <button type="button" class="btn btn-danger" id="btn-modal-cancel-res" onclick="executeModalCancelReservation()"><span data-i18n>❌ Cancelar Reserva</span></button>
                <button type="button" class="btn btn-warning" id="btn-modal-no-show-res" onclick="executeModalNoShowReservation()"><span data-i18n>🚫 Registrar No-show</span></button>
                <button type="button" class="btn btn-success" id="btn-modal-checkin-res" onclick="executeModalCheckinReservation()"><span data-i18n>🏨 Ejecutar Check-In</span></button>
            </div>
        </div>
    </div>
</div>

<script>
    window.allReservationsCatalog = <?= json_encode($reservations ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<script src="/assets/js/pages/reservations.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
