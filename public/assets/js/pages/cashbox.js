/**
 * CS-Hotel: Cashbox Management Frontend Logic
 * Shifts, Movements, Live Arqueo & Reconciliation
 */

let currentCashboxShift = null;


document.addEventListener('DOMContentLoaded', () => {
    loadCashboxShift().catch(error => {
        console.error('Error al cargar el turno de caja:', error);
    });

    loadCashboxHistory().catch(error => {
        console.error('Error al cargar el historial de caja:', error);
    });
});


// ─── LOAD CURRENT SHIFT ────────────────────────────────────


async function loadCashboxShift() {
    try {
        const result = await apiFetch('/api/cashbox/current');

        if (result.data.status === 'success' && result.data.data) {
            currentCashboxShift = result.data.data;
            renderActiveShift();
        } else {
            currentCashboxShift = null;
            renderNoShift();
        }
    } catch (e) {
        console.error('Error cargando turno de caja:', e);
        renderNoShift();
    }
}

function renderNoShift() {
    const noShiftCont = document.getElementById('cashbox-no-shift-container');
    const activeCont = document.getElementById('cashbox-active-shift-container');
    const headerActions = document.getElementById('cashbox-header-actions');

    if (noShiftCont) noShiftCont.style.display = 'block';
    if (activeCont) activeCont.style.display = 'none';
    if (headerActions) headerActions.style.display = 'none';
}

function renderActiveShift() {
    const noShiftCont = document.getElementById('cashbox-no-shift-container');
    const activeCont = document.getElementById('cashbox-active-shift-container');
    const headerActions = document.getElementById('cashbox-header-actions');

    if (noShiftCont) noShiftCont.style.display = 'none';
    if (activeCont) activeCont.style.display = 'block';
    if (headerActions) headerActions.style.display = 'flex';

    const s = currentCashboxShift;
    const initialCash = Number.parseFloat(s.initial_cash) || 0;
    const expectedCash = Number.parseFloat(s.expected_cash) || 0;
    const movements = s.movements || [];

    // Calculate Incomes & Expenses
    let totalIncomes = 0;
    let totalExpenses = 0;
    let totalDigital = 0;

    movements.forEach(m => {
        const amt = Number.parseFloat(m.amount) || 0;
        if (m.type === 'income') {
            totalIncomes += amt;
            if (m.payment_method !== 'cash') {
                totalDigital += amt;
            }
        } else if (m.type === 'expense') {
            totalExpenses += amt;
        }
    });

    // Update Metrics
    HotelI18n.setText(document.getElementById('metric-initial-cash'), HotelI18n.message("S/ {0}", [initialCash.toFixed(2)]));
    HotelI18n.setText(document.getElementById('metric-total-incomes'), HotelI18n.message("S/ {0}", [totalIncomes.toFixed(2)]));
    HotelI18n.setText(document.getElementById('metric-total-expenses'), HotelI18n.message("S/ {0}", [totalExpenses.toFixed(2)]));
    HotelI18n.setText(document.getElementById('metric-expected-cash'), HotelI18n.message("S/ {0}", [expectedCash.toFixed(2)]));

    // Shift Info Details
    HotelI18n.setText(document.getElementById('shift-id-display'), s.id);
    HotelI18n.setText(document.getElementById('shift-opened-at-display'), s.opened_at || HotelI18n.message('---'));
    HotelI18n.setText(document.getElementById('shift-movements-count'), HotelI18n.message("{0} registrados", [movements.length]));
    HotelI18n.setText(document.getElementById('shift-digital-payments'), HotelI18n.message("S/ {0}", [totalDigital.toFixed(2)]));

    // Movements Table
    const tbody = document.getElementById('table-cashbox-movements-body');
    if (movements.length === 0) {
        tbody.innerHTML = "<tr><td colspan=\"6\" class=\"text-center text-muted py-3\"><span data-i18n>No hay movimientos registrados en este turno aún.</span></td></tr>";
        return;
    }

    let rowsHtml = '';
    movements.forEach((m, idx) => {
        const isIncome = m.type === 'income';
        const typeBadge = isIncome
            ? "<span class=\"badge-income\"><span data-i18n>💰 Ingreso (+)</span></span>"
            : "<span class=\"badge-expense\"><span data-i18n>💸 Egreso (−)</span></span>";

        const amountClass = isIncome ? 'text-success' : 'text-danger';
        const sign = isIncome ? '+' : '−';
        const amt = Number.parseFloat(m.amount) || 0;

        const methodLabels = {
            'cash': '💵 Efectivo',
            'yape': '🟣 Yape',
            'plin': '🔵 Plin',
            'card': '💳 Tarjeta',
            'transfer': '🏦 Transferencia',
        };
        const methodLabel = methodLabels[m.payment_method] || m.payment_method;

        rowsHtml += `
            <tr>
                <td><strong>#${m.id || (idx + 1)}</strong></td>
                <td>${m.created_at || '---'}</td>
                <td>${typeBadge}</td>
                <td>${escapeHtml(m.concept || 'Movimiento de caja')}</td>
                <td><span data-i18n>${methodLabel}</span></td>
                <td class="${amountClass}"><strong>${sign}<span data-i18n> S/ </span>${amt.toFixed(2)}</strong></td>
            </tr>
        `;
    });

    tbody.innerHTML = rowsHtml;
}

