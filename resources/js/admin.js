import $ from './vendor';
import * as bootstrap from 'bootstrap';
import toastr from 'toastr';
import DataTable from 'datatables.net-bs5';
import select2 from 'select2';
import Highcharts from 'highcharts';

window.bootstrap = bootstrap;
window.toastr = toastr;
window.DataTable = DataTable;
window.Highcharts = Highcharts;

// Pastikan plugin jQuery (DataTables & Select2) memakai instance jQuery yang sama.
DataTable.use($);
select2(window, $);

toastr.options = {
    closeButton: true,
    progressBar: true,
    showDuration: '400',
    hideDuration: '300',
    timeOut: '5000',
    extendedTimeOut: '3000',
    positionClass: 'toast-top-right',
};

// Escape HTML untuk data dari server sebelum dimasukkan ke innerHTML.
window.escapeHtml = function (value) {
    return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[ch]));
};

// Hanya izinkan URL http/https untuk link yang dirender sebagai anchor.
window.safeExternalUrl = function (url) {
    const value = String(url ?? '').trim();
    return /^https?:\/\//i.test(value) ? value : '#';
};

window.successNotification = function (title, message) {
    toastr.success(message, title);
};

window.errorNotification = function (title, message) {
    toastr.error(message, title);
};

function initCsrf() {
    const token = $('meta[name="_token"]').attr('content');
    if (!token) return;

    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': token,
        },
    });
}

function initSidebar() {
    const body = document.body;

    document.querySelectorAll('[data-sidebar-toggle]').forEach((el) => {
        el.addEventListener('click', (event) => {
            event.preventDefault();
            body.classList.toggle('sidenav-toggled');
        });
    });
}

function initTreeview() {
    document.querySelectorAll('[data-treeview-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            const item = toggle.closest('.treeview');
            if (!item) return;

            const isExpanded = item.classList.contains('is-expanded');
            document.querySelectorAll('.app-menu .treeview.is-expanded').forEach((other) => {
                if (other !== item) other.classList.remove('is-expanded');
            });

            item.classList.toggle('is-expanded', !isExpanded);
        });
    });
}

function initTooltips(root) {
    const scope = root || document;
    scope.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        bootstrap.Tooltip.getOrCreateInstance(el, { container: 'body' });
    });
}

function initFlash() {
    const flash = window.IDLE_FLASH || {};
    if (flash.success) window.successNotification('Berhasil', flash.success);
    if (flash.error) window.errorNotification('Gagal', flash.error);
}

document.addEventListener('DOMContentLoaded', () => {
    initCsrf();
    initSidebar();
    initTreeview();
    initTooltips();
    initFlash();

    // Tooltip pada tombol yang dirender ulang oleh DataTables.
    $(document).on('draw.dt', 'table.dataTable', () => {
        initTooltips();
    });
});
