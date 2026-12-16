@extends('layouts.dashboard')

@section('title', 'My Family Calendar')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>My Family Calendar</h2>
        <p class="text-muted">
            View your children's lessons and programme sessions.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-3 mb-3">
        <span><span class="badge" style="background:#f59e0b;">&nbsp;</span> Pending</span>
        <span><span class="badge" style="background:#2563eb;">&nbsp;</span> Confirmed</span>
        <span><span class="badge" style="background:#16a34a;">&nbsp;</span> Completed</span>
        <span><span class="badge" style="background:#dc2626;">&nbsp;</span> Cancelled</span>
        <span><span class="badge" style="background:#64748b;">&nbsp;</span> No-show</span>
        <span><span class="badge" style="background:#7c3aed;">&nbsp;</span> Programme Session</span>
    </div>

    <div id="parent-calendar"></div>

    <div class="modal fade" id="parentEventModal" tabindex="-1"
        aria-labelledby="parentEventModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="parentEventModalLabel">
                        Event Details
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <h5 id="parent-event-title" class="mb-3"></h5>

                    <p><strong>Type:</strong> <span id="parent-event-type"></span></p>
                    <p><strong>Children:</strong> <span id="parent-event-students"></span></p>
                    <p><strong>Instructor:</strong> <span id="parent-event-instructor"></span></p>
                    <p><strong>Date:</strong> <span id="parent-event-date"></span></p>
                    <p><strong>Time:</strong> <span id="parent-event-time"></span></p>
                    <p><strong>Location:</strong> <span id="parent-event-location"></span></p>
                    <p><strong>Status:</strong> <span id="parent-event-status"></span></p>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('parent-calendar');

    const calendar = new FullCalendar.Calendar(calendarElement, {
        plugins: [
            FullCalendar.dayGridPlugin,
            FullCalendar.timeGridPlugin,
            FullCalendar.interactionPlugin
        ],
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: "{{ route('parent.calendar.events') }}",
        eventClick: function(info) {
            info.jsEvent.preventDefault();

            const event = info.event;
            const props = event.extendedProps;

            const formatTime = (date) => {
                return date
                    ? date.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    })
                    : 'N/A';
            };

            document.getElementById('parent-event-title').textContent =
                event.title;

            document.getElementById('parent-event-type').textContent =
                props.event_type === 'programme_session'
                    ? 'Programme Session'
                    : 'Appointment';

            document.getElementById('parent-event-students').textContent =
                props.students || 'N/A';

            document.getElementById('parent-event-instructor').textContent =
                props.instructor || 'N/A';

            document.getElementById('parent-event-date').textContent =
                event.start
                    ? event.start.toLocaleDateString()
                    : 'N/A';

            document.getElementById('parent-event-time').textContent =
                formatTime(event.start) + ' - ' + formatTime(event.end);

            document.getElementById('parent-event-location').textContent =
                props.location || 'Not specified';

            document.getElementById('parent-event-status').textContent =
                props.status || 'N/A';

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById('parentEventModal')
            );

            modal.show();
        }
    });

    calendar.render();

});
</script>
@endpush