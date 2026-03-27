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

// Initialize any global animations or initializations here
document.addEventListener('DOMContentLoaded', () => {
    console.log('Eventra Frontend Foundation Initialized');
});
