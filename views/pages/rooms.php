<?php
declare(strict_types=1);

$page_title = 'Administración de Habitaciones';
$page_styles = ['/assets/css/pages/rooms.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><span data-i18n>🏨 Gestión de Habitaciones y Tarifas</span></h2>
        <p class="text-muted"><span data-i18n>Control integral de habitaciones, categorías y tarifas por categoría.</span></p>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="card p-0 mb-3">
    <div class="drawer-tabs rooms-nav-tabs">
        <button class="drawer-tab active" id="btn-tab-rooms" onclick="switchRoomsModuleTab('tab-rooms-list', this)"><span data-i18n>🏨 Habitaciones (</span><?= count($rooms) ?>)</button>
        <button class="drawer-tab" id="btn-tab-cats" onclick="switchRoomsModuleTab('tab-categories-list', this)"><span data-i18n>🏷️ Categorías (</span><?= count($categories) ?>)</button>
        <button class="drawer-tab" id="btn-tab-tariffs" onclick="switchRoomsModuleTab('tab-tariffs-list', this)"><span data-i18n>💵 Tarifas & Precios (</span><?= count($tariffs) ?>)</button>
    </div>
</div>

<!-- TAB 1: HABITACIONES -->
<div id="tab-rooms-list" class="rooms-tab-content active">
    <div class="card">
        <div class="rooms-filter-bar mb-3">
            <div class="search-box flex-1">
                <span class="search-icon">🔍</span>
                <label for="filter-rooms-input"><span data-i18n>Buscar habitaciones</span></label>
                <input type="text" id="filter-rooms-input" class="search-input" placeholder="Buscar por número de habitación, piso o categoría..." onkeyup="filterRoomsTable()" data-i18n-attrs="placeholder">
            </div>
            <div class="d-flex gap-2">
                <label for="filter-rooms-category"><span data-i18n>Filtrar habitaciones por categoría</span></label>
                <select id="filter-rooms-category" class="form-control" onchange="filterRoomsTable()" style="width: auto;">
                    <option value="" data-i18n>Todas las Categorías</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"><?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" onclick="openCreateRoomModal()"><span data-i18n>➕ Nueva Habitación</span></button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="table-rooms-inventory">
                <thead>
                    <tr>
                        <th><span data-i18n>ID</span></th>
                        <th><span data-i18n>N° Habitación</span></th>
                        <th><span data-i18n>Piso / Nivel</span></th>
                        <th><span data-i18n>Categoría</span></th>
                        <th><span data-i18n>Estado Operativo</span></th>
                        <th><span data-i18n>Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                        <?php
                            $r_id = (int) ($room['id'] ?? 0);
                            $r_num = (string) ($room['number'] ?? '');
                            $r_floor = (string) ($room['floor'] ?? '1');
                            $r_cat_name = (string) ($room['category'] ?? $room['category_name'] ?? 'General');
                            $r_cat_id = (int) ($room['room_category_id'] ?? 1);
                            $r_status = (string) ($room['status'] ?? 'free');
                            $r_desc = (string) ($room['description'] ?? '');
                        ?>
                        <tr class="room-row-item" data-number="<?= htmlspecialchars($r_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-floor="<?= htmlspecialchars($r_floor, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-category="<?= htmlspecialchars($r_cat_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" data-status="<?= htmlspecialchars($r_status, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
                            <td>#<?= $r_id ?></td>
                            <td><strong style="font-size: 1.05rem; color: #ffffff;"><span data-i18n>Hab. </span><?= htmlspecialchars($r_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong></td>
                            <td><span data-i18n>Piso </span><?= htmlspecialchars($r_floor, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></td>
                            <td><span class="category-chip">🏷️ <?= htmlspecialchars($r_cat_name, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span></td>
                            <td>
                                <?php if ($r_status === 'free'): ?>
                                    <span class="badge badge-success"><span data-i18n>🟢 LIBRE</span></span>
                                <?php elseif ($r_status === 'occupied'): ?>
                                    <span class="badge badge-primary"><span data-i18n>🔵 OCUPADA</span></span>
                                <?php elseif ($r_status === 'cleaning'): ?>
                                    <span class="badge badge-warning"><span data-i18n>🧹 LIMPIEZA</span></span>
                                <?php elseif ($r_status === 'maintenance'): ?>
                                    <span class="badge badge-secondary"><span data-i18n>🔧 AVERÍA</span></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?= strtoupper($r_status) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/reservas?search=<?= urlencode($r_num) ?>" class="btn btn-sm btn-outline-info" title="Ver Historial de Reservas de esta Habitación" data-i18n-attrs="title"><span data-i18n>📅 Reservas</span></a>
                                    <button class="btn btn-sm btn-secondary" onclick="openEditRoomModal(<?= $r_id ?>, '<?= htmlspecialchars($r_num, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($r_floor, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', <?= $r_cat_id ?>, '<?= htmlspecialchars($r_desc, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>')"><span data-i18n>✏️ Editar</span></button>
                                    <?php if ($r_status !== 'maintenance'): ?>
                                        <button class="btn btn-sm btn-outline-warning" onclick="setRoomMaintenance(<?= $r_id ?>)"><span data-i18n>🛠️ Avería</span></button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-success" onclick="releaseRoomMaintenance(<?= $r_id ?>)"><span data-i18n>✨ Habilitar</span></button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 2: CATEGORÍAS -->
<div id="tab-categories-list" class="rooms-tab-content" style="display: none;">
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="search-box" style="max-width: 400px;">
                <span class="search-icon">🔍</span>
                <label for="filter-cats-input"><span data-i18n>Buscar categorías</span></label>
                <input type="text" id="filter-cats-input" class="search-input" placeholder="Buscar categoría..." onkeyup="filterCategoriesTable()" data-i18n-attrs="placeholder">
            </div>
            <button class="btn btn-primary" onclick="openCreateCategoryModal()"><span data-i18n>➕ Nueva Categoría</span></button>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="table-categories">
                <thead>
                    <tr>
                        <th><span data-i18n>ID</span></th>
                        <th><span data-i18n>Nombre de Categoría</span></th>
                        <th><span data-i18n>Descripción</span></th>
                        <th><span data-i18n>Habitaciones Asociadas</span></th>
                        <th><span data-i18n>Estado</span></th>
                        <th><span data-i18n>Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr class="category-row-item">
                            <td>#<?= $cat['id'] ?></td>
                            <td><strong style="font-size: 1.05rem; color: #ffffff;"><?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($cat['description'] ?? '---', ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></td>
                            <td><span class="badge badge-info"><?= $cat['rooms_count'] ?? 0 ?><span data-i18n> Habitaciones</span></span></td>
                            <td>
                                <?php if (!empty($cat['is_active'])): ?>
                                    <span class="badge badge-success"><span data-i18n>ACTIVA</span></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><span data-i18n>INACTIVA</span></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-secondary" onclick="openEditCategoryModal(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', '<?= htmlspecialchars($cat['description'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', <?= !empty($cat['is_active']) ? 1 : 0 ?>)"><span data-i18n>✏️ Editar</span></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 3: TARIFAS -->
<div id="tab-tariffs-list" class="rooms-tab-content" style="display: none;">
    <div class="card">
        <div class="rooms-filter-bar mb-3">
            <div class="search-box flex-1">
                <span class="search-icon">🔍</span>
                <label for="filter-tariffs-input"><span data-i18n>Buscar tarifas</span></label>
                <input type="text" id="filter-tariffs-input" class="search-input" placeholder="Buscar tarifa o precio..." onkeyup="filterTariffsTable()" data-i18n-attrs="placeholder">
            </div>
            <button class="btn btn-primary" onclick="openCreateTariffModal()"><span data-i18n>➕ Nueva Tarifa</span></button>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="table-tariffs">
                <thead>
                    <tr>
                        <th><span data-i18n>ID</span></th>
                        <th><span data-i18n>Categoría</span></th>
                        <th><span data-i18n>Nombre de Tarifa</span></th>
                        <th><span data-i18n>Duración</span></th>
                        <th><span data-i18n>Precio Base</span></th>
                        <th><span data-i18n>Estado</span></th>
                        <th><span data-i18n>Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tariffs as $tariff): ?>
                        <tr class="tariff-row-item">
                            <td>#<?= $tariff['id'] ?></td>
                            <td><span class="category-chip">🏷️ <?= htmlspecialchars($tariff['category_name'] ?? 'General', ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span></td>
                            <td><strong><?= htmlspecialchars($tariff['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></strong></td>
                            <td><span class="badge badge-secondary">⏱️ <?= $tariff['duration_hours'] ?><span data-i18n> Horas</span></span></td>
                            <td><strong class="text-success" style="font-size: 1.05rem;"><span data-i18n>S/ </span><?= number_format((float) $tariff['price'], 2) ?></strong></td>
                            <td>
                                <?php if (!empty($tariff['is_active'])): ?>
                                    <span class="badge badge-success"><span data-i18n>ACTIVA</span></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><span data-i18n>INACTIVA</span></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-secondary" onclick="openEditTariffModal(<?= $tariff['id'] ?>, <?= $tariff['room_category_id'] ?>, '<?= htmlspecialchars($tariff['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>', <?= $tariff['duration_hours'] ?>, <?= $tariff['price'] ?>, <?= !empty($tariff['is_active']) ? 1 : 0 ?>)"><span data-i18n>✏️ Editar</span></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL 1: CREAR / EDITAR HABITACIÓN -->
<div id="modal-room-form" class="modal">
    <div class="modal-content">
        <button type="button" class="close" aria-label="Cerrar formulario" onclick="closeModal('modal-room-form')" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="modal-room-title"><span data-i18n>➕ Registrar Nueva Habitación</span></h3>
        <form onsubmit="handleRoomFormSubmit(event)">
            <input type="hidden" id="room-form-id">

            <div class="form-group">
                <label for="room-form-number"><span data-i18n>Número de Habitación:</span></label>
                <input type="text" id="room-form-number" class="form-control" placeholder="Ej: 101, 204, 305" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="room-form-floor"><span data-i18n>Piso / Nivel:</span></label>
                <input type="text" id="room-form-floor" class="form-control" placeholder="Ej: 1, 2, 3" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="room-form-category-id"><span data-i18n>Categoría de Habitación:</span></label>
                <select id="room-form-category-id" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="room-form-description"><span data-i18n>Descripción / Características (Opcional):</span></label>
                <input type="text" id="room-form-description" class="form-control" placeholder="Ej: Cama King, vista a la calle, TV 55'" data-i18n-attrs="placeholder">
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3" id="btn-save-room"><span data-i18n>Guardar Habitación</span></button>
        </form>
    </div>
</div>

<!-- MODAL 2: CREAR / EDITAR CATEGORÍA -->
<div id="modal-category-form" class="modal">
    <div class="modal-content">
        <button type="button" class="close" aria-label="Cerrar formulario" onclick="closeModal('modal-category-form')" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="modal-cat-title"><span data-i18n>🏷️ Registrar Nueva Categoría</span></h3>
        <form onsubmit="handleCategoryFormSubmit(event)">
            <input type="hidden" id="cat-form-id">

            <div class="form-group">
                <label for="cat-form-name"><span data-i18n>Nombre de la Categoría:</span></label>
                <input type="text" id="cat-form-name" class="form-control" placeholder="Ej: Matrimonial Deluxe" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="cat-form-desc"><span data-i18n>Descripción:</span></label>
                <input type="text" id="cat-form-desc" class="form-control" placeholder="Detalles o equipamiento de esta categoría" data-i18n-attrs="placeholder">
            </div>

            <div class="form-group" id="group-cat-active" style="display: none;">
                <label for="cat-form-active"><span data-i18n>Estado:</span></label>
                <select id="cat-form-active" class="form-control">
                    <option value="1" data-i18n>Activa</option>
                    <option value="0" data-i18n>Inactiva</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3" id="btn-save-cat"><span data-i18n>Guardar Categoría</span></button>
        </form>
    </div>
</div>

<!-- MODAL 3: CREAR / EDITAR TARIFA -->
<div id="modal-tariff-form" class="modal">
    <div class="modal-content">
        <button type="button" class="close" aria-label="Cerrar formulario" onclick="closeModal('modal-tariff-form')" data-i18n-attrs="aria-label">&times;</button>
        <h3 id="modal-tariff-title"><span data-i18n>💵 Registrar Nueva Tarifa</span></h3>
        <form onsubmit="handleTariffFormSubmit(event)">
            <input type="hidden" id="tariff-form-id">

            <div class="form-group">
                <label for="tariff-form-cat-id"><span data-i18n>Categoría Asociada:</span></label>
                <select id="tariff-form-cat-id" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tariff-form-name"><span data-i18n>Nombre de la Tarifa:</span></label>
                <input type="text" id="tariff-form-name" class="form-control" placeholder="Ej: Tarifa Noche, Estándar 12h" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="tariff-form-hours"><span data-i18n>Duración en Horas:</span></label>
                <input type="number" id="tariff-form-hours" class="form-control" value="12" min="1" max="72" required>
            </div>

            <div class="form-group">
                <label for="tariff-form-price"><span data-i18n>Precio Base Oficial (S/):</span></label>
                <input type="number" step="0.50" id="tariff-form-price" class="form-control" value="45.00" min="1" required>
            </div>

            <div class="form-group" id="group-tariff-active" style="display: none;">
                <label for="tariff-form-active"><span data-i18n>Estado:</span></label>
                <select id="tariff-form-active" class="form-control">
                    <option value="1" data-i18n>Activa</option>
                    <option value="0" data-i18n>Inactiva</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3" id="btn-save-tariff"><span data-i18n>Guardar Tarifa</span></button>
        </form>
    </div>
</div>

<script src="/assets/js/pages/rooms.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
