const STATUSES = ['lead', 'contacted', 'active', 'past'];
const PLATFORM_LABELS = { fiverr: 'Fiverr', whatsapp: 'WhatsApp', instagram: 'Instagram', other: 'Other' };

let clients = [];
let searchTerm = '';

const board = document.getElementById('board');
const modalBackdrop = document.getElementById('modalBackdrop');
const clientForm = document.getElementById('clientForm');
const modalTitle = document.getElementById('modalTitle');
const deleteBtn = document.getElementById('deleteBtn');

async function api(action, { id, method = 'GET', body } = {}) {
    const params = new URLSearchParams({ action });
    if (id) params.set('id', id);

    const res = await fetch(`api.php?${params.toString()}`, {
        method,
        headers: body ? { 'Content-Type': 'application/json' } : undefined,
        body: body ? JSON.stringify(body) : undefined,
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        throw new Error(data.error || 'Request failed');
    }
    return data;
}

function todayStr() {
    return new Date().toISOString().slice(0, 10);
}

function isOverdue(client) {
    if (!client.follow_up_date || client.status === 'past') return false;
    return client.follow_up_date <= todayStr();
}

function matchesSearch(client) {
    if (!searchTerm) return true;
    const haystack = `${client.name} ${client.project_name}`.toLowerCase();
    return haystack.includes(searchTerm);
}

function renderBoard() {
    for (const status of STATUSES) {
        const container = document.getElementById(`cards-${status}`);
        container.innerHTML = '';

        const filtered = clients.filter((c) => c.status === status && matchesSearch(c));
        document.getElementById(`count-${status}`).textContent = filtered.length;

        for (const client of filtered) {
            container.appendChild(renderCard(client));
        }
    }
}

function renderCard(client) {
    const card = document.createElement('article');
    card.className = 'card' + (isOverdue(client) ? ' overdue' : '');

    const platformLabel = PLATFORM_LABELS[client.platform] || 'Other';

    card.innerHTML = `
        <div class="card-top">
            <span class="platform-badge platform-${client.platform}">${platformLabel}</span>
            ${isOverdue(client) ? '<span class="followup-flag">Follow up</span>' : ''}
        </div>
        <h3>${escapeHtml(client.name)}</h3>
        ${client.project_name ? `<p class="card-project">${escapeHtml(client.project_name)}</p>` : ''}
        ${client.follow_up_date ? `<p class="card-followup">Follow up: ${escapeHtml(client.follow_up_date)}</p>` : ''}
        <div class="card-actions">
            <a class="btn btn-primary btn-sm" href="${escapeAttr(client.chat_link)}" target="_blank" rel="noopener noreferrer">Open Chat</a>
            <button type="button" class="btn btn-ghost btn-sm edit-btn">Edit</button>
        </div>
    `;

    card.querySelector('.edit-btn').addEventListener('click', () => openModal(client));
    return card;
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str ?? '';
    return div.innerHTML;
}

function escapeAttr(str) {
    return (str ?? '').replace(/"/g, '&quot;');
}

function openModal(client = null) {
    clientForm.reset();
    document.getElementById('clientId').value = client?.id || '';
    document.getElementById('f_name').value = client?.name || '';
    document.getElementById('f_platform').value = client?.platform || 'fiverr';
    document.getElementById('f_status').value = client?.status || 'lead';
    document.getElementById('f_chat_link').value = client?.chat_link || '';
    document.getElementById('f_project_name').value = client?.project_name || '';
    document.getElementById('f_project_description').value = client?.project_description || '';
    document.getElementById('f_budget').value = client?.budget || '';
    document.getElementById('f_deadline').value = client?.deadline || '';
    document.getElementById('f_follow_up_date').value = client?.follow_up_date || '';
    document.getElementById('f_notes').value = client?.notes || '';

    modalTitle.textContent = client ? 'Edit Client' : 'Add Client';
    deleteBtn.hidden = !client;
    modalBackdrop.classList.add('open');
    document.getElementById('f_name').focus();
}

function closeModal() {
    modalBackdrop.classList.remove('open');
}

async function loadClients() {
    const data = await api('list');
    clients = data.clients || [];
    renderBoard();
}

clientForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('clientId').value;

    const payload = {
        name: document.getElementById('f_name').value,
        platform: document.getElementById('f_platform').value,
        status: document.getElementById('f_status').value,
        chat_link: document.getElementById('f_chat_link').value,
        project_name: document.getElementById('f_project_name').value,
        project_description: document.getElementById('f_project_description').value,
        budget: document.getElementById('f_budget').value,
        deadline: document.getElementById('f_deadline').value,
        follow_up_date: document.getElementById('f_follow_up_date').value,
        notes: document.getElementById('f_notes').value,
    };

    try {
        if (id) {
            await api('update', { id, method: 'POST', body: payload });
        } else {
            await api('create', { method: 'POST', body: payload });
        }
        closeModal();
        await loadClients();
    } catch (err) {
        alert(err.message);
    }
});

deleteBtn.addEventListener('click', async () => {
    const id = document.getElementById('clientId').value;
    if (!id) return;
    if (!confirm('Delete this client? This cannot be undone.')) return;

    try {
        await api('delete', { id, method: 'POST' });
        closeModal();
        await loadClients();
    } catch (err) {
        alert(err.message);
    }
});

document.getElementById('addClientBtn').addEventListener('click', () => openModal());
document.getElementById('cancelBtn').addEventListener('click', closeModal);
modalBackdrop.addEventListener('click', (e) => {
    if (e.target === modalBackdrop) closeModal();
});

document.getElementById('searchInput').addEventListener('input', (e) => {
    searchTerm = e.target.value.trim().toLowerCase();
    renderBoard();
});

loadClients().catch((err) => alert('Failed to load clients: ' + err.message));
