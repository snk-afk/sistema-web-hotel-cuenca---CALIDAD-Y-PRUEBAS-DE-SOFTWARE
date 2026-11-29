<?php declare(strict_types=1); ?>

<div id="room-drawer-overlay" class="ns-drawer" style="display: none;" role="button" tabindex="0" aria-label="Cerrar panel de habitación" onclick="closeRoomDrawer(event)" onkeydown="if (event.target === this && (event.key === 'Enter' || event.key === ' ')) { event.preventDefault(); closeRoomDrawer(event); }" data-i18n-attrs="aria-label">
    <div class="ns-drawer__panel">
        <!-- Header -->
        <div class="ns-drawer__header">
            <div class="ns-drawer__title-group">
                <h2 id="drawer-room-number" class="ns-drawer__title"><span data-i18n>Habitación ---</span></h2>
                <div class="ns-drawer__badges">
                    <span id="drawer-room-status-badge" class="ns-drawer__badge">---</span>
                    <span id="drawer-room-category" class="ns-drawer__badge ns-drawer__badge--category">---</span>
                </div>
            </div>
            <button type="button" class="ns-drawer__close" onclick="closeRoomDrawer()" aria-label="Cerrar panel de habitación" data-i18n-attrs="aria-label">&times;</button>
        </div>

        <!-- Tab Navigation -->
        <div class="ns-drawer__tabs">
            <button class="ns-drawer__tab active" onclick="switchDrawerTab('tab-summary')"><span data-i18n>📋 Resumen</span></button>
            <button class="ns-drawer__tab" onclick="switchDrawerTab('tab-action')"><span data-i18n>🔑 Operación</span></button>
            <button class="ns-drawer__tab" onclick="switchDrawerTab('tab-store')"><span data-i18n>🛒 POS Consumos</span></button>
            <button class="ns-drawer__tab" onclick="switchDrawerTab('tab-manage')"><span data-i18n>⚙️ Gestión</span></button>
        </div>

        <!-- Drawer Content Body -->
        <div class="ns-drawer__body">
            <!-- TAB 1: SUMMARY -->
            <div id="tab-summary" class="ns-drawer__content active">
                <div id="drawer-summary-free" class="ns-drawer__section" style="display: none;">
                    <div class="ns-drawer__alert ns-drawer__alert--success">
                        <h4><span data-i18n>🟢 Habitación Lista para Hospedar</span></h4>
                        <p><span data-i18n>Pasa a la pestaña </span><strong><span data-i18n>Operación</span></strong><span data-i18n> o haz clic abajo para realizar el Check-in inmediato.</span></p>
                    </div>
                    <button class="ns-drawer__btn ns-drawer__btn--primary" onclick="switchToImmediateCheckinForm()"><span data-i18n>⚡ Iniciar Check-In Ahora</span></button>
                    <button id="drawer-btn-reserve-future" type="button" class="ns-drawer__btn ns-drawer__btn--secondary" style="margin-top: 10px;" onclick="switchToFutureReservationForm()"><span data-i18n>📅 Reservar a Futuro</span></button>

                    <!-- Upcoming Reservations Box for Free Room -->
                    <div id="drawer-room-reservations-box" style="display: none; margin-top: 14px;">
                        <div class="ns-drawer__card" style="border-left: 4px solid #f59e0b;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                <h4 class="ns-drawer__card-title" style="margin: 0; color: #fde68a;"><span data-i18n>📅 Reserva Próxima</span></h4>
                                <span class="ns-drawer__badge ns-drawer__badge--cleaning" id="drawer-res-status-badge"><span data-i18n>PENDIENTE</span></span>
                            </div>
                            <div class="ns-drawer__info-grid">
                                <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Huésped:</span></span> <strong id="drawer-res-guest-name">---</strong></div>
                                <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Documento:</span></span> <strong id="drawer-res-guest-doc">---</strong></div>
                                <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Ingreso:</span></span> <strong id="drawer-res-checkin-time">---</strong></div>
                                <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Anticipo:</span></span> <strong id="drawer-res-advance-amount" style="color: #34d399;"><span data-i18n>S/ 0.00</span></strong></div>
                            </div>
                            <div style="margin-top: 14px;">
                                <button type="button" class="ns-drawer__btn ns-drawer__btn--success" id="drawer-btn-execute-res-checkin" onclick="executeDrawerReservationCheckin()"><span data-i18n>🏨 Check-In de esta Reserva</span></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="drawer-summary-occupied" class="ns-drawer__section" style="display: none;">
                    <!-- Guest Card Summary -->
                    <div class="ns-drawer__card">
                        <h4 class="ns-drawer__card-title"><span data-i18n>👤 Datos del Huésped Alojado</span></h4>
                        <div class="ns-drawer__info-grid">
                            <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Nombre:</span></span> <strong id="drawer-guest-name">---</strong></div>
                            <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Documento:</span></span> <strong id="drawer-guest-doc">---</strong></div>
                            <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Ingreso:</span></span> <strong id="drawer-checkin-time">---</strong></div>
                            <div class="ns-drawer__info-item"><span style="display: block; font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; letter-spacing: 0.4px;"><span data-i18n>Salida Prevista:</span></span> <strong id="drawer-checkout-time">---</strong></div>
                        </div>
                    </div>

                    <!-- Live Countdown Card -->
                    <div class="ns-drawer__timer-box">
                        <div class="ns-drawer__timer-label"><span data-i18n>⏳ TIEMPO RESTANTE / EXCEDIDO</span></div>
                        <div id="drawer-timer-display" class="ns-drawer__timer-value"><span data-i18n>00h 00m 00s</span></div>
                    </div>

                    <!-- Real Itemized Folio Breakdown Table -->
                    <div class="ns-drawer__card">
                        <h4 class="ns-drawer__card-title"><span data-i18n>💳 Balance de Cuenta (Folio #</span><span id="drawer-folio-id">1</span>)</h4>
                        <table class="ns-drawer__table">
                            <thead>
                                <tr>
                                    <th><span data-i18n>Concepto</span></th>
                                    <th><span data-i18n>Cant.</span></th>
                                    <th><span data-i18n>Total</span></th>
                                </tr>
                            </thead>
                            <tbody id="drawer-folio-charges-body">
                                <tr>
                                    <td colspan="3" style="color: #94a3b8; text-align: center;"><span data-i18n>Cargando desglose...</span></td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="ns-drawer__balance-summary">
                            <div class="ns-drawer__balance-row">
                                <span><span data-i18n>Total Cargos:</span></span>
                                <strong id="drawer-folio-total-amount"><span data-i18n>S/ 0.00</span></strong>
                            </div>
                            <div class="ns-drawer__balance-row" style="color: #34d399;">
                                <span><span data-i18n>Total Pagos/Adelanto:</span></span>
                                <strong id="drawer-folio-total-payments" style="color: #34d399;"><span data-i18n>S/ 0.00</span></strong>
                            </div>
                            <div class="ns-drawer__balance-total">
                                <span><span data-i18n>SALDO PENDIENTE:</span></span>
                                <strong id="drawer-folio-pending-balance" style="color: #f87171; font-size: 1.25rem;"><span data-i18n>S/ 0.00</span></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: ACTION (Check-in or Checkout) -->
            <div id="tab-action" class="ns-drawer__content">
                <!-- Check-in / Reservation Form -->
                <div id="drawer-form-checkin" class="ns-drawer__section">
                    <h3 id="drawer-action-form-title" class="ns-drawer__card-title" style="font-size: 1.15rem; color: #ffffff;"><span data-i18n>🏨 Registro de Hospedaje / Reserva</span></h3>

                    <!-- Selector de Modo Operativo: Check-In Inmediato vs Reserva Futura -->
                    <div class="ns-drawer__form-group">
                        <div class="ns-drawer__label" id="drawer-op-group"><span data-i18n>Tipo de Operación:</span></div>
                        <div class="ns-drawer__pill-group" role="group" aria-labelledby="drawer-op-group">
                            <label class="ns-drawer__pill-option active" id="drawer-pill-op-checkin">
                                <input type="radio" name="operation_mode" value="checkin" checked onchange="toggleDrawerOperationMode('checkin')"><span data-i18n> ⚡ Check-In Inmediato
                            </span></label>
                            <label class="ns-drawer__pill-option" id="drawer-pill-op-reservation">
                                <input type="radio" name="operation_mode" value="reservation" onchange="toggleDrawerOperationMode('reservation')"><span data-i18n> 📅 Reserva a Futuro
                            </span></label>
                        </div>
                    </div>

                    <form onsubmit="handleDrawerActionSubmit(event)">
                        <input type="hidden" id="drawer-checkin-room-id">
                        <input type="hidden" id="drawer-checkin-room-cat-id">
                        <input type="hidden" id="drawer-checkin-reservation-id" value="">

                        <!-- Campo de Fecha de Llegada Futura (Condicional si es Reserva) -->
                        <div id="field-future-arrival" class="ns-drawer__card" style="display: none; border-color: rgba(245, 158, 11, 0.4); margin-bottom: 1rem;">
                            <label for="drawer-future-checkin-at" class="ns-drawer__label" style="color: #fde68a;"><span data-i18n>📅 Fecha y Hora de Llegada Prevista:</span></label>
                            <input type="datetime-local" id="drawer-future-checkin-at" class="ns-drawer__input" onchange="recalculateFutureReservationDates()">
                            <small style="color: #94a3b8; display: block; margin-top: 4px; font-size: 0.8rem;"><span data-i18n>La salida se calculará automáticamente según la tarifa elegida.</span></small>
                        </div>

                        <!-- Selector de Huésped Existente (Padrón Central) -->
                        <div class="ns-drawer__form-group">
                            <label for="drawer-guest-select" class="ns-drawer__label"><span data-i18n>Elegir de Huéspedes Registrados:</span></label>
                            <select id="drawer-guest-select" class="ns-drawer__select" onchange="handleDrawerGuestSelectChange(this)">
                                <option value="" data-i18n>-- Seleccionar Huésped Registrado (Opcional) --</option>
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

                        <!-- Tipo de Documento Switcher -->
                        <div class="ns-drawer__form-group">
                            <div class="ns-drawer__label" id="drawer-doc-group"><span data-i18n>Tipo de Huésped:</span></div>
                            <div class="ns-drawer__pill-group" role="group" aria-labelledby="drawer-doc-group">
                                <label class="ns-drawer__pill-option active" id="drawer-pill-dni">
                                    <input type="radio" name="doc_type_mode" value="DNI" checked onchange="toggleGuestDocType('DNI')"><span data-i18n> 🪪 Persona (DNI)
                                </span></label>
                                <label class="ns-drawer__pill-option" id="drawer-pill-ruc">
                                    <input type="radio" name="doc_type_mode" value="RUC" onchange="toggleGuestDocType('RUC')"><span data-i18n> 🏢 Empresa (RUC)
                                </span></label>
                            </div>
                        </div>
                        
                        <div class="ns-drawer__form-group">
                            <label for="drawer-checkin-doc-number" id="lbl-doc-number" class="ns-drawer__label"><span data-i18n>DNI del Huésped (8 dígitos):</span></label>
                            <div class="ns-drawer__input-group">
                                <input type="text" id="drawer-checkin-doc-number" class="ns-drawer__input" placeholder="Ingrese DNI" maxlength="8" required data-i18n-attrs="placeholder">
                                <button type="button" class="ns-drawer__btn ns-drawer__btn--secondary" style="width: auto; min-width: 100px;" onclick="lookupDrawerGuestDocument()"><span data-i18n>🔍 Buscar</span></button>
                            </div>
                        </div>

                        <div class="ns-drawer__form-group">
                            <label for="drawer-checkin-guest-name" id="lbl-guest-name" class="ns-drawer__label"><span data-i18n>Nombre Completo:</span></label>
                            <input type="text" id="drawer-checkin-guest-name" class="ns-drawer__input" placeholder="Nombres y apellidos del huésped" required data-i18n-attrs="placeholder">
                        </div>

                        <!-- Campo Condicional Empresa (RUC) -->
                        <div id="field-company-address" class="ns-drawer__form-group" style="display: none;">
                            <label for="drawer-checkin-company-address" class="ns-drawer__label"><span data-i18n>Dirección Fiscal de la Empresa:</span></label>
                            <input type="text" id="drawer-checkin-company-address" class="ns-drawer__input" placeholder="Ej: Av. Principal 123, Lima" data-i18n-attrs="placeholder">
                        </div>

                        <!-- Modo de Hospedaje Switcher -->
                        <div class="ns-drawer__form-group">
                            <div class="ns-drawer__label" id="drawer-stay-group"><span data-i18n>Modo de Estancia:</span></div>
                            <div class="ns-drawer__pill-group" role="group" aria-labelledby="drawer-stay-group">
                                <label class="ns-drawer__pill-option active">
                                    <input type="radio" name="stay_mode" value="tariff" checked onchange="toggleStayMode('tariff')"><span data-i18n> ⚡ Tarifa Estándar
                                </span></label>
                                <label class="ns-drawer__pill-option">
                                    <input type="radio" name="stay_mode" value="custom" onchange="toggleStayMode('custom')"><span data-i18n> 📅 Horario Manual Libre
                                </span></label>
                            </div>
                        </div>

                        <div id="field-tariff-select" class="ns-drawer__form-group">
                            <label for="drawer-checkin-tariff-id" class="ns-drawer__label"><span data-i18n>Tarifa de Hospedaje (</span><span id="drawer-tariff-category-label"><span data-i18n>Categoría</span></span>):</label>
                            <select id="drawer-checkin-tariff-id" class="ns-drawer__select" onchange="updateDrawerTariffPrice()">
                                <option value="" data-i18n>Cargando tarifas...</option>
                            </select>
                            <div id="box-calculated-checkout-preview" style="margin-top: 6px; color: #38bdf8; font-size: 0.88rem; display: none;">
                                ⌛ <strong><span data-i18n>Salida Estimada:</span></strong> <span id="drawer-calculated-checkout-text">---</span>
                            </div>
                        </div>

                        <!-- Campos Condicionales Horario Manual -->
                        <div id="fields-custom-datetime" style="display: none;">
                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkin-custom-in" class="ns-drawer__label"><span data-i18n>📅 Fecha/Hora de Entrada Manual:</span></label>
                                <input type="datetime-local" id="drawer-checkin-custom-in" class="ns-drawer__input">
                            </div>

                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkin-custom-out" class="ns-drawer__label"><span data-i18n>⌛ Fecha/Hora de Salida Libre:</span></label>
                                <input type="datetime-local" id="drawer-checkin-custom-out" class="ns-drawer__input">
                            </div>
                        </div>

                        <!-- Modo de Precio Switcher -->
                        <div class="ns-drawer__form-group">
                            <div class="ns-drawer__label" id="drawer-price-group"><span data-i18n>Modo de Precio:</span></div>
                            <div class="ns-drawer__pill-group" role="group" aria-labelledby="drawer-price-group">
                                <label class="ns-drawer__pill-option active">
                                    <input type="radio" name="price_mode" value="normal" checked onchange="togglePriceMode('normal')"><span data-i18n> 💵 Precio Oficial
                                </span></label>
                                <label class="ns-drawer__pill-option">
                                    <input type="radio" name="price_mode" value="custom" onchange="togglePriceMode('custom')"><span data-i18n> ✏️ Modificar Precio
                                </span></label>
                            </div>
                        </div>

                        <div class="ns-drawer__form-group">
                            <label for="drawer-checkin-applied-price" class="ns-drawer__label"><span data-i18n>Precio de Hospedaje (S/):</span></label>
                            <input type="number" step="0.50" id="drawer-checkin-applied-price" class="ns-drawer__input" value="35.00" oninput="calculateAdvanceBalance()" required>
                        </div>

                        <!-- Campo Condicional Motivo Descuento/Modificación -->
                        <div id="field-discount-reason" class="ns-drawer__form-group" style="display: none;">
                            <label for="drawer-checkin-discount-reason" class="ns-drawer__label" style="color: #fbbf24;"><span data-i18n>Motivo del Ajuste de Precio:</span></label>
                            <input type="text" id="drawer-checkin-discount-reason" class="ns-drawer__input" placeholder="Ej: Tarifa corporativa, cliente frecuente..." data-i18n-attrs="placeholder">
                        </div>

                        <!-- Sección de Cobro de Adelanto Inicial -->
                        <div class="ns-drawer__card" style="margin-top: 1rem;">
                            <h4 class="ns-drawer__card-title" style="color: #38bdf8;"><span data-i18n>💳 Pago / Adelanto en Recepción</span></h4>
                            
                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkin-advance-amount" class="ns-drawer__label"><span data-i18n>Monto de Adelanto Pagado (S/):</span></label>
                                <input type="number" step="0.50" id="drawer-checkin-advance-amount" class="ns-drawer__input" value="0.00" min="0" oninput="calculateAdvanceBalance()">
                                <small style="color: #94a3b8; display: block; margin-top: 4px; font-size: 0.8rem;"><span data-i18n>Ingrese 0.00 si paga el 100% al salir, o el total si cancela completo.</span></small>
                            </div>

                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkin-advance-method" class="ns-drawer__label"><span data-i18n>Método de Pago del Adelanto:</span></label>
                                <select id="drawer-checkin-advance-method" class="ns-drawer__select">
                                    <option value="cash" data-i18n>💵 Efectivo</option>
                                    <option value="yape" data-i18n>📱 Yape / Plin</option>
                                    <option value="card" data-i18n>💳 Tarjeta Crédito/Débito</option>
                                    <option value="transfer" data-i18n>🏦 Transferencia Bancaria</option>
                                </select>
                            </div>

                            <div class="ns-drawer__balance-total" style="margin-top: 1rem;">
                                <span><span data-i18n>SALDO RESTANTE A PAGAR:</span></span>
                                <strong id="drawer-checkin-remaining-balance" style="color: #f87171; font-size: 1.15rem;"><span data-i18n>S/ 35.00</span></strong>
                            </div>
                        </div>

                        <button type="submit" id="btn-drawer-action-submit" class="ns-drawer__btn ns-drawer__btn--success" style="margin-top: 1rem;"><span data-i18n>✅ Confirmar Check-In y Registrar</span></button>
                    </form>
                </div>

                <!-- Checkout Form -->
                <div id="drawer-form-checkout" class="ns-drawer__section" style="display: none;">
                    <h3 class="ns-drawer__card-title" style="font-size: 1.15rem; color: #ffffff;"><span data-i18n>🚪 Checkout & Cobro Final</span></h3>
                    <form onsubmit="handleDrawerCheckout(event)">
                        <input type="hidden" id="drawer-checkout-room-id">
                        
                        <div id="checkout-paid-box" class="ns-drawer__alert ns-drawer__alert--success" style="display: none;">
                            <h4><span data-i18n>✅ Estancia 100% Liquidada</span></h4>
                            <p><span data-i18n>El huésped no tiene deudas pendientes. Saldo: </span><strong><span data-i18n>S/ 0.00</span></strong>.</p>
                        </div>

                        <div id="checkout-pending-box" class="ns-drawer__card" style="text-align: center; margin-bottom: 1rem;">
                            <span style="font-size: 0.85rem; text-transform: uppercase; color: #94a3b8; font-weight: 700;"><span data-i18n>Saldo Pendiente a Cobrar:</span></span>
                            <h2 id="drawer-checkout-amount" style="color: #f87171; font-size: 2rem; margin: 6px 0 0 0; font-weight: 800;"><span data-i18n>S/ 0.00</span></h2>
                        </div>

                        <div class="ns-drawer__form-group">
                            <label for="drawer-checkout-doc-type" class="ns-drawer__label"><span data-i18n>Emitir Comprobante SUNAT:</span></label>
                            <select id="drawer-checkout-doc-type" class="ns-drawer__select" onchange="toggleCheckoutInvoiceFields()">
                                <option value="NOTA_VENTA" data-i18n>Nota de Venta Interna</option>
                                <option value="BOLETA" data-i18n>Boleta de Venta Electrónica (B001)</option>
                                <option value="FACTURA" data-i18n>Factura Electrónica (F001)</option>
                            </select>
                        </div>

                        <!-- Campo Condicional Factura SUNAT -->
                        <div id="field-factura-ruc" class="ns-drawer__form-group" style="display: none;">
                            <label for="drawer-checkout-ruc" class="ns-drawer__label" style="color: #38bdf8;"><span data-i18n>RUC del Cliente Factura (11 dígitos):</span></label>
                            <input type="text" id="drawer-checkout-ruc" class="ns-drawer__input" placeholder="Ej: 20601234567" maxlength="11" data-i18n-attrs="placeholder">
                            
                            <label for="drawer-checkout-company" class="ns-drawer__label" style="color: #38bdf8; margin-top: 8px;"><span data-i18n>Razón Social:</span></label>
                            <input type="text" id="drawer-checkout-company" class="ns-drawer__input" placeholder="Razón social empresa" data-i18n-attrs="placeholder">
                        </div>

                        <div id="checkout-payment-fields">
                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkout-payment-method" class="ns-drawer__label"><span data-i18n>Método de Pago de Liquidación:</span></label>
                                <select id="drawer-checkout-payment-method" class="ns-drawer__select">
                                    <option value="cash" data-i18n>💵 Efectivo</option>
                                    <option value="yape" data-i18n>📱 Yape / Plin</option>
                                    <option value="card" data-i18n>💳 Tarjeta de Crédito/Débito</option>
                                    <option value="transfer" data-i18n>🏦 Transferencia Bancaria</option>
                                </select>
                            </div>

                            <div class="ns-drawer__form-group">
                                <label for="drawer-checkout-reference" class="ns-drawer__label"><span data-i18n>N° de Operación / Referencia (Opcional):</span></label>
                                <input type="text" id="drawer-checkout-reference" class="ns-drawer__input" placeholder="Ej: 981240 / POS-4412" data-i18n-attrs="placeholder">
                            </div>
                        </div>

                        <button type="submit" id="btn-checkout-submit" class="ns-drawer__btn ns-drawer__btn--danger" style="margin-top: 1rem;"><span data-i18n>💵 Procesar Pago y Finalizar Checkout</span></button>
                    </form>
                </div>
            </div>

            <!-- TAB 3: POS STORE CHARGES -->
            <div id="tab-store" class="ns-drawer__content">
                <h3 class="ns-drawer__card-title" style="color: #ffffff;"><span data-i18n>🛒 Cargar Productos a la Habitación</span></h3>
                <div class="ns-drawer__products-grid" id="drawer-products-container">
                    <p style="color: #94a3b8;"><span data-i18n>Cargando catálogo...</span></p>
                </div>
            </div>

            <!-- TAB 4: MANAGEMENT (Transfer, Extension, Cleaning) -->
            <div id="tab-manage" class="ns-drawer__content">
                <h3 class="ns-drawer__card-title" style="color: #ffffff;"><span data-i18n>⚙️ Opciones de Gestión</span></h3>

                <div class="ns-drawer__card">
                    <h4 class="ns-drawer__card-title"><span data-i18n>🔄 Transferir Habitación</span></h4>
                    <p style="color: #94a3b8; font-size: 0.88rem; margin: 0 0 10px 0;"><span data-i18n>Mover el huésped actual a otra habitación libre.</span></p>
                    <div class="ns-drawer__form-group">
                        <select id="drawer-transfer-target-room" class="ns-drawer__select" aria-label="Habitación de destino" data-i18n-attrs="aria-label">
                            <option value="" data-i18n>Seleccione habitación libre...</option>
                        </select>
                    </div>
                    <button class="ns-drawer__btn ns-drawer__btn--warning" onclick="handleDrawerTransfer()"><span data-i18n>Realizar Transferencia</span></button>
                </div>

                <div class="ns-drawer__card" style="margin-top: 1rem;">
                    <h4 class="ns-drawer__card-title"><span data-i18n>⏰ Extender Estancia (Horas Extra)</span></h4>
                    <p style="color: #94a3b8; font-size: 0.88rem; margin: 0 0 10px 0;"><span data-i18n>Presione un acceso rápido o ingrese horas y precio manualmente:</span></p>
                    
                    <div class="ns-drawer__presets">
                        <button type="button" class="ns-drawer__preset-btn" onclick="setExtensionPreset(1, 10)"><span data-i18n>+1h (S/ 10)</span></button>
                        <button type="button" class="ns-drawer__preset-btn" onclick="setExtensionPreset(2, 15)"><span data-i18n>+2h (S/ 15)</span></button>
                        <button type="button" class="ns-drawer__preset-btn" onclick="setExtensionPreset(4, 25)"><span data-i18n>+4h (S/ 25)</span></button>
                        <button type="button" class="ns-drawer__preset-btn" onclick="setExtensionPreset(12, 35)"><span data-i18n>+12h (S/ 35)</span></button>
                    </div>

                    <div class="ns-drawer__form-group">
                        <label for="drawer-extension-hours" class="ns-drawer__label"><span data-i18n>Horas a adicionar:</span></label>
                        <input type="number" id="drawer-extension-hours" class="ns-drawer__input" value="2" min="1" max="24">
                    </div>
                    <div class="ns-drawer__form-group">
                        <label for="drawer-extension-price" class="ns-drawer__label"><span data-i18n>Monto Adicional (S/):</span></label>
                        <input type="number" step="1.00" id="drawer-extension-price" class="ns-drawer__input" value="15.00">
                    </div>
                    <button class="ns-drawer__btn ns-drawer__btn--primary" onclick="handleDrawerExtension()"><span data-i18n>Adicionar Horas</span></button>
                </div>

                <div class="ns-drawer__card">
                    <h4 class="ns-drawer__card-title"><span data-i18n>🧹 Estado de Limpieza / Mantenimiento</span></h4>
                    <button class="ns-drawer__btn ns-drawer__btn--secondary" onclick="handleDrawerSetCleaning()"><span data-i18n>Marcar para Limpieza</span></button>
                    <button class="ns-drawer__btn ns-drawer__btn--success" style="margin-top: 8px;" onclick="handleDrawerReleaseCleaning()"><span data-i18n>Liberar Habitación (Limpia)</span></button>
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

        <iframe id="checkout-receipt-pdf-frame" src="" style="width: 100%; height: 60vh; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: #ffffff;"></iframe>

        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
            <div class="d-flex gap-2" id="checkout-receipt-actions">
                <!-- Botones dinámicos de voucher y ESC/POS -->
            </div>
            <button class="btn btn-secondary" onclick="closeCheckoutReceiptModal()"><span data-i18n>Listo / Finalizar</span></button>
        </div>
    </div>
</div>
