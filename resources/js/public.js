import $ from './vendor';
import * as bootstrap from 'bootstrap';
import AOS from 'aos';
import toastr from 'toastr';

window.bootstrap = bootstrap;
window.AOS = AOS;
window.toastr = toastr;

toastr.options = {
    closeButton: true,
    progressBar: true,
    showDuration: '400',
    hideDuration: '300',
    timeOut: '5000',
    extendedTimeOut: '3000',
    positionClass: 'toast-top-right',
};

function initNavbarShrink() {
    const nav = document.getElementById('siteNavbar');
    if (!nav) return;

    const toggle = () => nav.classList.toggle('scrolled', window.scrollY > 30);
    toggle();
    window.addEventListener('scroll', toggle, { passive: true });
}

function initHoverAnimate() {
    document.querySelectorAll('[data-bs-hover-animate]').forEach((el) => {
        const effect = el.getAttribute('data-bs-hover-animate');
        el.addEventListener('mouseenter', () => el.classList.add('animated', effect));
        el.addEventListener('mouseleave', () => el.classList.remove('animated', effect));
    });
}

function initFlash() {
    const flash = window.IDLE_FLASH || {};
    if (flash.success) toastr.success(flash.success);
    if (flash.error) toastr.error(flash.error);
}

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
        once: true,
        duration: 700,
        offset: 40,
        disable: 'mobile',
    });

    initNavbarShrink();
    initHoverAnimate();
    initFlash();

    // Anti-spam submit guard untuk mencegah klik berulang pada form publik
    document.querySelectorAll('form').forEach((form) => {
        if (form.target === '_blank' || form.dataset.noLock !== undefined) return;
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (!btn) return;
            if (btn.dataset.submitted === 'true') {
                e.preventDefault();
                return;
            }
            btn.dataset.submitted = 'true';
            btn.disabled = true;
        });
    });

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('[data-submitted="true"]').forEach((btn) => {
            btn.dataset.submitted = 'false';
            btn.disabled = false;
        });
    });
});
