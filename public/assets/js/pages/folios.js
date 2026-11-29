/**
 * CS-Hotel: Folios / Estados de Cuenta Frontend Logic
 */

let activeFolioTab = 'all';
let foliosData = [];

document.addEventListener('DOMContentLoaded', () => {
    loadFoliosData();
    window.addEventListener('popstate', () => {
        applyUrlParams();
    });
});

async function loadFoliosData() {
    try {
        const result = await apiFetch('/api/rooms');

        if (result.data.status !== 'success' || !Array.isArray(result.data.data)) {
            renderEmptyTable('Error al cargar los datos.');
            return;
        }

        foliosData = [];
        const rooms = result.data.data;

        rooms.forEach(room => {
            if (room.status === 'occupied' && room.current_stay) {
                const stay = room.current_stay;
                foliosData.push({
                    folio_id: stay.id,
                    stay_id: stay.id,
                    room_number: room.number,
                    category_name: room.category_name || room.category || 'General',
                    guest_name: stay.guest_name || 'Sin Nombre',
                    guest_doc: stay.guest_doc || '---',
                    status: 'open',
                    total_charges: Number.parseFloat(stay.total_charges) || 0,
                    total_payments: Number.parseFloat(stay.total_payments) || 0,
                    pending_balance: Number.parseFloat(stay.pending_balance) || 0,
                    charges: stay.charges || [],
                    payments: stay.payments || [],
                    check_in_at: stay.check_in_at || '',
                });
            }
        });

        updateMetrics();
        renderFoliosTable();
        applyUrlParams();
        } catch {
        renderEmptyTable('Error de conexión al cargar folios.');
    }
}

function updateMetrics() {
    const openFolios = foliosData.filter(f => f.status === 'open');
    const totalCharges = openFolios.reduce((sum, f) => sum + f.total_charges, 0);
    const totalPayments = openFolios.reduce((sum, f) => sum + f.total_payments, 0);
    const totalPending = openFolios.reduce((sum, f) => sum + f.pending_balance, 0);

    HotelI18n.setText(document.getElementById('metric-folios-open'), openFolios.length);
    HotelI18n.setText(document.getElementById('metric-total-charges'), HotelI18n.message("S/ {0}", [totalCharges.toFixed(2)]));
    HotelI18n.setText(document.getElementById('metric-total-payments'), HotelI18n.message("S/ {0}", [totalPayments.toFixed(2)]));
    HotelI18n.setText(document.getElementById('metric-pending-balance'), HotelI18n.message("S/ {0}", [totalPending.toFixed(2)]));

    const allCount = foliosData.length;
    const openCount = openFolios.length;
    const closedCount = foliosData.filter(f => f.status === 'closed').length;

    HotelI18n.setText(document.getElementById('tab-count-all'), allCount);
    HotelI18n.setText(document.getElementById('tab-count-open'), openCount);
    HotelI18n.setText(document.getElementById('tab-count-closed'), closedCount);
}

