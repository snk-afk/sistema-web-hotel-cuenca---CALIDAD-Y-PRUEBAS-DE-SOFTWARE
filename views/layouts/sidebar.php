<?php
declare(strict_types=1);

$active = $active_menu ?? '';
?>
<div class="ns-nav__backdrop"></div>
<nav class="ns-nav" id="main-nav">
    <ul class="ns-nav__list">
        <li class="ns-nav__item <?= $active === 'dashboard' ? 'ns-nav__item--active' : '' ?>">
            <a href="/" class="ns-nav__link <?= $active === 'dashboard' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">📊</span><span data-i18n> Mapa de Habitaciones
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'rooms' ? 'ns-nav__item--active' : '' ?>">
            <a href="/habitaciones" class="ns-nav__link <?= $active === 'rooms' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">🚪</span><span data-i18n> Habitaciones y Tarifas
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'guests' ? 'ns-nav__item--active' : '' ?>">
            <a href="/huespedes" class="ns-nav__link <?= $active === 'guests' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">🪪</span><span data-i18n> Maestro de Huéspedes
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'reservations' ? 'ns-nav__item--active' : '' ?>">
            <a href="/reservas" class="ns-nav__link <?= $active === 'reservations' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">📅</span><span data-i18n> Reservas
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'folios' ? 'ns-nav__item--active' : '' ?>">
            <a href="/folios" class="ns-nav__link <?= $active === 'folios' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">📋</span><span data-i18n> Cuentas / Folios
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'store' ? 'ns-nav__item--active' : '' ?>">
            <a href="/tienda" class="ns-nav__link <?= $active === 'store' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">🛒</span><span data-i18n> POS Tienda
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'cashbox' ? 'ns-nav__item--active' : '' ?>">
            <a href="/caja" class="ns-nav__link <?= $active === 'cashbox' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">💵</span><span data-i18n> Caja Chica y Turnos
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'housekeeping' ? 'ns-nav__item--active' : '' ?>">
            <a href="/limpieza" class="ns-nav__link <?= $active === 'housekeeping' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">🧹</span><span data-i18n> Limpieza y Averías
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'users' ? 'ns-nav__item--active' : '' ?>">
            <a href="/usuarios" class="ns-nav__link <?= $active === 'users' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">👤</span><span data-i18n> Usuarios & Auditoría
            </span></a>
        </li>
        <li class="ns-nav__item <?= $active === 'reports' ? 'ns-nav__item--active' : '' ?>">
            <a href="/reportes" class="ns-nav__link <?= $active === 'reports' ? 'active' : '' ?>">
                <span class="ns-nav__link-icon">📈</span><span data-i18n> Reportes Ejecutivos
            </span></a>
        </li>
    </ul>
</nav>
<main class="app-content">
