(function () {
    'use strict';

    const STORAGE_KEY = 'cs-hotel-accessibility';
    const DEFAULTS = Object.freeze({
        theme: 'dark',
        fontScale: 100,
        highContrast: false,
        reducedMotion: false,
        highlightLinks: false,
        textSpacing: false,
        colorVision: 'original'
    });
    const COLOR_VISION_MODES = Object.freeze(['original', 'protanopia', 'deuteranopia', 'tritanopia', 'accessible']);
    const FONT_STEP = 10;
    const MIN_FONT_SCALE = 80;
    const MAX_FONT_SCALE = 150;

    let preferences = loadPreferences();
    let panel;
    let trigger;
    let lastFocusedElement;

    function loadPreferences() {
        try {
            const saved = JSON.parse(window.localStorage.getItem(STORAGE_KEY) || '{}');
            const colorVision = COLOR_VISION_MODES.includes(saved.colorVision) ? saved.colorVision : 'original';
            return {
                ...DEFAULTS,
                ...saved,
                theme: saved.theme === 'light' ? 'light' : 'dark',
                fontScale: Math.min(MAX_FONT_SCALE, Math.max(MIN_FONT_SCALE, Number(saved.fontScale) || 100)),
                colorVision
            };
        } catch {
            return { ...DEFAULTS };
        }
    }

    function savePreferences() {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(preferences));
        } catch {
            // la accesibilidad sigue funcionando aunque el almacenamiento esté bloqueado
        }
    }

    function applyPreferences() {
        const root = document.documentElement;
        root.dataset.a11yTheme = preferences.theme;
        root.style.setProperty('--a11y-font-scale', `${preferences.fontScale / 100}`);
        root.classList.toggle('a11y-high-contrast', preferences.highContrast);
        root.classList.toggle('a11y-reduced-motion', preferences.reducedMotion);
        root.classList.toggle('a11y-highlight-links', preferences.highlightLinks);
        root.classList.toggle('a11y-text-spacing', preferences.textSpacing);
        root.dataset.a11yColorVision = preferences.colorVision;
        root.style.colorScheme = preferences.theme;
        decorateRoomStatuses();
        updateControls();
    }

    function decorateRoomStatuses(scope = document) {
        const selectors = '.badge-status, .ns-drawer__badge, .ns-room-modal__badge, .room-row-item .badge';
        scope.querySelectorAll(selectors).forEach(function (badge) {
            const label = HotelI18n.sourceText(badge).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase();
            let status = '';
            if (label.includes('TIEMPO CUMPLIDO') || label.includes('VENCID')) status = 'overdue';
            else if (label.includes('AVERIA') || label.includes('MANTENIMIENTO')) status = 'maintenance';
            else if (label.includes('LIMPIEZA')) status = 'cleaning';
            else if (label.includes('OCUPAD')) status = 'occupied';
            else if (label.includes('RESERVAD')) status = 'reserved';
            else if (label.includes('LIBRE')) status = 'free';
            if (status) badge.dataset.a11yRoomStatus = status;
        });
    }

    function createToggle(id, label, description) {
        return `
            <button type="button" class="a11y-option" id="${id}" data-a11y-toggle aria-pressed="false">
                <span class="a11y-option__text">
                    <span class="a11y-option__label" data-i18n>${label}</span>
                    <span class="a11y-option__description" data-i18n>${description}</span>
                </span>
                <span class="a11y-switch" aria-hidden="true"><span></span></span>
            </button>`;
    }

    function buildComponent() {
        const container = document.createElement('div');
        container.className = 'a11y-widget';
        container.innerHTML = `
            <button type="button" class="a11y-trigger" aria-label="Abrir menú de accesibilidad" aria-expanded="false" aria-controls="a11y-panel" data-i18n-attrs="aria-label">
                <span aria-hidden="true">♿</span>
            </button>
            <section class="a11y-panel" id="a11y-panel" role="dialog" aria-modal="false" aria-labelledby="a11y-title" hidden>
                <div class="a11y-panel__header">
                    <div>
                        <h2 id="a11y-title"><span data-i18n>Accesibilidad</span></h2>
                        <p><span data-i18n>Personaliza la visualización del sistema.</span></p>
                    </div>
                    <button type="button" class="a11y-close" aria-label="Cerrar menú de accesibilidad" data-i18n-attrs="aria-label">×</button>
                </div>
                <div class="a11y-panel__content">
                    <div class="a11y-language">
                        <label for="a11y-language" data-i18n>Idioma de la interfaz</label>
                        <select id="a11y-language" class="form-control" translate="no">
                            <option value="es" lang="es">Español</option>
                            <option value="en" lang="en">English</option>
                            <option value="fr" lang="fr">Français</option>
                        </select>
                    </div>
                    ${createToggle('a11y-theme', 'Tema claro', 'Alternar entre modo oscuro y claro')}
                    <div class="a11y-font-control" role="group" aria-labelledby="a11y-font-label">
                        <span id="a11y-font-label" class="a11y-option__text">
                            <span class="a11y-option__label"><span data-i18n>Tamaño del texto</span></span>
                            <span class="a11y-option__description"><span data-i18n>Entre 80% y 150%</span></span>
                        </span>
                        <span class="a11y-font-control__actions">
                            <button type="button" id="a11y-font-decrease" aria-label="Disminuir tamaño del texto" data-i18n-attrs="aria-label"><span data-i18n>A−</span></button>
                            <output id="a11y-font-value" aria-live="polite">100%</output>
                            <button type="button" id="a11y-font-increase" aria-label="Aumentar tamaño del texto" data-i18n-attrs="aria-label"><span data-i18n>A+</span></button>
                        </span>
                    </div>
                    ${createToggle('a11y-contrast', 'Alto contraste', 'Aumentar la diferencia entre texto y fondo')}
                    ${createToggle('a11y-motion', 'Reducir animaciones', 'Desactivar transiciones y movimientos')}
                    ${createToggle('a11y-links', 'Resaltar enlaces', 'Subrayar y distinguir los enlaces')}
                    ${createToggle('a11y-spacing', 'Espaciado de texto', 'Ampliar letras, palabras y líneas')}
                    <fieldset class="a11y-color-vision" id="a11y-color-vision">
                        <legend><span data-i18n>Visión del color</span></legend>
                        <p><span data-i18n>Paletas de estado con símbolos y texto redundantes.</span></p>
                        <label for="a11y-color-original"><input type="radio" id="a11y-color-original" name="a11y-color-vision" value="original"> <span><span data-i18n>Colores originales</span></span></label>
                        <label for="a11y-color-protanopia"><input type="radio" id="a11y-color-protanopia" name="a11y-color-vision" value="protanopia"> <span><span data-i18n>Paleta para protanopia</span></span></label>
                        <label for="a11y-color-deuteranopia"><input type="radio" id="a11y-color-deuteranopia" name="a11y-color-vision" value="deuteranopia"> <span><span data-i18n>Paleta para deuteranopia</span></span></label>
                        <label for="a11y-color-tritanopia"><input type="radio" id="a11y-color-tritanopia" name="a11y-color-vision" value="tritanopia"> <span><span data-i18n>Paleta para tritanopia</span></span></label>
                        <label for="a11y-color-accessible"><input type="radio" id="a11y-color-accessible" name="a11y-color-vision" value="accessible"> <span><span data-i18n>Accesible general</span></span></label>
                    </fieldset>
                    <button type="button" class="a11y-reset" id="a11y-reset"><span data-i18n>Restablecer configuración</span></button>
                    <p class="a11y-status" id="a11y-status" role="status" aria-live="polite"></p>
                </div>
            </section>`;
        document.body.appendChild(container);

        panel = container.querySelector('.a11y-panel');
        trigger = container.querySelector('.a11y-trigger');
        bindEvents(container);
        decorateRoomStatuses();
        const statusObserver = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                const target = mutation.target instanceof Element ? mutation.target : mutation.target.parentElement;
                if (target) decorateRoomStatuses(target.closest('.ns-room-modal, .ns-drawer, .room-card, .room-row-item') || target);
            });
        });
        statusObserver.observe(document.body, { childList: true, subtree: true, characterData: true });
    }

    function bindEvents(container) {
        const languageControl = container.querySelector('#a11y-language');
        languageControl.value = HotelI18n.language;
        languageControl.addEventListener('change', async function () {
            try {
                await HotelI18n.setLanguage(languageControl.value);
            } catch {
                languageControl.value = HotelI18n.language;
                HotelI18n.setText(document.getElementById('a11y-status'), HotelI18n.message('No se pudo cargar el idioma. Inténtelo nuevamente.'));
            }
        });
        document.addEventListener('hotel:languagechange', function () {
            languageControl.value = HotelI18n.language;
        });
        trigger.addEventListener('click', openPanel);
        container.querySelector('.a11y-close').addEventListener('click', closePanel);
        container.querySelector('#a11y-theme').addEventListener('click', function () {
            preferences.theme = preferences.theme === 'dark' ? 'light' : 'dark';
            commit('Tema actualizado.');
        });
        bindBooleanToggle(container, '#a11y-contrast', 'highContrast');
        bindBooleanToggle(container, '#a11y-motion', 'reducedMotion');
        bindBooleanToggle(container, '#a11y-links', 'highlightLinks');
        bindBooleanToggle(container, '#a11y-spacing', 'textSpacing');
        container.querySelectorAll('input[name="a11y-color-vision"]').forEach(function (control) {
            control.addEventListener('change', function () {
                if (!COLOR_VISION_MODES.includes(control.value)) return;
                preferences.colorVision = control.value;
                commit(HotelI18n.message('Visión del color: {0}.', [HotelI18n.message(HotelI18n.sourceText(control.parentElement).trim())]));
            });
        });

        container.querySelector('#a11y-font-decrease').addEventListener('click', function () {
            preferences.fontScale = Math.max(MIN_FONT_SCALE, preferences.fontScale - FONT_STEP);
            commit(`Tamaño del texto: ${preferences.fontScale}%.`);
        });
        container.querySelector('#a11y-font-increase').addEventListener('click', function () {
            preferences.fontScale = Math.min(MAX_FONT_SCALE, preferences.fontScale + FONT_STEP);
            commit(`Tamaño del texto: ${preferences.fontScale}%.`);
        });
        container.querySelector('#a11y-reset').addEventListener('click', function () {
            preferences = { ...DEFAULTS };
            commit('Configuración de accesibilidad restablecida.');
        });

        panel.addEventListener('keydown', handlePanelKeydown);
        document.addEventListener('pointerdown', function (event) {
            if (!panel.hidden && !container.contains(event.target)) closePanel(false);
        });
    }

    function bindBooleanToggle(container, selector, property) {
        container.querySelector(selector).addEventListener('click', function () {
            preferences[property] = !preferences[property];
            commit('Preferencia actualizada.');
        });
    }

    function commit(message) {
        applyPreferences();
        savePreferences();
        const status = document.getElementById('a11y-status');
        if (status) HotelI18n.setText(status, HotelI18n.message(message));
    }

    function updateControls() {
        if (!panel) return;
        setPressed('a11y-theme', preferences.theme === 'light');
        setPressed('a11y-contrast', preferences.highContrast);
        setPressed('a11y-motion', preferences.reducedMotion);
        setPressed('a11y-links', preferences.highlightLinks);
        setPressed('a11y-spacing', preferences.textSpacing);
        const colorVisionControl = panel.querySelector(`input[name="a11y-color-vision"][value="${preferences.colorVision}"]`);
        if (colorVisionControl) colorVisionControl.checked = true;
        HotelI18n.setText(document.getElementById('a11y-font-value'), HotelI18n.message("{0}%", [preferences.fontScale]));
        document.getElementById('a11y-font-decrease').disabled = preferences.fontScale <= MIN_FONT_SCALE;
        document.getElementById('a11y-font-increase').disabled = preferences.fontScale >= MAX_FONT_SCALE;
    }

    function setPressed(id, active) {
        const control = document.getElementById(id);
        if (control) control.setAttribute('aria-pressed', String(active));
    }

    function openPanel() {
        lastFocusedElement = document.activeElement;
        panel.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        trigger.setAttribute('aria-label', 'Cerrar menú de accesibilidad');
        panel.querySelector('.a11y-close').focus();
    }

    function closePanel(restoreFocus = true) {
        if (panel.hidden) return;
        panel.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-label', 'Abrir menú de accesibilidad');
        if (restoreFocus && lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
    }

    function handlePanelKeydown(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            closePanel();
            return;
        }
        if (event.key !== 'Tab') return;
        const focusable = Array.from(panel.querySelectorAll('button:not([disabled]), [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'));
        if (focusable.length === 0) return;
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    function init() {
        applyPreferences();
        buildComponent();
        updateControls();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
}());
