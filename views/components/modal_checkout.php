<?php declare(strict_types=1); ?>


<div id="modal-checkout" class="modal">
    <div class="modal-content">

        <button
            type="button"
            class="close"
            onclick="closeModal('modal-checkout')"
            aria-label="Cerrar ventana de checkout" data-i18n-attrs="aria-label">
            &times;
        </button>

        <h3><span data-i18n>🔑 Checkout y Cobro de Habitación</span></h3>

        <form id="form-checkout" onsubmit="handleCheckoutSubmit(event)">

            <input type="hidden" id="checkout-room-id" name="room_id">

            <div class="form-group">
                <label for="checkout-room-number"><span data-i18n>
                    Habitación:
                </span></label>
                <input
                    type="text"
                    id="checkout-room-number"
                    readonly
                    class="form-control">
            </div>

            <div class="form-group">
                <label for="checkout-pending-balance"><span data-i18n>
                    Total Pendiente a Cobrar (S/):
                </span></label>
                <input
                    type="text"
                    id="checkout-pending-balance"
                    readonly
                    class="form-control highlight-balance">
            </div>

            <div class="form-group">
                <label for="checkout-doc-type"><span data-i18n>
                    Comprobante de Pago:
                </span></label>
                <select
                    id="checkout-doc-type"
                    class="form-control">
                    <option value="BOLETA" data-i18n>
                        Boleta Electrónica (B001)
                    </option>
                    <option value="FACTURA" data-i18n>
                        Factura Electrónica (F001)
                    </option>
                    <option value="NOTA_VENTA" data-i18n>
                        Nota de Venta / Ticket (NV01)
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><span data-i18n>
                    🧾 Cobrar y Hacer Checkout
                </span></button>

                <button
                    type="button"
                    class="btn btn-light"
                    onclick="closeModal('modal-checkout')"><span data-i18n>
                    Cancelar
                </span></button>
            </div>

        </form>
    </div>
</div>
