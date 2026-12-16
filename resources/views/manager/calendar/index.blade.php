@extends('layouts.dashboard')

@section('title', 'School Calendar')

@section('content')

<div class="mb-4">
    <h2>School Calendar</h2>
    <p class="text-muted mb-0">
        View appointments and programme sessions across the school.
    </p>
</div>

<div class="card">
    <div class="card-body">

        <div class="d-flex flex-wrap gap-3 mb-4">

            <span>
                <span class="badge" style="background:#f59e0b;"> </span>
                Pending
            </span>

            <span>
                <span class="badge" style="background:#2563eb;"> </span>
                Confirmed
            </span>

            <span>
                <span class="badge" style="background:#16a34a;"> </span>
                Completed
            </span>

            <span>
                <span class="badge" style="background:#dc2626;"> </span>
                Cancelled
            </span>

            <span>
                <span class="badge" style="background:#64748b;"> </span>
                No-show
            </span>

            <span>
                <span class="badge" style="background:#7c3aed;"> </span>
                Programme Session
            </span>

        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <label for="instructor-filter" class="form-label">
                    Filter by Instructor
                </label>

                <select id="instructor-filter" class="form-select">
                    <option value="">All Instructors</option>

                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}">
                            {{ $instructor->first_name }} {{ $instructor->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="event-type-filter" class="form-label">
                    Filter by Event Type
                </label>

                <select id="event-type-filter" class="form-select">
                    <option value="">All Events</option>
                    <option value="appointment">Appointments Only</option>
                    <option value="programme_session">Programme Sessions Only</option>
                </select>
            </div>
        </div>

        <div id="manager-calendar"></div>

        <div class="modal fade" id="calendarEventModal" tabindex="-1"
            aria-labelledby="calendarEventModalLabel" aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="calendarEventModalLabel">
                            Calendar Event Details
                        </h5>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>

                    <div class="modal-body">
                        <p><strong>Event:</strong> <span id="modal-event-title"></span></p>
                        <p><strong>Type:</strong> <span id="modal-event-type"></span></p>
                        <p><strong>Instructor:</strong> <span id="modal-instructor"></span></p>
                        <p><strong>Date:</strong> <span id="modal-date"></span></p>
                        <p><strong>Time:</strong> <span id="modal-time"></span></p>
                        <p><strong>Location:</strong> <span id="modal-location"></span></p>
                        <p><strong>Status:</strong> <span id="modal-status"></span></p>
                    </div>

                    <div class="modal-footer">
                        <a href="#" id="modal-record-link" class="btn btn-primary">
                            Open Record
                        </a>

                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
    #manager-calendar {
        min-height: 650px;
    }

    .fc-event {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script type="module">
document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('manager-calendar');

    const calendar = new FullCalendar.Calendar(calendarElement, {

        plugins: [
            FullCalendar.dayGridPlugin,
            FullCalendar.timeGridPlugin,
            FullCalendar.interactionPlugin
        ],

        initialView: 'dayGridMonth',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        height: 'auto',

        nowIndicator: true,

        events: function (fetchInfo, successCallback, failureCallback) {

            const instructorId = document.getElementById('instructor-filter').value;

            const eventType = document.getElementById('event-type-filter').value;

            const url = new URL(
                '{{ route("manager.calendar.events") }}',
                window.location.origin
            );

            if (instructorId) {
                url.searchParams.set('instructor_id', instructorId);
            }

            if (eventType) {
                url.searchParams.set('event_type', eventType);
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Unable to load calendar events.');
                    }

                    return response.json();
                })
                .then(events => successCallback(events))
                .catch(error => {
                    console.error(error);
                    failureCallback(error);
                });
        },

        eventClick: function (info) {
            info.jsEvent.preventDefault();

            const event = info.event;
            const props = event.extendedProps;

            document.getElementById('modal-event-title').textContent =
                event.title || 'Untitled Event';

            document.getElementById('modal-event-type').textContent =
                props.event_type === 'appointment'
                    ? 'Appointment'
                    : 'Programme Session';

            document.getElementById('modal-instructor').textContent =
                props.instructor || 'Not specified';

            document.getElementById('modal-date').textContent =
                event.start
                    ? event.start.toLocaleDateString('en-KE')
                    : 'Not specified';

            document.getElementById('modal-time').textContent =
                event.start
                    ? event.start.toLocaleTimeString('en-KE', {
                        hour: '2-digit',
                        minute: '2-digit'
                    }) + (event.end
                        ? ' – ' + event.end.toLocaleTimeString('en-KE', {
                            hour: '2-digit',
                            minute: '2-digit'
                        })
                        : '')
                    : 'Not specified';

            document.getElementById('modal-location').textContent =
                props.location || 'Not specified';

            document.getElementById('modal-status').textContent =
                props.status || 'Not specified';

            const recordLink = document.getElementById('modal-record-link');

            if (event.url) {
                recordLink.href = event.url;
                recordLink.style.display = '';
            } else {
                recordLink.style.display = 'none';
            }

            const modalElement = document.getElementById('calendarEventModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();
        }
    });

    calendar.render();

    document.getElementById('instructor-filter')
    .addEventListener('change', function () {
        calendar.refetchEvents();
    });

    document.getElementById('event-type-filter')
    .addEventListener('change', function () {
        calendar.refetchEvents();
    });

});
</script>
@endpush