// ─── OPEN SHIFT ────────────────────────────────────────────

async function submitCashboxAction({ endpoint, payload, buttonId, pendingLabel, readyLabel, errorMessage, connectionMessage, onSuccess }) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.disabled = true;
        HotelI18n.setText(button, HotelI18n.message(pendingLabel));
    }

    try {
        const result = await apiFetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        if (result.ok && result.data.status === 'success') {
            onSuccess(result);
            loadCashboxShift().catch(error => console.error('Error al actualizar el turno de caja:', error));
        } else if (typeof showToast === 'function') {
            showToast(HotelI18n.message('{0}{1}', [HotelI18n.message('❌ '), (result.data.message ? HotelI18n.message(result.data.message) : HotelI18n.message(errorMessage))]), 'error');
        }
    } catch (error) {
        if (typeof showToast === 'function') showToast(HotelI18n.message(connectionMessage), 'error');
    } finally {
        if (button) {
            button.disabled = false;
            HotelI18n.setText(button, HotelI18n.message(readyLabel));
        }
    }
}

async function handleOpenShiftSubmit(event) {
    event.preventDefault();

    const initialCash = Number.parseFloat(document.getElementById('open-initial-cash').value) || 0;
    const notes = document.getElementById('open-shift-notes').value.trim() || null;

    await submitCashboxAction({
        endpoint: '/api/cashbox/open',
        payload: { initial_cash: initialCash, notes },
        buttonId: 'btn-submit-open-shift',
        pendingLabel: '⏳ Aperturando turno...',
        readyLabel: '🔓 Abrir Turno de Caja Chica',
        errorMessage: 'Error al abrir el turno.',
        connectionMessage: '❌ Error de conexión al abrir turno.',
        onSuccess() {
            if (typeof showToast === 'function') {
                showToast(HotelI18n.message('✅ Turno de caja aperturado exitosamente.'), 'success');
            }
        },
    });
}

// ─── NEW EXTRAORDINARY MOVEMENT ────────────────────────────

function updateMovementCategories() {
    const type = document.getElementById('movement-type').value;
    const catSelect = document.getElementById('movement-category');

    if (type === 'income') {
        catSelect.innerHTML = `
            <option value="petty_deposit" data-i18n>Aporte Extraordinario / Sencillo</option>
            <option value="other_income" data-i18n>Otro Ingreso</option>
        `;
    } else {
        catSelect.innerHTML = `
            <option value="petty_expense" data-i18n>Gasto Menor / Insumos Urgentes</option>
            <option value="delivery_taxi" data-i18n>Movilidad / Envíos</option>
            <option value="services" data-i18n>Pago de Servicios</option>
            <option value="other" data-i18n>Otro Egreso</option>
        `;
    }
}

async function handleNewMovementSubmit(event) {
    event.preventDefault();

    const type = document.getElementById('movement-type').value;
    const category = document.getElementById('movement-category').value;
    const concept = document.getElementById('movement-concept').value.trim();
    const amount = Number.parseFloat(document.getElementById('movement-amount').value) || 0;
    const paymentMethod = document.getElementById('movement-payment-method').value;

    if (!concept || amount <= 0) {
        if (typeof showToast === 'function') {
            showToast(HotelI18n.message('Ingrese un concepto válido y un monto mayor a 0.'), 'warning');
        }
        return;
    }

    await submitCashboxAction({
        endpoint: '/api/cashbox/movement',
        payload: { type, category, concept, amount, payment_method: paymentMethod },
        buttonId: 'btn-submit-movement',
        pendingLabel: '⏳ Registrando...',
        readyLabel: '💾 Registrar Movimiento',
        errorMessage: 'Error al registrar movimiento.',
        connectionMessage: '❌ Error de conexión.',
        onSuccess() {
            closeModal('modal-new-movement');
            document.getElementById('form-new-movement').reset();
            if (typeof showToast === 'function') {
                showToast(HotelI18n.message('✅ Movimiento registrado exitosamente.'), 'success');
            }
        },
    });
}

