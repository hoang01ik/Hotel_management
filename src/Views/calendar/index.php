<!-- FullCalendar dependencies -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

<div class="glass" style="padding: 2rem; min-height: 700px;">
    <div id='calendar'></div>
</div>

<style>
    /* Customize FullCalendar to match LuxHome light theme */
    :root {
        --fc-border-color: rgba(var(--primary-rgb), 0.1);
        --fc-daygrid-event-dot-width: 8px;
        --fc-today-bg-color: rgba(var(--primary-rgb), 0.05);
        --fc-button-bg-color: var(--primary);
        --fc-button-border-color: var(--primary);
        --fc-button-hover-bg-color: var(--accent);
        --fc-button-active-bg-color: var(--accent);
    }
    
    .fc-header-toolbar h2 {
        font-size: 1.25rem !important;
        font-weight: 700 !important;
        color: var(--text-primary) !important;
        text-transform: uppercase;
    }
    
    .fc .fc-button-primary {
        background-color: var(--primary);
        border: none;
        box-shadow: none;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
    }
    
    .fc .fc-button-primary:hover {
        background-color: var(--accent);
    }
    
    .fc-event {
        cursor: pointer;
        border: none !important;
        padding: 2px 5px !important;
        font-size: 0.8rem !important;
        border-radius: 4px !important;
    }
    
    .fc-day-today {
        background: rgba(var(--primary-rgb), 0.03) !important;
    }

    .fc-col-header-cell {
        background: rgba(var(--primary-rgb), 0.02);
        padding: 10px 0 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            locale: 'vi',
            events: <?= $data['eventsJson'] ?>,
            eventClick: function(info) {
                if (info.event.url) {
                    window.location.href = info.event.url;
                    info.jsEvent.preventDefault();
                }
            }
        });
        calendar.render();
    });
</script>
