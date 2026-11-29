<?php
declare(strict_types=1);

$page_title = 'Tienda POS / Minibar';
$page_styles = ['/assets/css/pages/store.css'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1><span data-i18n>🛒 Punto de Venta (POS) — Tienda del Hotel</span></h1>
        <p class="text-muted"><span data-i18n>Punto de Venta (POS) Tienda: venta directa, carga a habitación y gestión de inventario.</span></p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success" onclick="openModal('modal-create-product')"><span data-i18n>➕ Nuevo Producto</span></button>
        <a href="/" class="btn btn-primary"><span data-i18n>📊 Ir al Dashboard</span></a>
    </div>
</div>

<!-- Metrics Cards -->
<div class="store-metrics-grid mb-3">
    <div class="store-metric-card">
        <div class="metric-icon bg-primary-soft">📦</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Productos Activos</span></span>
            <span class="metric-value" id="metric-products-count">0</span>
        </div>
    </div>

    <div class="store-metric-card">
        <div class="metric-icon bg-warning-soft">⚠️</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Stock Bajo</span></span>
            <span class="metric-value" id="metric-low-stock">0</span>
        </div>
    </div>

    <div class="store-metric-card">
        <div class="metric-icon bg-success-soft">💰</div>
        <div class="metric-info">
            <span class="metric-title"><span data-i18n>Valor del Inventario</span></span>
            <span class="metric-value" id="metric-inventory-value"><span data-i18n>S/ 0.00</span></span>
        </div>
    </div>
</div>

<!-- POS Layout -->
<div class="pos-layout">
    <!-- Left Column: Product Catalog -->
    <div class="card">
        <div class="catalog-search-bar">
            <div class="search-box flex-1">
                <span class="search-icon">🔍</span>
                <label for="filter-products-input" class="store-visually-hidden"><span data-i18n>Buscar productos por nombre o SKU</span></label>
                <input type="text" id="filter-products-input" class="search-input" placeholder="Buscar producto por nombre o SKU..." onkeyup="filterProductsCatalog()" data-i18n-attrs="placeholder">
            </div>
        </div>

        <div class="pos-catalog-grid" id="pos-catalog-container">
            <p class="text-muted text-center"><span data-i18n>Cargando catálogo...</span></p>
        </div>
    </div>

    <!-- Right Column: Cart -->
    <div class="pos-cart-panel" id="pos-cart-panel">
        <h2><span data-i18n>🛒 Carrito de Compras</span></h2>

        <ul class="cart-items-list" id="store-cart-items" aria-live="polite">
            <li class="cart-empty-msg"><span data-i18n>El carrito está vacío.</span></li>
        </ul>

        <div class="cart-total-bar">
            <span class="cart-total-label"><span data-i18n>TOTAL:</span></span>
            <span class="cart-total-amount" id="store-cart-total"><span data-i18n>S/ 0.00</span></span>
        </div>

        <div class="cart-actions">
            <button type="button" class="btn btn-success" id="btn-sell-direct" onclick="processDirectSale()" disabled><span data-i18n>💵 Venta Directa (Contado)</span></button>
            <button type="button" class="btn btn-warning" id="btn-charge-room" onclick="openChargeToRoomModal()" disabled><span data-i18n>🏨 Cargar a Habitación</span></button>
        </div>
    </div>
</div>

<!-- MODAL: CREATE PRODUCT -->
<div id="modal-create-product" class="modal" role="dialog" aria-modal="true" aria-labelledby="create-product-title">
    <div class="modal-content" style="max-width: 560px;">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-create-product')" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="create-product-title" class="store-modal-title"><span data-i18n>➕ Registrar Nuevo Producto</span></h2>

        <form id="form-create-product" onsubmit="handleCreateProduct(event)">
            <div class="form-group">
                <label for="product-name"><span data-i18n>Nombre del Producto *</span></label>
                <input type="text" id="product-name" class="form-control" placeholder="Ej: Coca-Cola 500ml" required data-i18n-attrs="placeholder">
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label for="product-sku"><span data-i18n>SKU (Opcional)</span></label>
                    <input type="text" id="product-sku" class="form-control" placeholder="Ej: BEB-001" data-i18n-attrs="placeholder">
                </div>
                <div class="form-group">
                    <label for="product-description"><span data-i18n>Descripción (Opcional)</span></label>
                    <input type="text" id="product-description" class="form-control" placeholder="Breve descripción" data-i18n-attrs="placeholder">
                </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label for="product-sale-price"><span data-i18n>Precio de Venta (S/) *</span></label>
                    <input type="number" id="product-sale-price" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label for="product-cost-price"><span data-i18n>Precio de Costo (S/)</span></label>
                    <input type="number" id="product-cost-price" class="form-control" step="0.01" min="0" placeholder="0.00" value="0">
                </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label for="product-stock"><span data-i18n>Stock Inicial</span></label>
                    <input type="number" id="product-stock" class="form-control" min="0" placeholder="0" value="0">
                </div>
                <div class="form-group">
                    <label for="product-min-stock"><span data-i18n>Stock Mínimo (Alerta)</span></label>
                    <input type="number" id="product-min-stock" class="form-control" min="0" placeholder="5" value="5">
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block mt-3"><span data-i18n>💾 Guardar Producto</span></button>
        </form>
    </div>
</div>

<!-- Cashbox Alert Banner (Hidden if open) -->
<div id="store-cashbox-alert" class="alert alert-warning mb-3" role="alert" style="display: none;">
    <span>⚠️ <strong><span data-i18n>Caja Cerrada:</span></strong><span data-i18n> No hay un turno de caja abierto para registrar pagos en efectivo.</span></span>
    <a href="/caja" class="btn btn-sm btn-outline-warning ml-2"><span data-i18n>Abrir Turno en Caja</span></a>
</div>

<!-- MODAL: SELECT ROOM FOR CHARGE -->
<div id="modal-charge-room" class="modal" role="dialog" aria-modal="true" aria-labelledby="charge-room-title">
    <div class="modal-content" style="max-width: 520px;">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-charge-room')" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="charge-room-title" class="store-modal-title"><span data-i18n>🏨 Seleccionar Habitación para Cargar Consumo</span></h2>

        <div class="room-select-list" id="room-select-list">
            <p class="text-muted text-center"><span data-i18n>Cargando habitaciones ocupadas...</span></p>
        </div>

        <button type="button" class="btn btn-warning btn-block mt-3" id="btn-confirm-charge-room" onclick="confirmChargeToRoom()" disabled><span data-i18n>
            ✅ Confirmar Cargo a Habitación
        </span></button>
    </div>
</div>

<!-- MODAL: STORE DIRECT SALE CHECKOUT (Comprobante y Métodos de Pago) -->
<div id="modal-store-checkout" class="modal" role="dialog" aria-modal="true" aria-labelledby="store-checkout-title">
    <div class="modal-content" style="max-width: 540px;">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-store-checkout')" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="store-checkout-title" class="store-modal-title"><span data-i18n>💵 Finalizar Venta Directa POS</span></h2>

        <div class="checkout-balance-box mb-3" style="background: rgba(15, 23, 42, 0.6); padding: 14px; border-radius: 6px; text-align: center; border: 1px solid var(--border-color);">
            <span class="text-muted" style="font-size: 0.85rem; text-transform: uppercase;"><span data-i18n>Total a Cobrar:</span></span>
            <p id="store-checkout-total-amount" class="text-success" style="font-size: 1.8rem; margin: 4px 0 0 0; font-weight: 800;"><span data-i18n>S/ 0.00</span></p>
        </div>

        <form id="form-store-checkout" onsubmit="executeStoreCheckout(event)">
            <div class="form-group">
                <label for="store-checkout-doc-type"><span data-i18n>Emitir Comprobante:</span></label>
                <select id="store-checkout-doc-type" class="form-control" onchange="toggleStoreInvoiceFields()">
                    <option value="NOTA_VENTA" data-i18n>Nota de Venta Interna</option>
                    <option value="BOLETA" data-i18n>Boleta de Venta Electrónica (B001)</option>
                    <option value="FACTURA" data-i18n>Factura Electrónica (F001)</option>
                </select>
            </div>

            <!-- Campos Dinámicos para Factura SUNAT -->
            <div id="field-store-factura-ruc" class="form-group" style="display: none;">
                <label for="store-checkout-ruc" class="text-info"><span data-i18n>RUC del Cliente (11 dígitos):</span></label>
                <input type="text" id="store-checkout-ruc" class="form-control" placeholder="Ej: 20601234567" maxlength="11" data-i18n-attrs="placeholder">
                
                <label for="store-checkout-company" class="text-info mt-2"><span data-i18n>Razón Social:</span></label>
                <input type="text" id="store-checkout-company" class="form-control" placeholder="Razón Social de la Empresa" data-i18n-attrs="placeholder">
            </div>

            <div class="form-group">
                <label for="store-checkout-payment-method"><span data-i18n>Método de Pago:</span></label>
                <select id="store-checkout-payment-method" class="form-control">
                    <option value="cash" data-i18n>💵 Efectivo</option>
                    <option value="yape" data-i18n>🟣 Yape / Plin</option>
                    <option value="card" data-i18n>💳 Tarjeta de Crédito / Débito</option>
                    <option value="transfer" data-i18n>🏦 Transferencia Bancaria</option>
                </select>
            </div>

            <div class="form-group">
                <label for="store-checkout-reference"><span data-i18n>N° de Operación / Referencia (Opcional):</span></label>
                <input type="text" id="store-checkout-reference" class="form-control" placeholder="Ej: 981240 / POS-4412" data-i18n-attrs="placeholder">
            </div>

            <button type="submit" id="btn-submit-store-checkout" class="btn btn-success btn-block mt-3"><span data-i18n>
                💵 Confirmar Pago y Emitir Venta
            </span></button>
        </form>
    </div>
</div>

<!-- MODAL: RECIBO / VOUCHER TÉRMICO TRAS VENTA DIRECTA POS -->
<div id="modal-store-receipt" class="modal" role="dialog" aria-modal="true" aria-labelledby="store-receipt-title">
    <div class="modal-content" style="max-width: 520px; background: var(--bg-card);">
        <button type="button" class="close" aria-label="Cerrar ventana" onclick="closeModal('modal-store-receipt')" data-i18n-attrs="aria-label">&times;</button>
        <h2 id="store-receipt-title" class="store-modal-title store-modal-title--compact"><span data-i18n>🧾 Comprobante de Venta Emitido</span></h2>

        <iframe id="store-receipt-pdf-frame" title="Vista previa del comprobante de venta" src="" style="width: 100%; height: 60vh; border: 1px solid var(--border-color); border-radius: var(--radius-sm); background: #ffffff;" data-i18n-attrs="title"></iframe>

        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
            <div class="d-flex gap-2" id="store-receipt-actions">
                <!-- Botones dinámicos de voucher y ESC/POS -->
            </div>
            <button type="button" class="btn btn-secondary" onclick="closeModal('modal-store-receipt')"><span data-i18n>Listo / Cerrar</span></button>
        </div>
    </div>
</div>

<script src="/assets/js/pages/store.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
