/**
 * Home & Shop Management System - Main JS
 */

// =================== TOAST NOTIFICATIONS ===================
function showToast(message, type = 'success', duration = 3500) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span>${icons[type] || '🔔'}</span><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// =================== MODAL MANAGEMENT ===================
function openModal(id) {
    const overlay = document.getElementById(id);
    if (overlay) { overlay.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
    const overlay = document.getElementById(id);
    if (overlay) { overlay.classList.remove('open'); document.body.style.overflow = ''; }
}
// Close modal on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('open');
        document.body.style.overflow = '';
    }
});
// ESC key closes modals
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach(m => {
            m.classList.remove('open');
            document.body.style.overflow = '';
        });
    }
});

// =================== TABS ===================
function initTabs(containerSelector) {
    const containers = document.querySelectorAll(containerSelector || '[data-tabs]');
    containers.forEach(container => {
        const tabs = container.querySelectorAll('.tab-btn');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                const targetId = tab.dataset.tab;
                const parent = container.closest('[data-tabs-wrapper]') || document;
                parent.querySelectorAll('[data-tab-content]').forEach(c => {
                    c.classList.toggle('hidden', c.dataset.tabContent !== targetId);
                });
            });
        });
    });
}

// =================== API HELPER ===================
async function apiRequest(url, method = 'GET', data = null) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    };
    if (data) options.body = JSON.stringify(data);
    try {
        const response = await fetch(url, options);
        const result = await response.json();
        return result;
    } catch (err) {
        console.error('API Error:', err);
        return { success: false, error: err.message };
    }
}

// =================== FORM HELPERS ===================
function serializeForm(form) {
    const data = {};
    new FormData(form).forEach((val, key) => { data[key] = val; });
    return data;
}

function resetForm(formId) {
    const form = document.getElementById(formId);
    if (form) form.reset();
}

function setFormData(formId, data) {
    const form = document.getElementById(formId);
    if (!form) return;
    Object.keys(data).forEach(key => {
        const el = form.querySelector(`[name="${key}"]`);
        if (el) el.value = data[key] || '';
    });
}

// =================== FORMATTERS ===================
function formatCurrency(amount, currency = 'Rs.') {
    const num = parseFloat(amount) || 0;
    return `${currency} ${num.toLocaleString('en-LK', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

function formatMonth(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
}

// =================== CONFIRM DELETE ===================
function confirmDelete(message, callback) {
    if (confirm(message || 'Are you sure you want to delete this record?')) {
        callback();
    }
}

// =================== ACTIVE NAV ===================
function setActiveNav() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-item').forEach(item => {
        const href = item.getAttribute('href') || '';
        if (href.includes(currentPage)) {
            item.classList.add('active');
        }
    });
}

// =================== DATE HELPERS ===================
function getCurrentMonth() {
    const now = new Date();
    return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-01`;
}

function getTodayDate() {
    return new Date().toISOString().split('T')[0];
}

// =================== INIT ===================
document.addEventListener('DOMContentLoaded', function () {
    setActiveNav();
    initTabs();

    // Set today's date on date inputs with data-today
    document.querySelectorAll('input[data-today]').forEach(input => {
        if (!input.value) input.value = getTodayDate();
    });

    // Set current month on month inputs with data-current-month
    document.querySelectorAll('input[data-current-month]').forEach(input => {
        const now = new Date();
        if (!input.value) input.value = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
    });
});
