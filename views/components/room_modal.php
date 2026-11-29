<?php declare(strict_types=1); ?>

<div id="room-drawer-overlay" class="ns-room-modal" style="display: none;" onclick="closeRoomDrawer(event)">
    <div class="ns-room-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="drawer-room-number">
        <!-- Header con Título, Badges de Estado y Categoría y Botón de Cierre -->
        <div class="ns-room-modal__header">
            <div class="ns-room-modal__title-group">
                <h2 id="drawer-room-number" class="ns-room-modal__title"><span data-i18n>Habitación ---</span></h2>
                <div class="ns-room-modal__badges">
                    <span id="drawer-room-status-badge" class="ns-room-modal__badge">---</span>
                    <span id="drawer-room-category" class="ns-room-modal__badge ns-room-modal__badge--category">---</span>
                </div>
            </div>
            <button type="button" class="ns-room-modal__close" onclick="closeRoomDrawer()" aria-label="Cerrar panel de habitación" data-i18n-attrs="aria-label">&times;</button>
        </div>

        <!-- Barra de Pestañas Contextuales Rigurosas por Estado -->
        <div class="ns-room-modal__tabs" id="room-modal-tabs-bar">
            <!-- PESTAÑAS PARA ESTADO: LIBRE -->
            <button class="ns-room-modal__tab tab-context-free" id="tab-btn-free-checkin" onclick="switchDrawerTab('tab-free-checkin')"><span data-i18n>🏨 Registrar Hospedaje</span></button>
            <button class="ns-room-modal__tab tab-context-free" id="tab-btn-room-calendar" onclick="switchDrawerTab('tab-room-calendar'); renderRoomCalendarList();"><span data-i18n>📅 Agenda de Reservas</span></button>
            <button class="ns-room-modal__tab tab-context-free" id="tab-btn-free-to-cleaning" onclick="switchDrawerTab('tab-free-to-cleaning')"><span data-i18n>🧹 Enviar a Limpieza / Avería</span></button>

            <!-- PESTAÑAS PARA ESTADO: LIMPIEZA -->
            <button class="ns-room-modal__tab tab-context-cleaning" id="tab-btn-cleaning-action" onclick="switchDrawerTab('tab-cleaning-action')"><span data-i18n>🧹 Habitación en Limpieza</span></button>

            <!-- PESTAÑAS PARA ESTADO: AVERÍA / MANTENIMIENTO -->
            <button class="ns-room-modal__tab tab-context-maintenance" id="tab-btn-maint-action" onclick="switchDrawerTab('tab-maint-action')"><span data-i18n>⚠️ Habitación Fuera de Servicio</span></button>

            <!-- PESTAÑAS PARA ESTADO: RESERVADA -->
            <button class="ns-room-modal__tab tab-context-reserved" id="tab-btn-reserved-action" onclick="switchDrawerTab('tab-free-checkin')"><span data-i18n>🏨 Ocupar Reserva Programada</span></button>
            <button class="ns-room-modal__tab tab-context-reserved" id="tab-btn-reserved-calendar" onclick="switchDrawerTab('tab-room-calendar'); renderRoomCalendarList();"><span data-i18n>📅 Ver Todas las Reservas</span></button>

            <!-- PESTAÑAS PARA ESTADO: OCUPADA -->
            <button class="ns-room-modal__tab tab-context-occupied" id="tab-btn-occ-summary" onclick="switchDrawerTab('tab-occ-summary')"><span data-i18n>📋 Estado & Cuenta Folio</span></button>
            <button class="ns-room-modal__tab tab-context-occupied" id="tab-btn-occ-checkout" onclick="switchDrawerTab('tab-occ-checkout')"><span data-i18n>🚪 Liquidar Checkout (SUNAT)</span></button>
            <button class="ns-room-modal__tab tab-context-occupied" id="tab-btn-occ-store" onclick="switchDrawerTab('tab-occ-store')"><span data-i18n>🛒 Consumos Tienda POS</span></button>
            <button class="ns-room-modal__tab tab-context-occupied" id="tab-btn-occ-manage" onclick="switchDrawerTab('tab-occ-manage')"><span data-i18n>⚙️ Horas Extras & Transferencia</span></button>
        </div>

        <!-- Contenedor Principal de Vistas -->
        <div class="ns-room-modal__body">
            
            <!-- ====================================================
                 1. CONTEXTO: HABITACIÓN LIBRE / RESERVADA
                 ==================================================== -->
            <div id="tab-free-checkin" class="ns-room-modal__tab-content tab-context-free tab-context-reserved active">
                <!-- Reserva Pendiente Programada para esta habitación -->
                <div id="drawer-room-reservations-box" style="display: none; margin-bottom: 1.25rem;">
                    <div class="ns-room-modal__card" style="border-left: 4px solid #f59e0b; background: rgba(245, 158, 11, 0.08);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 class="ns-room-modal__card-title" style="margin: 0; color: #fde68a;"><span data-i18n>📅 Reserva Pendiente para esta Habitación</span></h4>
                            <span class="ns-room-modal__badge ns-room-modal__badge--cleaning" id="drawer-res-status-badge"><span data-i18n>PENDIENTE</span></span>
                        </div>
                        <div class="ns-room-modal__info-grid">
                            <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Huésped:</span></span> <strong id="drawer-res-guest-name">---</strong></div>
                            <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Documento:</span></span> <strong id="drawer-res-guest-doc">---</strong></div>
                            <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Fecha Llegada:</span></span> <strong id="drawer-res-checkin-time">---</strong></div>
                            <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Adelanto:</span></span> <strong id="drawer-res-advance-amount" style="color: #34d399;"><span data-i18n>S/ 0.00</span></strong></div>
                        </div>
                        <div style="margin-top: 12px;">
                            <button type="button" class="ns-room-modal__btn ns-room-modal__btn--success" id="drawer-btn-execute-res-checkin" onclick="executeDrawerReservationCheckin()"><span data-i18n>🏨 Ocupar Habitación con esta Reserva</span></button>
                        </div>
                    </div>
                </div>

                <!-- Selector de Modalidad -->
                <div class="ns-room-modal__form-group">
                    <div class="ns-room-modal__label"><span data-i18n>Modalidad de Registro:</span></div>
                    <div class="ns-room-modal__pill-group" role="group" aria-label="Modalidad de Registro" data-i18n-attrs="aria-label">
                        <label class="ns-room-modal__pill-option active" id="drawer-pill-op-checkin" for="operation-mode-checkin">
                            <input type="radio" id="operation-mode-checkin" name="operation_mode" value="checkin" checked onchange="toggleDrawerOperationMode('checkin')"><span data-i18n> ⚡ Check-In Inmediato
                        </span></label>
                        <label class="ns-room-modal__pill-option" id="drawer-pill-op-reservation" for="operation-mode-reservation">
                            <input type="radio" id="operation-mode-reservation" name="operation_mode" value="reservation" onchange="toggleDrawerOperationMode('reservation')"><span data-i18n> 📅 Reservar a Futuro
                        </span></label>
                    </div>
                </div>

                <form onsubmit="handleDrawerActionSubmit(event)">
                    <input type="hidden" id="drawer-checkin-room-id">
                    <input type="hidden" id="drawer-checkin-room-cat-id">
                    <input type="hidden" id="drawer-checkin-reservation-id" value="">

                    <!-- Fecha de Llegada Futura (Solo si es Reserva Futura) -->
                    <div id="field-future-arrival" class="ns-room-modal__card" style="display: none; border-color: rgba(245, 158, 11, 0.4); margin-bottom: 1rem;">
                        <label for="drawer-future-checkin-at" class="ns-room-modal__label" style="color: #fde68a;"><span data-i18n>📅 Fecha y Hora de Llegada Prevista:</span></label>
                        <input type="datetime-local" id="drawer-future-checkin-at" class="ns-room-modal__input" onchange="recalculateFutureReservationDates()">
                        <small style="color: #94a3b8; display: block; margin-top: 4px; font-size: 0.8rem;"><span data-i18n>La salida estimada se calculará automáticamente con la tarifa elegida.</span></small>
                    </div>

                    <!-- Selector de Huésped Existente -->
                    <div class="ns-room-modal__form-group">
                        <label for="drawer-guest-select" class="ns-room-modal__label"><span data-i18n>Huésped Registrado en Padrón (Opcional):</span></label>
                        <select id="drawer-guest-select" class="ns-room-modal__select" onchange="handleDrawerGuestSelectChange(this)">
                            <option value="" data-i18n>-- Seleccionar de la lista o digitar abajo --</option>
                            <?php if (!empty($guests)): ?>
                                <?php foreach ($guests as $g): ?>
                                    <option value="<?= (int) $g['id'] ?>"
                                            data-doc-type="<?= htmlspecialchars($g['document_type'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"
                                            data-doc-number="<?= htmlspecialchars($g['document_number'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"
                                            data-name="<?= htmlspecialchars($g['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"
                                            data-phone="<?= htmlspecialchars($g['phone'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>"
                                            data-address="<?= htmlspecialchars($g['address'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
                                        <?= htmlspecialchars($g['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?> (<?= htmlspecialchars($g['document_type'] . ': ' . $g['document_number'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?><?= !empty($g['phone']) ? ' | 📞 ' . htmlspecialchars($g['phone'], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '' ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Datos del Huésped en Grid de 2 Columnas -->
                    <div class="ns-room-modal__form-grid-2">
                        <div class="ns-room-modal__form-group">
                            <div class="ns-room-modal__label"><span data-i18n>Tipo de Huésped:</span></div>
                            <div class="ns-room-modal__pill-group" role="group" aria-label="Tipo de Huésped" data-i18n-attrs="aria-label">
                                <label class="ns-room-modal__pill-option active" id="drawer-pill-dni" for="doc-type-mode-dni">
                                    <input type="radio" id="doc-type-mode-dni" name="doc_type_mode" value="DNI" checked onchange="toggleGuestDocType('DNI')"><span data-i18n> 🪪 Persona (DNI)
                                </span></label>
                                <label class="ns-room-modal__pill-option" id="drawer-pill-ruc" for="doc-type-mode-ruc">
                                    <input type="radio" id="doc-type-mode-ruc" name="doc_type_mode" value="RUC" onchange="toggleGuestDocType('RUC')"><span data-i18n> 🏢 Empresa (RUC)
                                </span></label>
                            </div>
                        </div>

                        <div class="ns-room-modal__form-group">
                            <label for="drawer-checkin-doc-number" id="lbl-doc-number" class="ns-room-modal__label"><span data-i18n>DNI del Huésped (8 dígitos):</span></label>
                            <div class="ns-room-modal__input-group">
                                <input type="text" id="drawer-checkin-doc-number" class="ns-room-modal__input" placeholder="Ingrese DNI" maxlength="8" required data-i18n-attrs="placeholder">
                                <button type="button" class="ns-room-modal__btn ns-room-modal__btn--secondary" style="width: auto; min-width: 110px;" onclick="lookupDrawerGuestDocument()"><span data-i18n>🔍 Buscar</span></button>
                            </div>
                        </div>
                    </div>

                    <div class="ns-room-modal__form-group">
                        <label for="drawer-checkin-guest-name" id="lbl-guest-name" class="ns-room-modal__label"><span data-i18n>Nombre Completo:</span></label>
                        <input type="text" id="drawer-checkin-guest-name" class="ns-room-modal__input" placeholder="Nombres y apellidos" required data-i18n-attrs="placeholder">
                    </div>

                    <!-- Campo Condicional Empresa (RUC) -->
                    <div id="field-company-address" class="ns-room-modal__form-group" style="display: none;">
                        <label for="drawer-checkin-company-address" class="ns-room-modal__label"><span data-i18n>Dirección Fiscal de la Empresa:</span></label>
                        <input type="text" id="drawer-checkin-company-address" class="ns-room-modal__input" placeholder="Ej: Av. Principal 123, Lima" data-i18n-attrs="placeholder">
                    </div>

                    <!-- Régimen y Tarifa en Grid de 2 Columnas -->
                    <div class="ns-room-modal__form-grid-2">
                        <div class="ns-room-modal__form-group">
                            <div class="ns-room-modal__label"><span data-i18n>Régimen de Tiempo:</span></div>
                            <div class="ns-room-modal__pill-group" role="group" aria-label="Régimen de Tiempo" data-i18n-attrs="aria-label">
                                <label class="ns-room-modal__pill-option active" for="stay-mode-tariff">
                                    <input type="radio" id="stay-mode-tariff" name="stay_mode" value="tariff" checked onchange="toggleStayMode('tariff')"><span data-i18n> ⚡ Tarifa Estándar
                                </span></label>
                                <label class="ns-room-modal__pill-option" for="stay-mode-custom">
                                    <input type="radio" id="stay-mode-custom" name="stay_mode" value="custom" onchange="toggleStayMode('custom')"><span data-i18n> 📅 Horario Libre
                                </span></label>
                            </div>
                        </div>

                        <div id="field-tariff-select" class="ns-room-modal__form-group">
                            <label for="drawer-checkin-tariff-id" class="ns-room-modal__label"><span data-i18n>Tarifa de Hospedaje (</span><span id="drawer-tariff-category-label"><span data-i18n>Categoría</span></span>):</label>
                            <select id="drawer-checkin-tariff-id" class="ns-room-modal__select" onchange="updateDrawerTariffPrice()">
                                <option value="" data-i18n>Cargando tarifas...</option>
                            </select>
                            <div id="box-calculated-checkout-preview" style="margin-top: 6px; color: #38bdf8; font-size: 0.88rem; display: none;">
                                ⌛ <strong><span data-i18n>Salida Estimada:</span></strong> <span id="drawer-calculated-checkout-text">---</span>
                            </div>
                        </div>
                    </div>

                    <!-- Campos Condicionales Horario Manual -->
                    <div id="fields-custom-datetime" style="display: none;">
                        <div class="ns-room-modal__form-group">
                            <label for="drawer-checkin-custom-in" class="ns-room-modal__label"><span data-i18n>📅 Fecha/Hora de Entrada:</span></label>
                            <input type="datetime-local" id="drawer-checkin-custom-in" class="ns-room-modal__input">
                        </div>

                        <div class="ns-room-modal__form-group">
                            <label for="drawer-checkin-custom-out" class="ns-room-modal__label"><span data-i18n>⌛ Fecha/Hora de Salida:</span></label>
                            <input type="datetime-local" id="drawer-checkin-custom-out" class="ns-room-modal__input">
                        </div>
                    </div>

                    <!-- Modo de Precio y Monto en Grid de 2 Columnas -->
                    <div class="ns-room-modal__form-grid-2">
                        <div class="ns-room-modal__form-group">
                            <div class="ns-room-modal__label"><span data-i18n>Modalidad de Precio:</span></div>
                            <div class="ns-room-modal__pill-group" role="group" aria-label="Modalidad de Precio" data-i18n-attrs="aria-label">
                                <label class="ns-room-modal__pill-option active" for="price-mode-normal">
                                    <input type="radio" id="price-mode-normal" name="price_mode" value="normal" checked onchange="togglePriceMode('normal')"><span data-i18n> 💵 Precio Oficial
                                </span></label>
                                <label class="ns-room-modal__pill-option" for="price-mode-custom">
                                    <input type="radio" id="price-mode-custom" name="price_mode" value="custom" onchange="togglePriceMode('custom')"><span data-i18n> ✏️ Modificar
                                </span></label>
                            </div>
                        </div>

                        <div class="ns-room-modal__form-group">
                            <label for="drawer-checkin-applied-price" class="ns-room-modal__label"><span data-i18n>Precio de Hospedaje (S/):</span></label>
                            <input type="number" step="0.50" id="drawer-checkin-applied-price" class="ns-room-modal__input" value="35.00" oninput="calculateAdvanceBalance()" required>
                        </div>
                    </div>

                    <!-- Campo Condicional Motivo Descuento -->
                    <div id="field-discount-reason" class="ns-room-modal__form-group" style="display: none;">
                        <label for="drawer-checkin-discount-reason" class="ns-room-modal__label" style="color: #fbbf24;"><span data-i18n>Motivo del Ajuste de Precio:</span></label>
                        <input type="text" id="drawer-checkin-discount-reason" class="ns-room-modal__input" placeholder="Ej: Tarifa corporativa, cliente frecuente..." data-i18n-attrs="placeholder">
                    </div>

                    <!-- Adelanto Inicial en Card Amplio -->
                    <div class="ns-room-modal__card" style="margin-top: 1rem;">
                        <h4 class="ns-room-modal__card-title" style="color: #38bdf8;"><span data-i18n>💳 Pago / Adelanto Inicial</span></h4>
                        
                        <div class="ns-room-modal__form-grid-2">
                            <div class="ns-room-modal__form-group">
                                <label for="drawer-checkin-advance-amount" class="ns-room-modal__label"><span data-i18n>Monto de Adelanto Pagado (S/):</span></label>
                                <input type="number" step="0.50" id="drawer-checkin-advance-amount" class="ns-room-modal__input" value="0.00" min="0" oninput="calculateAdvanceBalance()">
                                <small style="color: #94a3b8; display: block; margin-top: 4px; font-size: 0.8rem;"><span data-i18n>Ingrese 0.00 si paga el 100% al salir, o el total si cancela completo.</span></small>
                            </div>

                            <div class="ns-room-modal__form-group">
                                <label for="drawer-checkin-advance-method" class="ns-room-modal__label"><span data-i18n>Método de Pago del Adelanto:</span></label>
                                <select id="drawer-checkin-advance-method" class="ns-room-modal__select">
                                    <option value="cash" data-i18n>💵 Efectivo</option>
                                    <option value="yape" data-i18n>📱 Yape / Plin</option>
                                    <option value="card" data-i18n>💳 Tarjeta Crédito/Débito</option>
                                    <option value="transfer" data-i18n>🏦 Transferencia Bancaria</option>
                                </select>
                            </div>
                        </div>

                        <div class="ns-room-modal__balance-total" style="margin-top: 1rem;">
                            <span><span data-i18n>SALDO RESTANTE A PAGAR:</span></span>
                            <strong id="drawer-checkin-remaining-balance" style="color: #f87171; font-size: 1.25rem;"><span data-i18n>S/ 35.00</span></strong>
                        </div>
                    </div>

                    <button type="submit" id="btn-drawer-action-submit" class="ns-room-modal__btn ns-room-modal__btn--success" style="margin-top: 1.25rem;"><span data-i18n>✅ Confirmar Check-In y Registrar</span></button>
                </form>
            </div>

            <!-- PESTAÑA: AGENDA / FULLCALENDAR INTERACTIVO HORARIO Y MULTIDÍA -->
            <div id="tab-room-calendar" class="ns-room-modal__tab-content tab-context-free tab-context-reserved">
                <div class="ns-room-modal__card" style="padding: 1.25rem;">
                    <!-- Cabecera de Agenda -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h4 class="ns-room-modal__card-title" style="margin: 0; color: #38bdf8;"><span data-i18n>📅 Agenda Horaria y Multidía de la Habitación</span></h4>
                            <p style="color: #94a3b8; font-size: 0.85rem; margin: 2px 0 0 0;"><span data-i18n>Visualiza ocupación por mes, semana y horas exactas (00:00 - 24:00).</span></p>
                        </div>
                        <button type="button" class="ns-room-modal__btn ns-room-modal__btn--success" style="width: auto; padding: 6px 14px; font-size: 0.85rem;" onclick="switchToCheckinForm(); toggleDrawerOperationMode('reservation');"><span data-i18n>➕ Agendar Reserva</span></button>
                    </div>

                    <!-- Leyenda de Colores -->
                    <div style="display: flex; gap: 14px; margin-bottom: 1rem; font-size: 0.78rem; flex-wrap: wrap; color: #94a3b8; background: rgba(0,0,0,0.25); padding: 8px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.05);">
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #8b5cf6; display: inline-block;"></span><span data-i18n> 🟣 Reserva Confirmada</span></span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #f59e0b; display: inline-block;"></span><span data-i18n> 🟡 Reserva Pendiente</span></span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #3b82f6; display: inline-block;"></span><span data-i18n> 🔵 Hospedaje Activo (Stay)</span></span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: rgba(255,255,255,0.08); border: 1px dashed rgba(255,255,255,0.2); display: inline-block;"></span><span data-i18n> 🟢 Franja Libre (Clic para reservar)</span></span>
                    </div>

                    <!-- Contenedor del Calendario FullCalendar -->
                    <div id="drawer-fullcalendar-mount" style="min-height: 520px; background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 12px;"></div>

                    <!-- Panel de Lista Resumen de Reservas -->
                    <div id="calendar-day-details-panel" style="margin-top: 1.25rem; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 12px 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <strong id="calendar-selected-day-title" style="color: #ffffff; font-size: 0.92rem;"><span data-i18n>📋 Próximos compromisos agendados:</span></strong>
                        </div>
                        <div id="drawer-room-calendar-list" style="display: flex; flex-direction: column; gap: 8px;">
                            <p style="color: #94a3b8; text-align: center; margin: 0;"><span data-i18n>Cargando reservas...</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LIBRE: PESTAÑA PARA ENVIAR A LIMPIEZA O AVERÍA -->
            <div id="tab-free-to-cleaning" class="ns-room-modal__tab-content tab-context-free">
                <div class="ns-room-modal__card">
                    <h4 class="ns-room-modal__card-title"><span data-i18n>🧹 Bloquear Habitación para Limpieza / Mantenimiento</span></h4>
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 1.25rem;"><span data-i18n>Si la habitación requiere retoques, limpieza profunda o revisión técnica, márquela aquí para evitar asignarla:</span></p>
                    <button class="ns-room-modal__btn ns-room-modal__btn--warning" onclick="handleDrawerSetCleaning()"><span data-i18n>🧹 Marcar Habitación en Limpieza</span></button>
                </div>
            </div>

            <!-- ====================================================
                 2. CONTEXTO: HABITACIÓN EN LIMPIEZA
                 ==================================================== -->
            <div id="tab-cleaning-action" class="ns-room-modal__tab-content tab-context-cleaning">
                <div class="ns-room-modal__card" style="border-left: 4px solid #f59e0b; text-align: center; padding: 2rem 1.5rem;">
                    <div style="font-size: 3rem; margin-bottom: 10px;">🧹</div>
                    <h3 style="color: #fbbf24; margin: 0 0 8px 0;"><span data-i18n>Habitación en Proceso de Limpieza</span></h3>
                    <p style="color: #94a3b8; font-size: 0.95rem; max-width: 480px; margin: 0 auto 1.5rem auto;"><span data-i18n>
                        El personal de housekeeping está aseando o acondicionando esta habitación. Una vez lista e inspeccionada, libérela para dejarla disponible en el rack.
                    </span></p>
                    <button class="ns-room-modal__btn ns-room-modal__btn--success" style="max-width: 320px; margin: 0 auto;" onclick="handleDrawerReleaseCleaning()"><span data-i18n>✨ Terminar Limpieza y Dejar Libre</span></button>
                </div>
            </div>

            <!-- ====================================================
                 3. CONTEXTO: HABITACIÓN EN AVERÍA / MANTENIMIENTO
                 ==================================================== -->
            <div id="tab-maint-action" class="ns-room-modal__tab-content tab-context-maintenance">
                <div class="ns-room-modal__card" style="border-left: 4px solid #ef4444; text-align: center; padding: 2rem 1.5rem;">
                    <div style="font-size: 3rem; margin-bottom: 10px;">⚠️</div>
                    <h3 style="color: #f87171; margin: 0 0 8px 0;"><span data-i18n>Habitación Fuera de Servicio (Avería / Mantenimiento)</span></h3>
                    <p style="color: #94a3b8; font-size: 0.95rem; max-width: 480px; margin: 0 auto 1.5rem auto;"><span data-i18n>
                        Esta habitación se encuentra bloqueada temporalmente por mantenimiento técnico.
                    </span></p>
                    <button class="ns-room-modal__btn ns-room-modal__btn--success" style="max-width: 320px; margin: 0 auto;" onclick="handleDrawerReleaseCleaning()"><span data-i18n>✨ Reparada y Habilitar a Libre</span></button>
                </div>
            </div>

            <!-- ====================================================
                 4. CONTEXTO: HABITACIÓN OCUPADA
                 ==================================================== -->
            <!-- OCUPADA: RESUMEN DE HUÉSPED Y BALANCE FOLIO -->
            <div id="tab-occ-summary" class="ns-room-modal__tab-content tab-context-occupied">
                <div class="ns-room-modal__card">
                    <h4 class="ns-room-modal__card-title"><span data-i18n>👤 Datos del Huésped Actual</span></h4>
                    <div class="ns-room-modal__info-grid">
                        <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Huésped:</span></span> <strong id="drawer-guest-name">---</strong></div>
                        <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Documento:</span></span> <strong id="drawer-guest-doc">---</strong></div>
                        <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Ingreso:</span></span> <strong id="drawer-checkin-time">---</strong></div>
                        <div class="ns-room-modal__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px;"><span data-i18n>Salida Prevista:</span></span> <strong id="drawer-checkout-time">---</strong></div>
                    </div>
                </div>

                <!-- Temporizador Countdown Live -->
                <div class="ns-room-modal__timer-box">
                    <div class="ns-room-modal__timer-label"><span data-i18n>⏳ TIEMPO RESTANTE / EXCEDIDO</span></div>
                    <div id="drawer-timer-display" class="ns-room-modal__timer-value"><span data-i18n>00h 00m 00s</span></div>
                </div>

                <!-- Desglose Itemizado de Folio -->
                <div class="ns-room-modal__card">
                    <h4 class="ns-room-modal__card-title"><span data-i18n>💳 Estado de Cuenta (Folio #</span><span id="drawer-folio-id">1</span>)</h4>
                    <table class="ns-room-modal__table">
                        <thead>
                            <tr>
                                <th><span data-i18n>Concepto</span></th>
                                <th><span data-i18n>Cantidad</span></th>
                                <th><span data-i18n>Importe</span></th>
                            </tr>
                        </thead>
                        <tbody id="drawer-folio-charges-body">
                            <tr>
                                <td colspan="3" style="color: #94a3b8; text-align: center;"><span data-i18n>Cargando balance...</span></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="ns-room-modal__balance-summary">
                        <div class="ns-room-modal__balance-row">
                            <span><span data-i18n>Total de Cargos:</span></span>
                            <strong id="drawer-folio-total-amount"><span data-i18n>S/ 0.00</span></strong>
                        </div>
                        <div class="ns-room-modal__balance-row" style="color: #34d399;">
                            <span><span data-i18n>Total Pagos/Adelanto:</span></span>
                            <strong id="drawer-folio-total-payments" style="color: #34d399;"><span data-i18n>S/ 0.00</span></strong>
                        </div>
                        <div class="ns-room-modal__balance-total">
                            <span><span data-i18n>SALDO PENDIENTE A COBRAR:</span></span>
                            <strong id="drawer-folio-pending-balance" style="color: #f87171; font-size: 1.25rem;"><span data-i18n>S/ 0.00</span></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OCUPADA: LIQUIDAR CHECKOUT (SUNAT) -->
            <div id="tab-occ-checkout" class="ns-room-modal__tab-content tab-context-occupied">
                <div class="ns-room-modal__card">
                    <h3 class="ns-room-modal__card-title" style="font-size: 1.15rem; color: #ffffff;"><span data-i18n>🚪 Liquidación de Salida & Checkout</span></h3>
                    <form onsubmit="handleDrawerCheckout(event)">
                        <input type="hidden" id="drawer-checkout-room-id">
                        
                        <div id="checkout-paid-box" class="ns-room-modal__card" style="display: none; border-color: rgba(16, 185, 129, 0.4); margin-bottom: 1rem;">
                            <h4 style="color: #34d399; margin: 0 0 4px 0;"><span data-i18n>✅ Estancia 100% Liquidada</span></h4>
                            <p style="color: #a7f3d0; margin: 0; font-size: 0.9rem;"><span data-i18n>El huésped no tiene deudas pendientes. Saldo: </span><strong><span data-i18n>S/ 0.00</span></strong>.</p>
                        </div>

                        <div id="checkout-pending-box" class="ns-room-modal__card" style="text-align: center; margin-bottom: 1rem;">
                            <span style="font-size: 0.85rem; text-transform: uppercase; color: #94a3b8; font-weight: 700;"><span data-i18n>Saldo Pendiente a Cobrar:</span></span>
                            <h2 id="drawer-checkout-amount" style="color: #f87171; font-size: 2.2rem; margin: 6px 0 0 0; font-weight: 800;"><span data-i18n>S/ 0.00</span></h2>
                        </div>

                        <div class="ns-room-modal__form-group">
                            <label for="drawer-checkout-doc-type" class="ns-room-modal__label"><span data-i18n>Tipo de Comprobante SUNAT:</span></label>
                            <select id="drawer-checkout-doc-type" class="ns-room-modal__select" onchange="toggleCheckoutInvoiceFields()">
                                <option value="NOTA_VENTA" data-i18n>Nota de Venta Interna</option>
                                <option value="BOLETA" data-i18n>Boleta de Venta Electrónica (B001)</option>
                                <option value="FACTURA" data-i18n>Factura Electrónica (F001)</option>
                            </select>
                        </div>

                        <!-- Campo Condicional Factura SUNAT -->
                        <div id="field-factura-ruc" class="ns-room-modal__form-group" style="display: none;">
                            <label for="drawer-checkout-ruc" class="ns-room-modal__label" style="color: #38bdf8;"><span data-i18n>RUC del Cliente Factura (11 dígitos):</span></label>
                            <input type="text" id="drawer-checkout-ruc" class="ns-room-modal__input" placeholder="Ej: 20601234567" maxlength="11" data-i18n-attrs="placeholder">
                            
                            <label for="drawer-checkout-company" class="ns-room-modal__label" style="color: #38bdf8; margin-top: 8px;"><span data-i18n>Razón Social:</span></label>
                            <input type="text" id="drawer-checkout-company" class="ns-room-modal__input" placeholder="Razón social empresa" data-i18n-attrs="placeholder">
                        </div>

                        <div id="checkout-payment-fields">
                            <div class="ns-room-modal__form-group">
                                <label for="drawer-checkout-payment-method" class="ns-room-modal__label"><span data-i18n>Método de Pago de Liquidación:</span></label>
                                <select id="drawer-checkout-payment-method" class="ns-room-modal__select">
                                    <option value="cash" data-i18n>💵 Efectivo</option>
                                    <option value="yape" data-i18n>📱 Yape / Plin</option>
                                    <option value="card" data-i18n>💳 Tarjeta de Crédito/Débito</option>
                                    <option value="transfer" data-i18n>🏦 Transferencia Bancaria</option>
                                </select>
                            </div>

                            <div class="ns-room-modal__form-group">
                                <label for="drawer-checkout-reference" class="ns-room-modal__label"><span data-i18n>N° de Operación / Referencia (Opcional):</span></label>
                                <input type="text" id="drawer-checkout-reference" class="ns-room-modal__input" placeholder="Ej: 981240 / POS-4412" data-i18n-attrs="placeholder">
                            </div>
                        </div>

                        <button type="submit" id="btn-checkout-submit" class="ns-room-modal__btn ns-room-modal__btn--danger" style="margin-top: 1rem;"><span data-i18n>💵 Procesar Cobro y Finalizar Checkout</span></button>
                    </form>
                </div>
            </div>

            <!-- OCUPADA: CONSUMOS TIENDA POS -->
            <div id="tab-occ-store" class="ns-room-modal__tab-content tab-context-occupied">
                <h3 class="ns-room-modal__card-title" style="color: #ffffff;"><span data-i18n>🛒 Cargar Productos de Tienda a la Habitación</span></h3>
                <div class="ns-room-modal__products-grid" id="drawer-products-container">
                    <p style="color: #94a3b8;"><span data-i18n>Cargando catálogo...</span></p>
                </div>
            </div>

            <!-- OCUPADA: HORAS EXTRAS & TRANSFERENCIA -->
            <div id="tab-occ-manage" class="ns-room-modal__tab-content tab-context-occupied">
                <div class="ns-room-modal__card">
                    <h4 class="ns-room-modal__card-title"><span data-i18n>⏰ Adicionar Horas Extras</span></h4>
                    <p style="color: #94a3b8; font-size: 0.88rem; margin: 0 0 10px 0;"><span data-i18n>Seleccione un preset rápido o digite las horas:</span></p>
                    
                    <div class="ns-room-modal__presets">
                        <button type="button" class="ns-room-modal__preset-btn" onclick="setExtensionPreset(1, 10)"><span data-i18n>+1h (S/ 10)</span></button>
                        <button type="button" class="ns-room-modal__preset-btn" onclick="setExtensionPreset(2, 15)"><span data-i18n>+2h (S/ 15)</span></button>
                        <button type="button" class="ns-room-modal__preset-btn" onclick="setExtensionPreset(4, 25)"><span data-i18n>+4h (S/ 25)</span></button>
                        <button type="button" class="ns-room-modal__preset-btn" onclick="setExtensionPreset(12, 35)"><span data-i18n>+12h (S/ 35)</span></button>
                    </div>

                    <div class="ns-room-modal__form-group">
                        <label for="drawer-extension-hours" class="ns-room-modal__label"><span data-i18n>Horas a adicionar:</span></label>
                        <input type="number" id="drawer-extension-hours" class="ns-room-modal__input" value="2" min="1" max="24">
                    </div>
                    <div class="ns-room-modal__form-group">
                        <label for="drawer-extension-price" class="ns-room-modal__label"><span data-i18n>Importe Adicional (S/):</span></label>
                        <input type="number" step="1.00" id="drawer-extension-price" class="ns-room-modal__input" value="15.00">
                    </div>
                    <button class="ns-room-modal__btn ns-room-modal__btn--primary" onclick="handleDrawerExtension()"><span data-i18n>Confirmar y Adicionar Horas</span></button>
                </div>

                <div class="ns-room-modal__card" style="margin-top: 1.25rem;">
                    <h4 class="ns-room-modal__card-title"><span data-i18n>🔄 Transferencia de Habitación</span></h4>
                    <p style="color: #94a3b8; font-size: 0.88rem; margin: 0 0 10px 0;"><span data-i18n>Mover al huésped actual con todo su folio a otra habitación libre disponible.</span></p>
                    <div class="ns-room-modal__form-group">
                        <label for="drawer-transfer-target-room" class="ns-room-modal__label"><span data-i18n>Habitación de destino:</span></label>
                        <select id="drawer-transfer-target-room" class="ns-room-modal__select">
                            <option value="" data-i18n>Seleccione habitación libre...</option>
                        </select>
                    </div>
                    <button class="ns-room-modal__btn ns-room-modal__btn--warning" onclick="handleDrawerTransfer()"><span data-i18n>Realizar Transferencia</span></button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL: RECIBO / VOUCHER TÉRMICO TRAS CHECKOUT DE HABITACIÓN -->
<div id="modal-checkout-receipt" class="modal">
    <div class="modal-content" style="max-width: 520px; background: var(--bg-card);">
        <button type="button" class="close" onclick="closeCheckoutReceiptModal()" aria-label="Cerrar comprobante" data-i18n-attrs="aria-label">&times;</button>
        <h3 style="color: #ffffff; margin-bottom: 0.8rem; font-size: 1.1rem;"><span data-i18n>🧾 Liquidación de Salida / Comprobante</span></h3>

        <iframe id="checkout-receipt-pdf-frame" title="Vista previa del comprobante de checkout" src="" style="width: 100%; height: 60vh; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: #ffffff;" data-i18n-attrs="title"></iframe>

        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
            <div class="d-flex gap-2" id="checkout-receipt-actions">
                <!-- Botones dinámicos de voucher y ESC/POS -->
            </div>
            <button class="btn btn-secondary" onclick="closeCheckoutReceiptModal()"><span data-i18n>Listo / Finalizar</span></button>
        </div>
    </div>
</div>
