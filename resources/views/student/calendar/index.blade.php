@extends('layouts.dashboard')

@section('title', 'My Calendar')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>My Calendar</h2>
            <p class="text-muted mb-0">
                View your lessons and programme sessions.
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex flex-wrap gap-3 mb-3">
                <span><span class="badge" style="background:#f59e0b;">&nbsp;</span> Pending</span>
                <span><span class="badge" style="background:#2563eb;">&nbsp;</span> Confirmed</span>
                <span><span class="badge" style="background:#16a34a;">&nbsp;</span> Completed</span>
                <span><span class="badge" style="background:#dc2626;">&nbsp;</span> Cancelled</span>
                <span><span class="badge" style="background:#64748b;">&nbsp;</span> No-show</span>
                <span><span class="badge" style="background:#7c3aed;">&nbsp;</span> Programme Session</span>
            </div>

            <div id="student-calendar"></div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('student-calendar');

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

        events: '{{ route("student.calendar.events") }}',

        eventDisplay: 'block',

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        }
    });

    calendar.render();

});
</script>
@endpush
