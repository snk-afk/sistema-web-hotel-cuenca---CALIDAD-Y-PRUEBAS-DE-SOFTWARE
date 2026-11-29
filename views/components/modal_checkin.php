<?php declare(strict_types=1); ?>

<div id="modal-checkin" class="modal">
    <div class="modal-content">
        <button type="button"
                class="close"
                onclick="closeModal('modal-checkin')"
                aria-label="Cerrar ventana de check-in" data-i18n-attrs="aria-label">
            &times;
        </button>

        <h3><span data-i18n>🏨 Hospedar Habitación (Check-In Express)</span></h3>
        <form id="form-checkin" onsubmit="handleCheckinSubmit(event)">
            <input type="hidden" id="checkin-room-id" name="room_id">

            <div class="form-group">
                <label for="checkin-room-number"><span data-i18n>Número de Habitación:</span></label>
                <input type="text" id="checkin-room-number" readonly class="form-control">
            </div>

            <div class="form-group">
                <label for="checkin-doc-number"><span data-i18n>Documento Huésped (DNI / RUC):</span></label>
                <div class="input-group">
                    <input type="text" id="checkin-doc-number" class="form-control" placeholder="Ej: 72819283" data-i18n-attrs="placeholder">
                    <button type="button" class="btn btn-secondary" onclick="lookupGuestDocument()"><span data-i18n>🔍 Buscar (JSONPE)</span></button>
                </div>
            </div>

            <div class="form-group">
                <label for="checkin-guest-name"><span data-i18n>Nombre Completo / Razón Social:</span></label>
                <input type="text" id="checkin-guest-name" class="form-control" placeholder="Nombre de huésped" data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="checkin-tariff-id"><span data-i18n>Tarifa:</span></label>
                <select id="checkin-tariff-id" class="form-control">
                    <option value="1" data-i18n>12 Horas (S/ 45.00)</option>
                    <option value="2" data-i18n>24 Horas / Día Completo (S/ 80.00)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="checkin-applied-price"><span data-i18n>Precio Aplicado (S/):</span></label>
                <input type="number" step="0.50" id="checkin-applied-price" class="form-control" value="45.00">
            </div>

            <div class="form-group">
                <label for="checkin-discount-reason"><span data-i18n>Motivo de Descuento (Si aplica):</span></label>
                <input type="text" id="checkin-discount-reason" class="form-control" placeholder="Opcional" data-i18n-attrs="placeholder">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success"><span data-i18n>✅ Registrar Check-In</span></button>
                <button type="button" class="btn btn-light" onclick="closeModal('modal-checkin')"><span data-i18n>Cancelar</span></button>
            </div>
        </form>
    </div>
</div>
