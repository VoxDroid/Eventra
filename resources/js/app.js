import './bootstrap';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

window.FullCalendar = {
    Calendar,
    dayGridPlugin,
    timeGridPlugin,
    listPlugin,
    interactionPlugin,
};

function applyTheme(theme) {
    const root = document.documentElement;
    if (theme === 'dark') {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
    try {
        localStorage.setItem('eventra-theme', theme);
    } catch {
        // Ignore storage errors in private browsing modes
    }
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
    });
}

window.toggleEventraTheme = () => {
    const isDark = document.documentElement.classList.contains('dark');
    applyTheme(isDark ? 'light' : 'dark');
};

document.addEventListener('DOMContentLoaded', () => {
    const saved = (() => {
        try {
            return localStorage.getItem('eventra-theme');
        } catch {
            return null;
        }
    })();

    if (saved === 'dark' || saved === 'light') {
        applyTheme(saved);
    } else {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => window.toggleEventraTheme());
    });

    const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobilePanel = document.getElementById('mobile-nav-panel');
    if (mobileToggle && mobilePanel) {
        const iconOpen = mobileToggle.querySelector('[data-mobile-icon="open"]');
        const iconClose = mobileToggle.querySelector('[data-mobile-icon="close"]');

        const setMobileMenu = (expanded) => {
            mobileToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            mobilePanel.classList.toggle('hidden', !expanded);
            if (iconOpen && iconClose) {
                iconOpen.classList.toggle('hidden', expanded);
                iconClose.classList.toggle('hidden', !expanded);
            }
        };

        mobileToggle.addEventListener('click', () => {
            const next = mobileToggle.getAttribute('aria-expanded') !== 'true';
            setMobileMenu(next);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenu(false);
                mobileToggle.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (
                mobileToggle.getAttribute('aria-expanded') === 'true' &&
                !mobilePanel.contains(event.target) &&
                !mobileToggle.contains(event.target)
            ) {
                setMobileMenu(false);
            }
        });

        const desktopMedia = window.matchMedia('(min-width: 768px)');
        desktopMedia.addEventListener('change', (event) => {
            if (event.matches && mobileToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenu(false);
            }
        });
    }
});
