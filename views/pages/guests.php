<?php
declare(strict_types=1);

$page_title = 'Maestro de Huéspedes';
$page_styles = ['/assets/css/pages/guests.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1><span data-i18n>🪪 Maestro de Huéspedes</span></h1>
        <p class="text-muted"><span data-i18n>Padrón central de clientes, historial de visitas y métricas de consumo acumulado.</span></p>
    </div>
    <button class="btn btn-primary" onclick="openCreateGuestModal()"><span data-i18n>➕ Nuevo Huésped</span></button>
</div>

<!-- Metrics Cards -->
<div class="guest-metrics-grid mb-3">
    <div class="guest-metric-card">
        <div class="metric-icon bg-primary-soft">👥</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Total Huéspedes</span></span>
            <span class="metric-value"><?= (int) ($metrics['total_guests'] ?? 0) ?></span>
        </div>
    </div>

    <div class="guest-metric-card">
        <div class="metric-icon bg-warning-soft">⭐</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Clientes Frecuentes / VIP</span></span>
            <span class="metric-value"><?= (int) ($metrics['vip_count'] ?? 0) ?></span>
        </div>
    </div>

    <div class="guest-metric-card">
        <div class="metric-icon bg-info-soft">🏨</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Visitas Registradas</span></span>
            <span class="metric-value"><?= (int) ($metrics['total_stays'] ?? 0) ?></span>
        </div>
    </div>

    <div class="guest-metric-card">
        <div class="metric-icon bg-success-soft">💳</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Facturación Acumulada</span></span>
            <span class="metric-value"><span data-i18n>S/ </span><?= number_format((float) ($metrics['total_spent'] ?? 0), 2) ?></span>
        </div>
    </div>
</div>

<!-- Guests Table Card -->
<div class="card">
    <div class="guests-filter-bar mb-3">
        <div class="search-box flex-1">
            <span class="search-icon">🔍</span>
            <label for="filter-guests-input"><span data-i18n>Buscar huéspedes</span></label>
            <input type="text" id="filter-guests-input" class="search-input" placeholder="Buscar por DNI/RUC, nombre del cliente, teléfono o notas..." onkeyup="filterGuestsTable()" data-i18n-attrs="placeholder">
        </div>
        <div class="d-flex gap-2">
            <label for="filter-guests-type"><span data-i18n>Filtrar por tipo de documento</span></label>
            <select id="filter-guests-type" class="form-control" onchange="filterGuestsTable()" style="width: auto;">
                <option value="" data-i18n>Todos los Documentos</option>
                <option value="DNI" data-i18n>Solo DNI</option>
                <option value="RUC" data-i18n>Solo RUC</option>
                <option value="CE" data-i18n>Carnet Extranjería</option>
                <option value="PASAPORTE" data-i18n>Pasaporte</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table" id="table-guests-directory">
            <caption class="guests-visually-hidden"><span data-i18n>Directorio de huéspedes registrados</span></caption>
            <thead>
                <tr>
                    <th scope="col"><span data-i18n>ID</span></th>
                    <th scope="col"><span data-i18n>Documento</span></th>
                    <th scope="col"><span data-i18n>Huésped / Razón Social</span></th>
                    <th scope="col"><span data-i18n>Contacto (Tel / Correo)</span></th>
                    <th scope="col"><span data-i18n>Visitas</span></th>
                    <th scope="col"><span data-i18n>Total Acumulado</span></th>
                    <th scope="col"><span data-i18n>Notas / Perfil</span></th>
                    <th scope="col"><span data-i18n>Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($guests)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4"><span data-i18n>No hay huéspedes registrados en el sistema.</span></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($guests as $g): ?>
                        <?php
                            $g_id = (int) $g['id'];
                            $g_doc_type = (string) ($g['document_type'] ?? 'DNI');
                            $g_doc_num = (string) ($g['document_number'] ?? '');
                            $g_name = (string) ($g['name'] ?? 'Huésped Registrado');
                            $g_phone = (string) ($g['phone'] ?? '');
                            $g_email = (string) ($g['email'] ?? '');
                            $g_address = (string) ($g['address'] ?? '');
                            $g_notes = (string) ($g['notes'] ?? '');
                            $g_stays = (int) ($g['stays_count'] ?? 0);
                            $g_spent = (float) ($g['total_spent'] ?? 0.0);
                            $is_vip = $g_stays >= 2 || str_contains(strtoupper($g_notes), 'VIP');
                        ?>
                        <tr class="guest-row-item" data-doc-type="<?= htmlspecialchars($g_doc_type, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-doc-num="<?= htmlspecialchars($g_doc_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-name="<?= htmlspecialchars($g_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-phone="<?= htmlspecialchars($g_phone, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-notes="<?= htmlspecialchars($g_notes, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
                            <td>#<?= $g_id ?></td>
                            <td>
                                <span class="badge badge-info"><?= htmlspecialchars($g_doc_type, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                <strong style="color: #38bdf8;"><?= htmlspecialchars($g_doc_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong>
                            </td>
                            <td>
                                <strong style="font-size: 1rem; color: #ffffff;"><?= htmlspecialchars($g_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong>
                                <?php if ($is_vip): ?>
                                    <span class="badge badge-warning" style="margin-left: 4px;"><span data-i18n>⭐ VIP</span></span>
                                <?php endif; ?>
                                <?php if ($g_address !== ''): ?>
                                    <div class="text-muted" style="font-size: 0.78rem;">📍 <?= htmlspecialchars($g_address, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div>📱 <?= $g_phone !== '' ? htmlspecialchars($g_phone, ENT_QUOTES | ENT_HTML5, 'UTF-8') : '<span class="text-muted">---</span>' ?></div>
                                <?php if ($g_email !== ''): ?>
                                    <div class="text-muted" style="font-size: 0.78rem;">✉️ <?= htmlspecialchars($g_email, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-secondary">🏨 <?= $g_stays ?><span data-i18n> Estancias</span></span>
                            </td>
                            <td>
                                <strong class="text-success" style="font-size: 1rem;"><span data-i18n>S/ </span><?= number_format($g_spent, 2) ?></strong>
                            </td>
                            <td>
                                <?php if ($g_notes !== ''): ?>
                                    <span class="guest-notes-tag" title="<?= htmlspecialchars($g_notes, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">📝 <?= htmlspecialchars(mb_strimwidth($g_notes, 0, 28, '...'), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                <?php else: ?>
                                    <span class="text-muted"><span data-i18n>Sin notas</span></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/reservas?search=<?= urlencode($g_doc_num) ?>" class="btn btn-sm btn-outline-info" title="Ver Historial de Reservas de este Huésped" data-i18n-attrs="title"><span data-i18n>📅 Reservas</span></a>
                                    <button class="btn btn-sm btn-outline-info" onclick="openGuestProfileModal(<?= $g_id ?>)"><span data-i18n>📜 Historial</span></button>
                                    <button class="btn btn-sm btn-secondary" data-i18n-attrs="aria-label" aria-label="Editar huésped <?= htmlspecialchars($g_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" onclick="openEditGuestModal(<?= $g_id ?>, '<?= htmlspecialchars($g_doc_type, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_doc_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_phone, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_email, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_address, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($g_notes, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>')">✏️</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL 1: CREAR / EDITAR HUÉSPED -->
<div id="modal-guest-form" class="modal">
    <div class="modal-content" style="max-width: 540px;">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-guest-form')" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="modal-guest-title"><span data-i18n>➕ Registrar Nuevo Huésped</span></h3>
        <form onsubmit="handleGuestFormSubmit(event)">
            <input type="hidden" id="guest-form-id">

            <div class="form-row d-flex gap-2">
                <div class="form-group flex-1">
                    <label for="guest-form-doc-type"><span data-i18n>Tipo Documento:</span></label>
                    <select id="guest-form-doc-type" class="form-control" onchange="toggleGuestModalDocType()">
                        <option value="DNI" data-i18n>DNI (8 dígitos)</option>
                        <option value="RUC" data-i18n>RUC (11 dígitos)</option>
                        <option value="CE" data-i18n>Carnet Extranjería</option>
                        <option value="PASAPORTE" data-i18n>Pasaporte</option>
                    </select>
                </div>
                <div class="form-group flex-1">
                    <label id="lbl-modal-doc-num" for="guest-form-doc-num"><span data-i18n>Número de Documento:</span></label>
                    <div class="d-flex gap-1">
                        <input type="text" id="guest-form-doc-num" class="form-control" placeholder="Ej: 74819203" required data-i18n-attrs="placeholder">
                        <button type="button" class="btn btn-secondary" aria-label="Consultar documento en RENIEC o SUNAT" onclick="lookupGuestDocumentInModal()" title="Consultar Padrón RENIEC/SUNAT" data-i18n-attrs="aria-label title">🔍</button>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label id="lbl-modal-name" for="guest-form-name"><span data-i18n>Nombre Completo / Razón Social:</span></label>
                <input type="text" id="guest-form-name" class="form-control" placeholder="Nombres y Apellidos" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-row d-flex gap-2">
                <div class="form-group flex-1">
                    <label for="guest-form-phone"><span data-i18n>Teléfono / Celular:</span></label>
                    <input type="tel" id="guest-form-phone" class="form-control" placeholder="Ej: 987654321" data-i18n-attrs="placeholder">
                </div>
                <div class="form-group flex-1">
                    <label for="guest-form-email"><span data-i18n>Correo Electrónico:</span></label>
                    <input type="email" id="guest-form-email" class="form-control" placeholder="cliente@correo.com" data-i18n-attrs="placeholder">
                </div>
            </div>

            <div class="form-group">
                <label for="guest-form-address"><span data-i18n>Dirección / Procedencia:</span></label>
                <input type="text" id="guest-form-address" class="form-control" placeholder="Ej: Av. Las Flores 123, Lima" data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="guest-form-notes"><span data-i18n>Notas Internas / Clasificación (VIP, Preferencias, etc.):</span></label>
                <input type="text" id="guest-form-notes" class="form-control" placeholder="Ej: Cliente VIP - solicita toallas extra" data-i18n-attrs="placeholder">
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3" id="btn-save-guest"><span data-i18n>Guardar Huésped</span></button>
        </form>
    </div>
</div>

<!-- MODAL 2: FICHA HISTÓRICA DEL HUÉSPED -->
<div id="modal-guest-profile" class="modal">
    <div class="modal-content" style="max-width: 680px;">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-guest-profile')" data-i18n-attrs="aria-label">&times;</button>
        <div class="profile-header mb-3 d-flex justify-content-between align-items-center">
            <div>
                <h3 id="profile-guest-name" style="color: #ffffff; margin-bottom: 4px;"><span data-i18n>Ficha del Huésped</span></h3>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge badge-info" id="profile-guest-doc"><span data-i18n>DNI: ---</span></span>
                    <span class="badge badge-secondary" id="profile-guest-phone">📱 ---</span>
                    <span class="badge badge-success" id="profile-guest-vip" style="display: none;"><span data-i18n>⭐ VIP</span></span>
                </div>
            </div>
            <button type="button" class="btn btn-outline-info" id="btn-profile-view-res" onclick="goToReservationsHistoryForGuest()"><span data-i18n>📅 Historial Reservas</span></button>
        </div>

        <div class="profile-stats-grid mb-3">
            <div class="profile-stat-box">
                <span class="stat-label"><span data-i18n>Total Visitas:</span></span>
                <strong class="stat-val" id="profile-total-visits">0</strong>
            </div>
            <div class="profile-stat-box">
                <span class="stat-label"><span data-i18n>Gasto Histórico:</span></span>
                <strong class="stat-val text-success" id="profile-total-spent"><span data-i18n>S/ 0.00</span></strong>
            </div>
            <div class="profile-stat-box">
                <span class="stat-label"><span data-i18n>Dirección:</span></span>
                <span class="stat-val" id="profile-guest-address" style="font-size: 0.85rem;">---</span>
            </div>
        </div>

        <h4 class="mb-2"><span data-i18n>📋 Historial Cronológico de Estancias</span></h4>
        <div class="table-responsive" style="max-height: 260px; overflow-y: auto;">
            <table class="data-table" id="table-guest-history">
                <caption class="guests-visually-hidden"><span data-i18n>Historial cronológico de estancias del huésped</span></caption>
                <thead>
                    <tr>
                        <th scope="col"><span data-i18n>ID</span></th>
                        <th scope="col"><span data-i18n>Habitación</span></th>
                        <th scope="col"><span data-i18n>Categoría</span></th>
                        <th scope="col"><span data-i18n>Ingreso</span></th>
                        <th scope="col"><span data-i18n>Salida</span></th>
                        <th scope="col"><span data-i18n>Tarifa</span></th>
                        <th scope="col"><span data-i18n>Monto</span></th>
                        <th scope="col"><span data-i18n>Estado</span></th>
                    </tr>
                </thead>
                <tbody id="guest-history-body">
                    <tr><td colspan="8" class="text-center text-muted"><span data-i18n>Cargando historial...</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="/assets/js/pages/guests.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
