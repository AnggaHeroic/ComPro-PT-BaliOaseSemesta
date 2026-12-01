import Alpine from 'alpinejs';
import './carousel';
import { documentationLightbox } from './lightbox';
import { activityFilter } from './activity-filter';
import { contactForm } from './contact-form';
import idleGuard from './idle-guard';
import { reorderList } from './reorder-list';
import { unsavedGuard } from './unsaved-guard';
import iconPicker from './icon-picker';
import dateFilter from './date-filter';
import pageEditor from './page-editor';
import sectionPreview from './section-preview';
import titleEditor from './title-editor';
import cardList from './card-list';
import photoUpload from './photo-upload';
import setupConfirm from './confirm';

// Alpine dipakai untuk galeri dokumentasi di halaman detail aktivitas (paginasi dan lightbox).
window.Alpine = Alpine;
Alpine.data('documentationLightbox', documentationLightbox);
Alpine.data('activityFilter', activityFilter);
Alpine.data('contactForm', contactForm);
Alpine.data('idleGuard', idleGuard);
Alpine.data('reorderList', reorderList);
Alpine.data('unsavedGuard', unsavedGuard);
Alpine.data('iconPicker', iconPicker);
Alpine.data('dateFilter', dateFilter);
Alpine.data('pageEditor', pageEditor);
Alpine.data('sectionPreview', sectionPreview);
Alpine.data('titleEditor', titleEditor);
Alpine.data('cardList', cardList);
Alpine.data('photoUpload', photoUpload);
// Dialog konfirmasi global: aktif pada form ber-atribut data-confirm-title (hanya di panel admin).
setupConfirm(Alpine);
Alpine.start();

const header = document.querySelector('[data-site-header]');
const toggle = document.querySelector('[data-nav-toggle]');
const menu = document.querySelector('[data-nav-menu]');

// Navbar navy di atas halaman, putih setelah di-scroll.
if (header) {
    const update = () => header.setAttribute('data-scrolled', String(window.scrollY > 8));
    update();
    window.addEventListener('scroll', update, { passive: true });
}

// Menu navigasi mobile.
if (toggle && menu) {
    const setOpen = (open) => {
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        // Header ikut gelap saat menu terbuka di atas hero transparan (lihat navbar.blade.php).
        header?.setAttribute('data-menu-open', String(open));
    };

    toggle.addEventListener('click', () => setOpen(menu.hidden));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
        if (e.matches) setOpen(false);
    });
}

// Gulir halus hanya untuk tautan #anchor di halaman yang sama (mis. tombol "Jelajahi Layanan").
// Sengaja tidak memakai `scroll-behavior: smooth` global di CSS: pindah halaman dengan #anchor (mis. memilih kategori)
// akan terlihat terpental ke atas lalu menggulir turun, padahal seharusnya langsung berada di anchor.
document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href*="#"]');
    if (!link || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) return;

    const url = new URL(link.href, window.location.href);
    if (!url.hash || url.pathname !== window.location.pathname || url.search !== window.location.search) return;

    const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
    if (!target) return;

    e.preventDefault();
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
    history.pushState(null, '', url.hash);
});