function renderFoliosTable() {
    const tbody = document.getElementById('table-folios-body');

    if (foliosData.length === 0) {
        renderEmptyTable('No hay folios registrados actualmente.');
        return;
    }

    let html = '';
    foliosData.forEach(folio => {
        const statusBadge = folio.status === 'open'
            ? "<span class=\"folio-status-open\"><span data-i18n>📂 Abierto</span></span>"
            : "<span class=\"folio-status-closed\"><span data-i18n>🔒 Cerrado</span></span>";

        const balanceClass = folio.pending_balance > 0 ? 'text-danger' : 'text-success';
        const balanceText = folio.pending_balance > 0
            ? `S/ ${folio.pending_balance.toFixed(2)}`
            : `S/ 0.00 ✅`;

        const searchStr = `${folio.folio_id} ${folio.room_number} ${folio.guest_name} ${folio.guest_doc} ${folio.category_name}`.toLowerCase();

        html += `
            <tr data-status="${folio.status}" data-search="${searchStr}" data-stay-id="${folio.stay_id}">
                <td><strong>#${folio.folio_id}</strong></td>
                <td><span data-i18n>Hab. </span>${folio.room_number} <small class="text-muted">(${folio.category_name})</small></td>
                <td>${folio.guest_name}</td>
                <td>${statusBadge}</td>
                <td><span data-i18n>S/ </span>${Number(folio.total_charges).toFixed(2)}</td>
                <td><span data-i18n>S/ </span>${Number(folio.total_payments).toFixed(2)}</td>
                <td><strong class="${balanceClass}">${balanceText}</strong></td>
                <td>
                    <button class="btn btn-sm btn-outline-info" onclick="openFolioDetailModal(${folio.stay_id})"><span data-i18n>📋 Ver Detalle</span></button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    filterFoliosTable(false);
}

function renderEmptyTable(message) {
    document.getElementById('table-folios-body').innerHTML =
        `<tr class="empty-row"><td colspan="8" class="text-center text-muted py-3">${message}</td></tr>`;
}

function filterFoliosByTab(status, tabBtn, updateUrl = true) {
    activeFolioTab = status;

    const allButtons = document.querySelectorAll('.folios-tabs-bar .tab-btn');
    allButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.setAttribute('aria-pressed', 'false');
    });

    if (tabBtn) {
        tabBtn.classList.add('active');
        tabBtn.setAttribute('aria-pressed', 'true');
    }

    filterFoliosTable(updateUrl);
}

function filterFoliosTable(updateUrl = true) {
    const searchInput = document.getElementById('filter-folios-input');
    const term = searchInput ? searchInput.value.toLowerCase().trim() : '';

    const rows = document.querySelectorAll('#table-folios-body tr');
    rows.forEach(row => {
        if (row.classList.contains('empty-row')) return;

        const rowStatus = row.getAttribute('data-status');
        const rowSearch = row.getAttribute('data-search') || '';

        const matchesTab = activeFolioTab === 'all' || rowStatus === activeFolioTab;
        const matchesSearch = term === '' || rowSearch.includes(term);

        row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
    });

    if (updateUrl) {
        updateFolioUrlParams();
    }
}

function updateFolioUrlParams() {
    const url = new URL(window.location.href);

    if (activeFolioTab && activeFolioTab !== 'all') {
        url.searchParams.set('status', activeFolioTab);
    } else {
        url.searchParams.delete('status');
    }

    const searchInput = document.getElementById('filter-folios-input');
    const term = searchInput ? searchInput.value.trim() : '';
    if (term) {
        url.searchParams.set('search', term);
    } else {
        url.searchParams.delete('search');
    }

    window.history.replaceState({}, '', url.toString());
}

function clearFolioUrlParams() {
    const url = new URL(window.location.href);
    url.searchParams.delete('stay_id');
    window.history.replaceState({}, '', url.toString());
}

function applyUrlParams() {
    const params = new URLSearchParams(window.location.search);

    // Status tab
    const statusParam = params.get('status');
    if (statusParam) {
        const matchingBtn = document.querySelector(`.folios-tabs-bar .tab-btn[data-status="${statusParam}"]`);
        if (matchingBtn) {
            filterFoliosByTab(statusParam, matchingBtn, false);
        }
    }

    // Search
    const searchParam = params.get('search');
    const searchInput = document.getElementById('filter-folios-input');
    if (searchParam !== null && searchInput) {
        searchInput.value = searchParam;
        filterFoliosTable(false);
    }

    // Deep-link stay_id
    const stayIdParam = params.get('stay_id');
    if (stayIdParam) {
        const targetId = Number.parseInt(stayIdParam, 10);
        if (!Number.isNaN(targetId)) {
            openFolioDetailModal(targetId, false);
        }
    }
}

function openFolioDetailModal(stayId, updateUrl = true) {
    const folio = foliosData.find(f => f.stay_id === stayId);

    if (!folio) {
        if (typeof showToast === 'function') {
            showToast(HotelI18n.message("Folio para estancia #{0} no encontrado.", [stayId]), 'warning');
        }
        return;
    }

    if (updateUrl) {
        const url = new URL(window.location.href);
        url.searchParams.set('stay_id', stayId);
        window.history.replaceState({}, '', url.toString());
    }

    // Title
    HotelI18n.setText(document.getElementById('folio-detail-title'), HotelI18n.message("📋 Folio #{0} — Hab. {1} — {2}", [folio.folio_id, folio.room_number, folio.guest_name]));

    // Summary
    HotelI18n.setText(document.getElementById('folio-detail-charges'), HotelI18n.message("S/ {0}", [Number(folio.total_charges).toFixed(2)]));
    HotelI18n.setText(document.getElementById('folio-detail-payments'), HotelI18n.message("S/ {0}", [Number(folio.total_payments).toFixed(2)]));

    const balanceEl = document.getElementById('folio-detail-balance');
    HotelI18n.setText(balanceEl, Number(folio.pending_balance) > 0 ? HotelI18n.message("S/ {0}", [Number(folio.pending_balance).toFixed(2)]) : HotelI18n.message('S/ 0.00 ✅ Pagado'));
    balanceEl.className = Number(folio.pending_balance) > 0
        ? 'summary-value text-balance-positive'
        : 'summary-value text-balance-zero';

    // Charges table
    const chargesBody = document.getElementById('folio-charges-body');
    if (folio.charges.length === 0) {
        chargesBody.innerHTML = "<tr><td colspan=\"5\" class=\"text-center text-muted\"><span data-i18n>Sin cargos registrados.</span></td></tr>";
    } else {
        const chargeTypeLabels = {
            'accommodation': '🏨 Alojamiento',
            'extension': '⏰ Extensión',
            'store_item': '🛒 Consumo',
            'service': '🛎️ Servicio',
            'penalty': '⚠️ Penalidad',
            'adjustment': '🔄 Ajuste',
        };

        let chargesHtml = '';
        folio.charges.forEach(c => {
            const typeLabel = chargeTypeLabels[c.charge_type] || c.charge_type;
            const amount = Number.parseFloat(c.total_amount);
            const amountClass = amount < 0 ? 'text-danger' : '';
            const reversalBadge = amount < 0 ? " <span class=\"badge-reversal\"><span data-i18n>REVERSO</span></span>" : '';

            chargesHtml += `
                <tr>
                    <td><span data-i18n>${typeLabel}</span>${reversalBadge}</td>
                    <td>${c.description}</td>
                    <td>${c.quantity}</td>
                    <td><span data-i18n>S/ </span>${Number.parseFloat(c.unit_price).toFixed(2)}</td>
                    <td class="${amountClass}"><strong><span data-i18n>S/ </span>${amount.toFixed(2)}</strong></td>
                </tr>
            `;
        });
        chargesBody.innerHTML = chargesHtml;
    }

    // Payments table
    const paymentsBody = document.getElementById('folio-payments-body');
    if (folio.payments.length === 0) {
        paymentsBody.innerHTML = "<tr><td colspan=\"5\" class=\"text-center text-muted\"><span data-i18n>Sin abonos registrados.</span></td></tr>";
    } else {
        const paymentTypeLabels = {
            'advance': '💵 Adelanto',
            'partial': '💳 Pago Parcial',
            'final': '✅ Pago Final',
            'settlement': '🏦 Liquidación',
        };

        const methodLabels = {
            'cash': '💵 Efectivo',
            'yape': '🟣 Yape',
            'plin': '🔵 Plin',
            'card': '💳 Tarjeta',
            'transfer': '🏦 Transferencia',
        };

        let paymentsHtml = '';
        folio.payments.forEach(p => {
            const typeLabel = paymentTypeLabels[p.payment_type] || p.payment_type;
            const methodLabel = methodLabels[p.payment_method] || p.payment_method;

            paymentsHtml += `
                <tr>
                    <td><span data-i18n>${typeLabel}</span></td>
                    <td><strong class="text-success"><span data-i18n>S/ </span>${Number.parseFloat(p.amount).toFixed(2)}</strong></td>
                    <td><span data-i18n>${methodLabel}</span></td>
                    <td>${p.reference_number || '—'}</td>
                    <td>${p.created_at || '—'}</td>
                </tr>
            `;
        });
        paymentsBody.innerHTML = paymentsHtml;
    }

    openModal('modal-folio-detail');
}
