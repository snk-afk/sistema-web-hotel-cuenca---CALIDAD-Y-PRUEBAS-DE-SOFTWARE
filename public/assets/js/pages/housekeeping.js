/**
 * CS-Hotel: Housekeeping & Maintenance Frontend Logic
 */

let activeHkTab = 'all';
let housekeepingTasks = [];
let allRoomsList = [];

document.addEventListener('DOMContentLoaded', () => {

    refreshHousekeepingTasks();

    
loadRoomsCatalog().catch(error => {
    console.error('Error al cargar el catálogo de habitaciones:', error);
});

});

function refreshHousekeepingTasks() {
    loadHousekeepingData().catch(error => {
        console.error('Error al cargar los datos de limpieza:', error);
    });
}

async function loadHousekeepingData() {
    try {
        const [tasksRes, roomsRes] = await Promise.all([
            fetch('/api/housekeeping/tasks'),
            fetch('/api/rooms')
        ]);

        const tasksData = await tasksRes.json();
        const roomsData = await roomsRes.json();

        housekeepingTasks = (tasksData.status === 'success' && Array.isArray(tasksData.data)) ? tasksData.data : [];
        allRoomsList = (roomsData.status === 'success' && Array.isArray(roomsData.data)) ? roomsData.data : [];

        updateHousekeepingMetrics();
        renderHousekeepingTable();
    } catch (e) {
        console.error('Error cargando tareas de limpieza:', e);
    }
}

async function loadRoomsCatalog() {
    try {
        const result = await apiFetch('/api/rooms');

        if (result.data.status === 'success' && Array.isArray(result.data.data)) {
            const select = document.getElementById('task-room-id');
            if (select) {
                select.innerHTML = "<option value=\"\" data-i18n>-- Seleccionar Habitación --</option>";
                result.data.data.forEach(r => {
                    const opt = document.createElement('option');
                    opt.value = r.id;
                    HotelI18n.setText(opt, HotelI18n.message("Habitación {0} ({1}) [{2}]", [r.number, r.category_name || r.category, HotelI18n.message(r.status.toUpperCase())]));
                    select.appendChild(opt);
                });
            }
        }
    } catch (e) {
        console.error('Error cargando habitaciones para modal:', e);
    }
}

function updateHousekeepingMetrics() {
    const pendingCount = housekeepingTasks.filter(t => t.status === 'pending').length;
    const progressCount = housekeepingTasks.filter(t => t.status === 'in_progress').length;
    const completedCount = housekeepingTasks.filter(t => t.status === 'completed').length;

    const cleaningRooms = allRoomsList.filter(r => r.status === 'cleaning').length;
    const maintenanceRooms = allRoomsList.filter(r => r.status === 'maintenance').length;

    HotelI18n.setText(document.getElementById('metric-tasks-pending'), pendingCount);
    HotelI18n.setText(document.getElementById('metric-tasks-progress'), progressCount);
    HotelI18n.setText(document.getElementById('metric-rooms-cleaning'), cleaningRooms);
    HotelI18n.setText(document.getElementById('metric-rooms-maintenance'), maintenanceRooms);

    HotelI18n.setText(document.getElementById('tab-count-all'), housekeepingTasks.length);
    HotelI18n.setText(document.getElementById('tab-count-pending'), pendingCount);
    HotelI18n.setText(document.getElementById('tab-count-progress'), progressCount);
    HotelI18n.setText(document.getElementById('tab-count-completed'), completedCount);
}

function filterTasksByTab(status, btn) {
    activeHkTab = status;

    const allButtons = document.querySelectorAll('.housekeeping-tabs-bar .tab-btn');
    allButtons.forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    filterTasksTable();
}

