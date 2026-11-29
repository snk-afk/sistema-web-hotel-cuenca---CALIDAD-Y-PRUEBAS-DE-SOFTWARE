<?php declare(strict_types=1); ?>
<div id="modal-transfer" class="modal">
    <div class="modal-content">
        <button type="button" class="close" onclick="closeModal('modal-transfer')" aria-label="Cerrar transferencia" data-i18n-attrs="aria-label">&times;</button>
        <h3><span data-i18n>🔄 Transferencia de Habitación</span></h3>
        <form id="form-transfer" onsubmit="handleTransferSubmit(event)">
            <input type="hidden" id="transfer-from-room-id">
            
            <div class="form-group">
                <label for="transfer-from-room-number"><span data-i18n>Habitación Origen:</span></label>
                <input type="text" id="transfer-from-room-number" readonly class="form-control">
            </div>

            <div class="form-group">
                <label for="transfer-to-room-id"><span data-i18n>Habitación Destino (Solo Libres):</span></label>
                <select id="transfer-to-room-id" class="form-control">
                    <!-- Populated dynamically -->
                </select>
            </div>

            <div class="form-group">
                <label for="transfer-reason"><span data-i18n>Motivo del Cambio:</span></label>
                <input type="text" id="transfer-reason" class="form-control" required placeholder="Ej: Aire acondicionado averiado" data-i18n-attrs="placeholder">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning"><span data-i18n>🔄 Confirmar Transferencia</span></button>
                <button type="button" class="btn btn-light" onclick="closeModal('modal-transfer')"><span data-i18n>Cancelar</span></button>
            </div>
        </form>
    </div>
</div>

