<?php
declare(strict_types=1);

$page_title = 'Usuarios y Roles';
$page_styles = ['/assets/css/pages/users.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><span data-i18n>👤 Usuarios, Roles y Bitácora de Auditoría</span></h2>
        <p class="text-muted"><span data-i18n>Usuarios del Sistema, Permisos (RBAC) y Seguridad: gestión de credenciales, roles y control de accesos.</span></p>
    </div>
    <div>
        <button class="btn btn-primary" onclick="openModal('modal-create-user')"><span data-i18n>➕ Nuevo Usuario</span></button>
    </div>
</div>

<!-- 3 Metrics Cards -->
<div class="users-metrics-grid mb-3">
    <div class="users-metric-card">
        <div class="metric-icon bg-primary-soft">👥</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Usuarios Registrados</span></span>
            <span class="metric-value" id="metric-users-total">0</span>
        </div>
    </div>

    <div class="users-metric-card">
        <div class="metric-icon bg-success-soft">🟢</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Usuarios Activos</span></span>
            <span class="metric-value text-success" id="metric-users-active">0</span>
        </div>
    </div>

    <div class="users-metric-card">
        <div class="metric-icon bg-warning-soft">🛡️</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Roles del Sistema</span></span>
            <span class="metric-value" id="metric-roles-total">4</span>
        </div>
    </div>
</div>

<!-- Main Table Card with Search -->
<div class="card">
    <!-- Search Bar -->
    <div class="reservations-filter-bar mb-3">
        <div class="search-box flex-1">
            <span class="search-icon">🔍</span>
            <label for="filter-users-input"><span data-i18n>Buscar usuarios</span></label>
            <input type="text" id="filter-users-input" class="search-input" placeholder="Buscar usuario por nombre, login, correo o rol..." onkeyup="filterUsersTable()" data-i18n-attrs="placeholder">
        </div>
    </div>

    <!-- Users Table -->
    <div class="table-responsive">
        <table class="table" id="table-users">
            <thead>
                <tr>
                    <th>#</th>
                    <th><span data-i18n>Usuario (Login)</span></th>
                    <th><span data-i18n>Nombre Completo</span></th>
                    <th><span data-i18n>Correo Electrónico</span></th>
                    <th><span data-i18n>Rol de Acceso</span></th>
                    <th><span data-i18n>Estado</span></th>
                </tr>
            </thead>
            <tbody id="table-users-body">
                <tr><td colspan="6" class="text-center text-muted py-3"><span data-i18n>Cargando usuarios del sistema...</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: CREAR USUARIO -->
<div id="modal-create-user" class="modal">
    <div class="modal-content" style="max-width: 520px;">
        <button type="button" class="close" aria-label="Cerrar formulario de nuevo usuario" onclick="closeModal('modal-create-user')" data-i18n-attrs="aria-label">&times;</button>
        <h3 style="color: #ffffff; margin-bottom: 1rem;"><span data-i18n>➕ Registrar Nuevo Usuario</span></h3>

        <form id="form-create-user" onsubmit="handleCreateUserSubmit(event)">
            <div class="form-group">
                <label for="user-fullname"><span data-i18n>Nombre Completo *</span></label>
                <input type="text" id="user-fullname" class="form-control" placeholder="Ej: Carlos Mendoza Ramos" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label for="user-username"><span data-i18n>Nombre de Usuario (Login) *</span></label>
                    <input type="text" id="user-username" class="form-control" placeholder="Ej: cmendoza" required data-i18n-attrs="placeholder">
                </div>
                <div class="form-group">
                    <label for="user-role-id"><span data-i18n>Rol del Sistema *</span></label>
                    <select id="user-role-id" class="form-control" required>
                        <option value="1" data-i18n>🛡️ Administrador</option>
                        <option value="2" selected data-i18n>🔑 Recepcionista</option>
                        <option value="3" data-i18n>🧹 Limpieza / Housekeeping</option>
                        <option value="4" data-i18n>🔧 Mantenimiento</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="user-email"><span data-i18n>Correo Electrónico *</span></label>
                <input type="email" id="user-email" class="form-control" placeholder="Ej: cmendoza@cshotel.com" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="user-password"><span data-i18n>Contraseña de Acceso *</span></label>
                <input type="password" id="user-password" class="form-control" placeholder="••••••••" required minlength="6">
            </div>

            <button type="submit" id="btn-submit-user" class="btn btn-primary btn-block mt-3"><span data-i18n>💾 Crear Usuario y Asignar Rol</span></button>
        </form>
    </div>
</div>

<script src="/assets/js/pages/users.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
