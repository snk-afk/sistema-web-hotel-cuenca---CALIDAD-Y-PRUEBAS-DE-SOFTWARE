<?php declare(strict_types=1); ?>

<div id="modal-extension" class="modal">
    <div class="modal-content">
        <button type="button" class="close" onclick="closeModal('modal-extension')" aria-label="Cerrar ventana de extensión" data-i18n-attrs="aria-label">&times;</button>
        <h3><span data-i18n>⏳ Extensión de Horas de Hospedaje</span></h3>
        <form id="form-extension" onsubmit="handleExtensionSubmit(event)">
            <input type="hidden" id="extension-room-id">
            
            <div class="form-group">
                <label for="extension-room-number"><span data-i18n>Habitación:</span></label>
                <input type="text" id="extension-room-number" readonly class="form-control">
            </div>

            <div class="form-group">
                <label for="extension-added-hours"><span data-i18n>Horas Adicionales:</span></label>
                <input type="number" id="extension-added-hours" class="form-control" value="2" min="1">
            </div>

            <div class="form-group">
                <label for="extension-added-price"><span data-i18n>Precio Adicional (S/):</span></label>
                <input type="number" step="0.50" id="extension-added-price" class="form-control" value="10.00">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-info"><span data-i18n>⏱️ Adicionar Horas</span></button>
                <button type="button" class="btn btn-light" onclick="closeModal('modal-extension')"><span data-i18n>Cancelar</span></button>
            </div>
        </form>
    </div>
</div>
