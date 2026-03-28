import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import listPlugin from '@fullcalendar/list'
import interactionPlugin from '@fullcalendar/interaction'

document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar')

    if (!calendarEl) return

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
        initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: '/calendar/events',
        loading: function (isLoading) {
            if (isLoading) {
                calendarEl.style.opacity = '0.5'
            } else {
                calendarEl.style.opacity = '1'
            }
        },
        eventClick: function (info) {
            info.jsEvent.preventDefault()

            // Pass data to Alpine.js component
            if (window.Alpine) {
                const alpineData = document.querySelector('[x-data]').__x.$data
                alpineData.openEventModal(info.event)
            }
        },
        windowResize: function (arg) {
            if (window.innerWidth < 768) {
                calendar.changeView('listWeek')
            } else {
                calendar.changeView('dayGridMonth')
            }
        },
        eventDidMount: function (info) {
            // Apply tooltip or extra styling if needed
        }
    })

    calendar.render()
})
