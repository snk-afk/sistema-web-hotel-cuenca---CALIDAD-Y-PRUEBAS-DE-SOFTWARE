<?php
declare(strict_types=1);

$page_title = 'Limpieza y Mantenimiento';
$page_styles = ['/assets/css/pages/housekeeping.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><span data-i18n>🧹 Tareas de Limpieza y Mantenimiento</span></h2>
        <p class="text-muted"><span data-i18n>Tareas de Limpieza (Housekeeping) y Averías: gestión de turnos de aseo, reportes y liberación automática de habitaciones.</span></p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-warning" onclick="openModal('modal-create-task')"><span data-i18n>➕ Nueva Tarea / Avería</span></button>
        <a href="/" class="btn btn-primary"><span data-i18n>📊 Ir al Mapa de Habitaciones</span></a>
    </div>
</div>

<!-- 4 Metrics Cards -->
<div class="housekeeping-metrics-grid mb-3">
    <div class="housekeeping-metric-card">
        <div class="metric-icon bg-warning-soft">⏳</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Tareas Pendientes</span></span>
            <span class="metric-value" id="metric-tasks-pending">0</span>
        </div>
    </div>

    <div class="housekeeping-metric-card">
        <div class="metric-icon bg-primary-soft">🧼</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>En Progreso</span></span>
            <span class="metric-value" id="metric-tasks-progress">0</span>
        </div>
    </div>

    <div class="housekeeping-metric-card">
        <div class="metric-icon bg-danger-soft">🧹</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Habitaciones en Limpieza</span></span>
            <span class="metric-value" id="metric-rooms-cleaning">0</span>
        </div>
    </div>

    <div class="housekeeping-metric-card">
        <div class="metric-icon bg-success-soft">🔧</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>En Mantenimiento</span></span>
            <span class="metric-value" id="metric-rooms-maintenance">0</span>
        </div>
    </div>
</div>

<!-- Main Table Card with Tabs & Search -->
<div class="card">
    <div class="housekeeping-tabs-bar">
        <button class="tab-btn active" data-status="all" onclick="filterTasksByTab('all', this)"><span data-i18n>
            Todas </span><span class="tab-counter" id="tab-count-all">0</span>
        </button>
        <button class="tab-btn" data-status="pending" onclick="filterTasksByTab('pending', this)"><span data-i18n>
            ⏳ Pendientes </span><span class="tab-counter" id="tab-count-pending">0</span>
        </button>
        <button class="tab-btn" data-status="in_progress" onclick="filterTasksByTab('in_progress', this)"><span data-i18n>
            🧼 En Curso </span><span class="tab-counter" id="tab-count-progress">0</span>
        </button>
        <button class="tab-btn" data-status="completed" onclick="filterTasksByTab('completed', this)"><span data-i18n>
            ✅ Completadas </span><span class="tab-counter" id="tab-count-completed">0</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="reservations-filter-bar mb-3">
        <div class="search-box flex-1">
            <span class="search-icon">🔍</span>
            <label for="filter-tasks-input"><span data-i18n>Buscar tareas</span></label>
            <input type="text" id="filter-tasks-input" class="search-input" placeholder="Buscar por habitación, notas, tipo o prioridad..." onkeyup="filterTasksTable()" data-i18n-attrs="placeholder">
        </div>
    </div>

    <!-- Tasks Table -->
    <div class="table-responsive">
        <table class="table" id="table-housekeeping">
            <thead>
                <tr>
                    <th>#</th>
                    <th><span data-i18n>Habitación</span></th>
                    <th><span data-i18n>Tipo de Tarea</span></th>
                    <th><span data-i18n>Prioridad</span></th>
                    <th><span data-i18n>Estado</span></th>
                    <th><span data-i18n>Reporte / Notas</span></th>
                    <th><span data-i18n>Acciones</span></th>
                </tr>
            </thead>
            <tbody id="table-housekeeping-body">
                <tr><td colspan="7" class="text-center text-muted py-3"><span data-i18n>Cargando tareas de limpieza...</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: NUEVA TAREA / AVERÍA -->
<div id="modal-create-task" class="modal">
    <div class="modal-content" style="max-width: 540px;">
        <button type="button" class="close" aria-label="Cerrar formulario de tarea" onclick="closeModal('modal-create-task')" data-i18n-attrs="aria-label">&times;</button>
        <h3 style="color: #ffffff; margin-bottom: 1rem;"><span data-i18n>➕ Registrar Tarea / Reporte de Avería</span></h3>

        <form id="form-create-task" onsubmit="handleCreateTaskSubmit(event)">
            <div class="form-group">
                <label for="task-room-id"><span data-i18n>Habitación Destino *</span></label>
                <select id="task-room-id" class="form-control" required>
                    <option value="" data-i18n>Cargando habitaciones...</option>
                </select>
            </div>

            <div class="form-group">
                <label for="task-type"><span data-i18n>Tipo de Tarea *</span></label>
                <select id="task-type" class="form-control" required>
                    <option value="checkout_cleaning" data-i18n>🧹 Limpieza Post-Checkout</option>
                    <option value="deep_cleaning" data-i18n>🧼 Limpieza Profunda / Desinfección</option>
                    <option value="maintenance_repair" data-i18n>🔧 Reparación de Mantenimiento / Avería</option>
                    <option value="routine_inspection" data-i18n>🔍 Inspección de Rutina</option>
                </select>
            </div>

            <div class="form-group">
                <label for="task-priority"><span data-i18n>Nivel de Prioridad *</span></label>
                <select id="task-priority" class="form-control" required>
                    <option value="normal" data-i18n>⚪ Normal</option>
                    <option value="high" data-i18n>🟡 Alta</option>
                    <option value="urgent" data-i18n>🔴 Urgente / Bloqueante</option>
                    <option value="low" data-i18n>🔵 Baja</option>
                </select>
            </div>

            <div class="form-group">
                <label for="task-notes"><span data-i18n>Descripción / Observaciones del Trabajo:</span></label>
                <textarea id="task-notes" class="form-control" rows="3" placeholder="Ej: Grifería de ducha gotea, cambiar empaque..." data-i18n-attrs="placeholder"></textarea>
            </div>

            <button type="submit" id="btn-submit-task" class="btn btn-warning btn-block mt-3"><span data-i18n>💾 Asignar y Registrar Tarea</span></button>
        </form>
    </div>
</div>

<script src="/assets/js/pages/housekeeping.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