function renderHousekeepingTable() {
    const tbody = document.getElementById('table-housekeeping-body');

    if (housekeepingTasks.length === 0) {
        tbody.innerHTML = "<tr><td colspan=\"7\" class=\"text-center text-muted py-3\"><span data-i18n>No hay tareas de limpieza o averías registradas.</span></td></tr>";
        return;
    }

    const typeLabels = {
        'checkout_cleaning': '🧹 Limpieza Post-Checkout',
        'deep_cleaning': '🧼 Limpieza Profunda',
        'maintenance_repair': '🔧 Reparación / Avería',
        'routine_inspection': '🔍 Inspección de Rutina',
    };

    let html = '';
    housekeepingTasks.forEach((task, idx) => {
        const roomNum = task.room?.number || task.room_id;
        const taskType = typeLabels[task.task_type] || task.task_type;

        let statusBadge = '';
        if (task.status === 'pending') {
            statusBadge = "<span class=\"badge-hk-pending\"><span data-i18n>⏳ PENDIENTE</span></span>";
        } else if (task.status === 'in_progress') {
            statusBadge = "<span class=\"badge-hk-in-progress\"><span data-i18n>🧼 EN CURSO</span></span>";
        } else {
            statusBadge = "<span class=\"badge-hk-completed\"><span data-i18n>✅ COMPLETADA</span></span>";
        }

        const priorityBadge = `<span class="badge priority-${task.priority}"><span data-i18n>${task.priority.toUpperCase()}</span></span>`;

        let actionBtns = '';
        if (task.status === 'pending') {
            actionBtns += `<button class="btn btn-sm btn-info mr-1" onclick="startHousekeepingTask(${task.id})"><span data-i18n>▶️ Iniciar</span></button> `;
        }
        if (task.status !== 'completed') {
            actionBtns += `<button class="btn btn-sm btn-success" onclick="completeHousekeepingTask(${task.id})"><span data-i18n>✅ Completar y Liberar</span></button>`;
        } else {
            actionBtns = "<span class=\"text-muted\" style=\"font-size: 0.8rem;\"><span data-i18n>Finalizada</span></span>";
        }

        const searchStr = `${task.id} ${roomNum} ${task.task_type} ${task.priority} ${task.notes || ''}`.toLowerCase();

        html += `
            <tr data-status="${task.status}" data-search="${searchStr}">
                <td><strong>#${task.id || (idx + 1)}</strong></td>
                <td><strong><span data-i18n>Habitación </span>${roomNum}</strong></td>
                <td><span data-i18n>${taskType}</span></td>
                <td>${priorityBadge}</td>
                <td>${statusBadge}</td>
                <td>${escapeHtml(task.notes || '—')}</td>
                <td>${actionBtns}</td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    filterTasksTable();
}

function filterTasksTable() {
    const term = document.getElementById('filter-tasks-input').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#table-housekeeping-body tr');

    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowSearch = row.getAttribute('data-search') || '';

        const matchesTab = activeHkTab === 'all' || rowStatus === activeHkTab;
        const matchesSearch = term === '' || rowSearch.includes(term);

        row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
    });
}

// ─── ACTIONS: START & COMPLETE ─────────────────────────────

function startHousekeepingTask(taskId) {
    return updateHousekeepingTask(taskId, 'start', 'iniciar', '✅ Tarea de limpieza iniciada.');
}

function completeHousekeepingTask(taskId) {
    return updateHousekeepingTask(taskId, 'complete', 'completar', '✅ Tarea completada y habitación liberada a DISPONIBLE.');
}

async function updateHousekeepingTask(taskId, action, verb, successMessage) {
    try {
        const result = await postHousekeepingTask({ action, task_id: taskId });
        if (result.ok && result.data.status === 'success') {
            if (typeof showToast === 'function') showToast(HotelI18n.message(successMessage), 'success');
            refreshHousekeepingTasks();
        } else if (typeof showToast === 'function') {
            showToast(HotelI18n.message("❌ {0}", [(result.data.message ? HotelI18n.message(result.data.message) : HotelI18n.message("Error al {0} tarea.", [verb]))]), 'error');
        }
    } catch (e) {
        if (typeof showToast === 'function') showToast(HotelI18n.message("❌ Error de conexión al {0} tarea.", [verb]), 'error');
    }
}

function postHousekeepingTask(payload) {
    return apiFetch('/api/housekeeping/tasks', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });
}

// ─── CREATE TASK ───────────────────────────────────────────

async function handleCreateTaskSubmit(event) {
    event.preventDefault();

    const roomId = Number.parseInt(document.getElementById('task-room-id').value, 10);
    const taskType = document.getElementById('task-type').value;
    const priority = document.getElementById('task-priority').value;
    const notes = document.getElementById('task-notes').value.trim() || null;

    if (!roomId) {
        if (typeof showToast === 'function') {
            showToast(HotelI18n.message('Seleccione una habitación.'), 'warning');
        }
        return;
    }

    const btn = document.getElementById('btn-submit-task');
    if (btn) {
        btn.disabled = true;
        HotelI18n.setText(btn, HotelI18n.message('⏳ Registrando...'));
    }

    try {
        const result = await postHousekeepingTask({
            room_id: roomId,
            task_type: taskType,
            priority,
            notes,
        });

        if (result.ok && result.data.status === 'success') {
            closeModal('modal-create-task');
            document.getElementById('form-create-task').reset();
            if (typeof showToast === 'function') {
                showToast(HotelI18n.message('✅ Tarea registrada exitosamente.'), 'success');
            }

            refreshHousekeepingTasks();

        } else {
            if (typeof showToast === 'function') {
                showToast(HotelI18n.message("❌ {0}", [(result.data.message ? HotelI18n.message(result.data.message) : HotelI18n.message('Error al registrar tarea.'))]), 'error');
            }
        }
    } catch (e) {
        if (typeof showToast === 'function') {
            showToast(HotelI18n.message('❌ Error de conexión.'), 'error');
        }
    } finally {
        if (btn) {
            btn.disabled = false;
            HotelI18n.setText(btn, HotelI18n.message('💾 Asignar y Registrar Tarea'));
        }
    }
}

// ─── UTILITIES ─────────────────────────────────────────────

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
