<!-- FullCalendar dependencies -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

<div class="glass" style="padding: 1.5rem; min-height: 800px; border-radius: 1.5rem; border: 1px solid rgba(255,255,255,0.4);">
    <div id='calendar'></div>
</div>

<style>
    /* Customize FullCalendar to match LuxHome light theme */
    :root {
        --fc-border-color: rgba(0, 0, 0, 0.05);
        --fc-daygrid-event-dot-width: 8px;
        --fc-today-bg-color: rgba(79, 70, 229, 0.05);
        --fc-button-bg-color: #4f46e5;
        --fc-button-border-color: #4f46e5;
        --fc-button-hover-bg-color: #4338ca;
        --fc-button-active-bg-color: #4338ca;
        --fc-event-bg-color: #4f46e5;
        --fc-event-border-color: #4f46e5;
    }
    
    /* Layout & Alignment */
    .fc-header-toolbar {
        margin-bottom: 2.5rem !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
    
    .fc-header-toolbar .fc-toolbar-chunk:nth-child(1) {
        flex: 1;
        display: flex;
        justify-content: flex-start;
    }
    .fc-header-toolbar .fc-toolbar-chunk:nth-child(2) {
        flex: 1;
        display: flex;
        justify-content: center;
    }
    .fc-header-toolbar .fc-toolbar-chunk:nth-child(3) {
        flex: 1;
        display: flex;
        justify-content: flex-end;
    }
    
    .fc-header-toolbar h2 {
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        color: var(--slate-900) !important;
        letter-spacing: -0.03em;
        margin: 0 !important;
        text-transform: capitalize;
    }
    
    .fc .fc-button-primary {
        background-color: #fff !important;
        color: #475569 !important;
        border: 1.5px solid #e2e8f0 !important;
        font-weight: 700;
        font-size: 0.8125rem;
        padding: 0.625rem 1.25rem;
        border-radius: 12px !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px rgba(0,0,0,0.04) !important;
        text-transform: none;
    }
    
    .fc .fc-button-primary:hover {
        background-color: #f8fafc !important;
        color: var(--primary) !important;
        border-color: #cbd5e1 !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05) !important;
    }
    
    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active {
        background-color: var(--primary) !important;
        color: #fff !important;
        border-color: var(--primary) !important;
    }
    
    .fc .fc-button-group > .fc-button {
        margin-right: 0.5rem;
    }

    /* Calendar Grid Styling */
    .fc-theme-standard td, .fc-theme-standard th {
        border: 1px solid #f1f5f9 !important;
    }
    
    .fc-daygrid-day {
        transition: all 0.2s ease;
        cursor: pointer;
        min-height: 120px !important;
    }
    
    .fc-daygrid-day:hover {
        background-color: rgba(79, 70, 229, 0.02) !important;
    }
    
    .fc-daygrid-day-top {
        flex-direction: row !important;
        padding: 12px 16px !important;
    }
    
    .fc-daygrid-day-number {
        font-weight: 800 !important;
        color: var(--slate-400) !important;
        font-size: 1.125rem !important;
        text-decoration: none !important;
        transition: color 0.2s;
    }

    .fc-day-today .fc-daygrid-day-number {
        color: #fff !important;
        background: var(--primary);
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }

    .fc-daygrid-day:hover .fc-daygrid-day-number {
        color: var(--slate-900) !important;
    }

    /* Improved contrast for other months */
    .fc-day-other {
        background-color: #fafafa !important;
    }
    
    .fc-day-other .fc-daygrid-day-number {
        opacity: 0.3;
        font-weight: 600 !important;
        color: var(--slate-300) !important;
    }

    /* Event Styling */
    .fc-event {
        margin: 4px 6px !important;
        padding: 6px 10px !important;
        border-radius: 10px !important;
        border: none !important;
        font-weight: 700 !important;
        font-size: 0.75rem !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }
    
    .fc-event:hover {
        transform: scale(1.02);
        filter: brightness(1.05);
    }
    
    .fc-event-title {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fc-col-header-cell-cushion {
        text-decoration: none !important;
        color: var(--slate-500) !important;
        font-weight: 800 !important;
        font-size: 0.75rem !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 16px 0 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            headerToolbar: {
                left: 'prev,today,next',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Hôm nay',
                month: 'Tháng',
                week: 'Tuần',
                day: 'Ngày'
            },
            locale: 'vi',
            events: <?= $data['eventsJson'] ?>,
            eventClick: function(info) {
                if (info.event.url) {
                    window.location.href = info.event.url;
                    info.jsEvent.preventDefault();
                }
            },
            dateClick: function(info) {
                // Quick booking link
                window.location.href = 'index.php?controller=booking&action=create&date=' + info.dateStr;
            }
        });
        calendar.render();
    });
</script>