// ─── CLOSE SHIFT & ARQUEO ──────────────────────────────────

function openCloseShiftModal() {
    if (!currentCashboxShift) return;

    const initialCash = Number.parseFloat(currentCashboxShift.initial_cash) || 0;
    const expectedCash = Number.parseFloat(currentCashboxShift.expected_cash) || 0;

    HotelI18n.setText(document.getElementById('arqueo-initial-cash'), HotelI18n.message("S/ {0}", [initialCash.toFixed(2)]));
    HotelI18n.setText(document.getElementById('arqueo-expected-cash'), HotelI18n.message("S/ {0}", [expectedCash.toFixed(2)]));

    const declaredInput = document.getElementById('close-real-cash-declared');
    declaredInput.value = expectedCash.toFixed(2);
    document.getElementById('close-real-yape-declared').value = (Number.parseFloat(currentCashboxShift.expected_yape) || 0).toFixed(2);
    document.getElementById('close-real-plin-declared').value = (Number.parseFloat(currentCashboxShift.expected_plin) || 0).toFixed(2);
    document.getElementById('close-real-card-declared').value = (Number.parseFloat(currentCashboxShift.expected_card) || 0).toFixed(2);
    document.getElementById('close-real-transfer-declared').value = (Number.parseFloat(currentCashboxShift.expected_transfer) || 0).toFixed(2);

    calculateArqueoDifference();
    openModal('modal-close-shift');
}

function calculateArqueoDifference() {
    if (!currentCashboxShift) return;

    const expectedCash = Number.parseFloat(currentCashboxShift.expected_cash) || 0;
    const declaredInput = document.getElementById('close-real-cash-declared');
    const declaredCash = Number.parseFloat(declaredInput.value) || 0;

    const diff = declaredCash - expectedCash;
    const displayBox = document.getElementById('arqueo-diff-display');

    renderCashboxDifference(displayBox, diff);
}

function renderCashboxDifference(displayBox, diff) {
    if (Math.abs(diff) < 0.01) {
        displayBox.className = 'arqueo-difference-box balanced';
        HotelI18n.setText(displayBox, HotelI18n.message('✅ DIFERENCIA: S/ 0.00 (CUADRADO PERFECTO)'));
    } else if (diff < 0) {
        displayBox.className = 'arqueo-difference-box shortage';
        HotelI18n.setText(displayBox, HotelI18n.message("❌ DIFERENCIA: - S/ {0} (FALTANTE DE CAJA)", [Math.abs(diff).toFixed(2)]));
    } else {
        displayBox.className = 'arqueo-difference-box surplus';
        HotelI18n.setText(displayBox, HotelI18n.message("⚠️ DIFERENCIA: + S/ {0} (SOBRANTE DE CAJA)", [diff.toFixed(2)]));
    }
}

async function handleCloseShiftModalSubmit(event) {
    event.preventDefault();

    const declaredCash = Number.parseFloat(document.getElementById('close-real-cash-declared').value) || 0;
    const declaredYape = Number.parseFloat(document.getElementById('close-real-yape-declared').value) || 0;
    const declaredPlin = Number.parseFloat(document.getElementById('close-real-plin-declared').value) || 0;
    const declaredCard = Number.parseFloat(document.getElementById('close-real-card-declared').value) || 0;
    const declaredTransfer = Number.parseFloat(document.getElementById('close-real-transfer-declared').value) || 0;
    const notes = document.getElementById('close-shift-notes').value.trim() || null;

    await submitCashboxAction({
        endpoint: '/api/cashbox/close',
        payload: {
            real_cash_declared: declaredCash,
            real_yape_declared: declaredYape,
            real_plin_declared: declaredPlin,
            real_card_declared: declaredCard,
            real_transfer_declared: declaredTransfer,
            notes,
        },
        buttonId: 'btn-submit-close-shift',
        pendingLabel: '⏳ Cerrando turno...',
        readyLabel: '🔒 Confirmar Cierre y Sellado de Turno',
        errorMessage: 'Error al cerrar el turno.',
        connectionMessage: '❌ Error de conexión al cerrar turno.',
        onSuccess(result) {
            closeModal('modal-close-shift');
            const shiftResult = result.data.data;
            const balanceMsg = shiftResult.balance_status === 'balanced'
                ? 'Turno cerrado y CUADRADO exitosamente.'
                : `Turno cerrado con ${shiftResult.balance_status === 'shortage' ? 'FALTANTE' : 'SOBRANTE'} de S/ ${Math.abs(shiftResult.difference).toFixed(2)}.`;

            if (typeof showToast === 'function') {
                showToast(HotelI18n.message("🔒 {0}", [balanceMsg]), 'success');
            }
        },
    });
}

