<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <script src="/assets/js/core/i18n.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n>Iniciar Sesión - CS-Hotel System</title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/accessibility.css">
    <link rel="stylesheet" href="/assets/css/components/modal.css">
    <link rel="stylesheet" href="/assets/css/pages/login.css">
</head>
<body class="login-body">
<main class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1><span data-i18n>🏨 CS-Hotel System</span></h1>
            <p><span data-i18n>Acceso al Sistema de Gestión Hotelera</span></p>
        </div>

        <?php if (isset($error_message) && $error_message !== ''): ?>
            <div class="alert alert-danger" data-i18n><?= htmlspecialchars($error_message, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
        <?php endif; ?>

        <div id="login-alert" class="alert alert-danger" style="display: none;"></div>

        <form id="form-login" action="/login" method="POST" onsubmit="handleLoginSubmit(event)">
            <div class="form-group">
                <label for="username"><span data-i18n>Usuario:</span></label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Usuario" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="password"><span data-i18n>Contraseña:</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block"><span data-i18n>🔓 Iniciar Sesión</span></button>
        </form>
    </div>
</main>

<script src="/assets/js/core/api.js"></script>
<script src="/assets/js/pages/login.js"></script>
<script src="/assets/js/components/accessibility.js"></script>
</body>
</html>
