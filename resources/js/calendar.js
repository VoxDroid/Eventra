import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    if (!calendarEl) return;

    const eventsUrl = calendarEl.dataset.eventsUrl || '/calendar/events';
    const previewMode = calendarEl.dataset.previewMode || 'modal';

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
        initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: eventsUrl,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
        },
        height: 'auto',
        contentHeight: 'auto',
        handleWindowResize: true,
        windowResize: function(arg) {
            if (arg.view.type !== 'listWeek' && window.innerWidth < 768) {
                calendar.changeView('listWeek');
            } else if (arg.view.type === 'listWeek' && window.innerWidth >= 768) {
                calendar.changeView('dayGridMonth');
            }
        },
        eventClick: function(info) {
            info.jsEvent.preventDefault();

            if (previewMode === 'redirect') {
                if (info.event.url) {
                    window.location.assign(info.event.url);
                }

                return;
            }

            // Access the Alpine.js component data
            // Since we are using standard Blade, we can use a custom event
            const event = new CustomEvent('calendar-event-click', {
                detail: {
                    id: info.event.id,
                    title: info.event.title,
                    start: info.event.start,
                    end: info.event.end,
                    url: info.event.url,
                    backgroundColor: info.event.backgroundColor,
                    extendedProps: info.event.extendedProps
                }
            });
            window.dispatchEvent(event);
        },
        eventDidMount: function(info) {
            // Optional: Tooltip or extra styling
            if (info.event.extendedProps.status === 'pending') {
                info.el.style.opacity = '0.7';
                info.el.style.borderStyle = 'dashed';
                info.el.style.borderWidth = '1px';
                info.el.style.borderColor = 'rgba(255,255,255,0.2)';
            }
        }
    });

    calendar.render();
});
