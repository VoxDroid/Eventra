import './bootstrap';
import { gsap } from 'gsap';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

window.gsap = gsap;
window.FullCalendar = {
    Calendar,
    dayGridPlugin,
    timeGridPlugin,
    listPlugin,
    interactionPlugin,
};

// Initialize View Transitions Support
if (document.startViewTransition) {
    window.addEventListener('popstate', () => {
        document.startViewTransition();
    });
}

// Global Interaction Animations
document.addEventListener('DOMContentLoaded', () => {
    console.log('Eventra Frontend Foundation Initialized');

    // Button Click Ripples / Feedback
    document.querySelectorAll('.btn-press').forEach(btn => {
        btn.addEventListener('click', () => {
            gsap.to(btn, { scale: 0.95, duration: 0.1, yoyo: true, repeat: 1 });
        });
    });

    // Content Reveal
    gsap.from('.page-content', {
        duration: 0.8,
        y: 10,
        opacity: 0,
        ease: 'power2.out',
        stagger: 0.1,
    });
});