// ─── LOAD SHIFTS HISTORY (SPEC-0040) ──────────────────────

function getCashboxHistoryQuery() {
    const filters = {
        status: document.getElementById('history-filter-status')?.value,
        user_id: document.getElementById('history-filter-user-id')?.value.trim(),
        from: document.getElementById('history-filter-from')?.value,
        to: document.getElementById('history-filter-to')?.value,
    };
    const params = new URLSearchParams();
    for (const [key, value] of Object.entries(filters)) {
        if (value) params.set(key, value);
    }
    const query = params.toString();
    return query ? `?${query}` : '';
}

async function loadCashboxHistory() {
    const tbody = document.getElementById('table-cashbox-history-body');
    if (!tbody) return;

    const queryString = getCashboxHistoryQuery();

    try {
        const result = await apiFetch(`/api/cashbox/shifts${queryString}`);
        if (result.ok && result.data.status === 'success') {
            renderShiftsHistory(result.data.data || []);
        } else {
            tbody.innerHTML = "<tr><td colspan=\"11\" class=\"text-center text-danger py-3\"><span data-i18n>Error al cargar historial.</span></td></tr>";
        }
    } catch (e) {
        tbody.innerHTML = "<tr><td colspan=\"11\" class=\"text-center text-danger py-3\"><span data-i18n>Error de conexión al obtener historial.</span></td></tr>";
    }
}

function renderShiftsHistory(shifts) {
    const tbody = document.getElementById('table-cashbox-history-body');
    if (!tbody) return;

    if (shifts.length === 0) {
        tbody.innerHTML = "<tr><td colspan=\"11\" class=\"text-center text-muted py-3\"><span data-i18n>No hay turnos registrados que coincidan con los filtros.</span></td></tr>";
        return;
    }

    let rowsHtml = '';
    shifts.forEach(s => {
        const isOpen = s.status === 'open';
        const statusBadge = isOpen
            ? "<span class=\"badge badge-success\"><span data-i18n>🔓 Abierto</span></span>"
            : "<span class=\"badge badge-secondary\"><span data-i18n>🔒 Cerrado</span></span>";

        let arqueoBadge = '<span class="text-muted">---</span>';
        if (!isOpen) {
            if (s.balance_status === 'balanced') {
                arqueoBadge = "<span class=\"badge badge-success\"><span data-i18n>✅ Cuadrado</span></span>";
            } else if (s.balance_status === 'shortage') {
                arqueoBadge = "<span class=\"badge badge-danger\"><span data-i18n>❌ Faltante</span></span>";
            } else if (s.balance_status === 'surplus') {
                arqueoBadge = "<span class=\"badge badge-warning\"><span data-i18n>⚠️ Sobrante</span></span>";
            }
        }

        const initialCash = Number.parseFloat(s.initial_cash) || 0;
        const expectedCash = Number.parseFloat(s.expected_cash) || 0;
        const declaredCash = s.real_cash_declared !== null ? Number.parseFloat(s.real_cash_declared) : null;
        const diff = s.difference !== null ? Number.parseFloat(s.difference) : null;

        let diffHtml = '<span class="text-muted">---</span>';
        if (diff !== null) {
            if (Math.abs(diff) < 0.01) {
                diffHtml = "<strong class=\"text-success\"><span data-i18n>S/ 0.00</span></strong>";
            } else if (diff < 0) {
                diffHtml = `<strong class="text-danger"><span data-i18n>- S/ </span>${Math.abs(diff).toFixed(2)}</strong>`;
            } else {
                diffHtml = `<strong class="text-warning"><span data-i18n>+ S/ </span>${diff.toFixed(2)}</strong>`;
            }
        }

        rowsHtml += `
            <tr>
                <td><strong>#${s.id}</strong></td>
                <td><span data-i18n>Recepcionista (ID: </span>${s.user_id})</td>
                <td><small>${s.opened_at || '---'}</small></td>
                <td><small>${s.closed_at || '<em class="text-muted">En curso</em>'}</small></td>
                <td><span data-i18n>S/ </span>${initialCash.toFixed(2)}</td>
                <td><span data-i18n>S/ </span>${expectedCash.toFixed(2)}</td>
                <td>${declaredCash !== null ? `S/ ${declaredCash.toFixed(2)}` : '<em class="text-muted">---</em>'}</td>
                <td>${diffHtml}</td>
                <td>${statusBadge}</td>
                <td>${arqueoBadge}</td>
                <td>
                    <button type="button" class="btn btn-xs btn-outline-info" onclick="openShiftDetailModal(${s.id})"><span data-i18n>🔍 Ver Detalle</span></button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = rowsHtml;
}

async function openShiftDetailModal(shiftId) {
    try {
        const result = await apiFetch(`/api/cashbox/shift?id=${shiftId}`);
        if (!result.ok || result.data.status !== 'success') {
            if (typeof showToast === 'function') {
                showToast((result.data.message ? HotelI18n.message(result.data.message) : HotelI18n.message('No se pudo cargar el turno.')), 'error');
            }
            return;
        }

        const s = result.data.data;
        HotelI18n.setText(document.getElementById('detail-shift-id'), s.id);
        HotelI18n.setText(document.getElementById('detail-shift-user'), HotelI18n.message("Usuario #{0}", [s.user_id]));
        HotelI18n.setText(document.getElementById('detail-shift-opened-at'), s.opened_at || HotelI18n.message('---'));
        HotelI18n.setText(document.getElementById('detail-shift-closed-at'), s.closed_at || HotelI18n.message('En curso (Abierto)'));
        HotelI18n.setText(document.getElementById('detail-shift-initial-cash'), HotelI18n.message("S/ {0}", [(Number.parseFloat(s.initial_cash) || 0).toFixed(2)]));
        HotelI18n.setText(document.getElementById('detail-shift-expected-cash'), HotelI18n.message("S/ {0}", [(Number.parseFloat(s.expected_cash) || 0).toFixed(2)]));
        HotelI18n.setText(document.getElementById('detail-shift-declared-cash'), s.real_cash_declared !== null ? HotelI18n.message("S/ {0}", [(Number.parseFloat(s.real_cash_declared) || 0).toFixed(2)]) : HotelI18n.message('No declarado'));

        const diffBox = document.getElementById('detail-shift-diff-box');
        if (s.difference !== null) {
            const diff = Number.parseFloat(s.difference) || 0;
            renderCashboxDifference(diffBox, diff);
            diffBox.classList.add('mb-3');
        } else {
            diffBox.className = 'arqueo-difference-box balanced mb-3';
            HotelI18n.setText(diffBox, HotelI18n.message('🔓 TURNO ACTIVO (BALANCE EN CURSO)'));
        }

        const notesBox = document.getElementById('detail-shift-notes-box');
        if (s.notes) {
            HotelI18n.setText(notesBox, HotelI18n.message("Observaciones: \"{0}\"", [s.notes]));
            notesBox.style.display = 'block';
        } else {
            notesBox.style.display = 'none';
        }

        // Render Movements in modal
        const movements = s.movements || [];
        const tbody = document.getElementById('table-detail-movements-body');
        if (movements.length === 0) {
            tbody.innerHTML = "<tr><td colspan=\"6\" class=\"text-center text-muted py-3\"><span data-i18n>No hubo movimientos en este turno.</span></td></tr>";
        } else {
            let mHtml = '';
            movements.forEach((m, idx) => {
                const isIncome = m.type === 'income';
                const typeBadge = isIncome
                    ? "<span class=\"badge-income\"><span data-i18n>💰 Ingreso (+)</span></span>"
                    : "<span class=\"badge-expense\"><span data-i18n>💸 Egreso (−)</span></span>";
                const sign = isIncome ? '+' : '−';
                const amt = Number.parseFloat(m.amount) || 0;
                const amtClass = isIncome ? 'text-success' : 'text-danger';

                mHtml += `
                    <tr>
                        <td><strong>#${m.id || (idx + 1)}</strong></td>
                        <td><small>${m.created_at || '---'}</small></td>
                        <td>${typeBadge}</td>
                        <td>${escapeHtml(m.concept || 'Movimiento')}</td>
                        <td><span data-i18n>${m.payment_method}</span></td>
                        <td class="${amtClass}"><strong>${sign}<span data-i18n> S/ </span>${amt.toFixed(2)}</strong></td>
                    </tr>
                `;
            });
            tbody.innerHTML = mHtml;
        }

        openModal('modal-shift-detail');
    } catch (e) {
        if (typeof showToast === 'function') {
            showToast(HotelI18n.message('Error de conexión al cargar detalle.'), 'error');
        }
    }
}

function exportCashboxHistoryCsv() {
    const queryString = getCashboxHistoryQuery();
    window.location.href = `/api/cashbox/export/csv${queryString}`;
}

function exportCashboxHistoryPdf() {
    const queryString = getCashboxHistoryQuery();
    window.open(`/api/cashbox/export/pdf${queryString}`, '_blank');
}

// ─── UTILITIES ─────────────────────────────────────────────

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
