<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ProgrammeSession;

class CalendarController extends Controller
{
    public function index()
    {
        $instructors = \App\Models\Instructor::orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('manager.calendar.index', compact('instructors'));
    }

    public function events()
    {
        $instructorId = request()->query('instructor_id');

        $eventType = request()->query('event_type');

        // Retrieve appointments, optionally filtered by instructor.
        $appointmentsQuery = Appointment::with([
            'course',
            'instructors',
        ]);

        if ($eventType === 'programme_session') {
            $appointmentsQuery->whereRaw('1 = 0');
        }

        if ($instructorId) {
            $appointmentsQuery->whereHas('instructors', function ($query) use ($instructorId) {
                $query->where('instructors.id', $instructorId);
            });
        }

        $appointments = $appointmentsQuery
            ->orderBy('start_at')
            ->get();

        $appointmentEvents = $appointments->map(function ($appointment) {

            $colors = [
                'pending' => '#f59e0b',
                'confirmed' => '#2563eb',
                'completed' => '#16a34a',
                'cancelled' => '#dc2626',
                'no_show' => '#64748b',
            ];

            $color = $colors[$appointment->status] ?? '#64748b';

            return [
                'id' => 'appointment-' . $appointment->id,
                'title' => $appointment->course->name ?? 'Lesson',
                'start' => $appointment->start_at->toIso8601String(),
                'end' => $appointment->end_at->toIso8601String(),

                'backgroundColor' => $color,
                'borderColor' => $color,

                'extendedProps' => [
                    'event_type' => 'appointment',
                    'status' => $appointment->status,
                    'location' => $appointment->location,
                    'appointment_type' => $appointment->appointment_type,
                    'instructor' => $appointment->instructors
                        ->map(function ($instructor) {
                            return $instructor->first_name . ' ' . $instructor->last_name;
                        })
                        ->implode(', '),
                ],

                'url' => route(
                    'manager.appointments.show',
                    $appointment->id
                ),
            ];
        });

        // Retrieve all scheduled programme sessions.
        $programmeSessionsQuery = ProgrammeSession::with([
                'programme',
                'course',
                'instructor',
            ])
            ->where('status', 'scheduled');

        if ($eventType === 'appointment') {
            $programmeSessionsQuery->whereRaw('1 = 0');
        }
        
        if ($instructorId) {
            $programmeSessionsQuery->where('instructor_id', $instructorId);
        }
        
        $programmeSessions = $programmeSessionsQuery
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();

        $programmeEvents = $programmeSessions->map(function ($session) {

            $start = $session->session_date->format('Y-m-d')
                . 'T' . $session->start_time;

            $end = $session->session_date->format('Y-m-d')
                . 'T' . $session->end_time;

            return [
                'id' => 'session-' . $session->id,

                'title' => ($session->programme->title ?? 'Programme')
                    . ' - ' . ($session->course->name ?? 'Lesson'),

                'start' => $start,
                'end' => $end,

                'backgroundColor' => '#7c3aed',
                'borderColor' => '#7c3aed',

                'extendedProps' => [
                    'event_type' => 'programme_session',
                    'status' => $session->status,
                    'location' => $session->location,
                    'instructor' => $session->instructor
                        ? $session->instructor->first_name . ' '
                            . $session->instructor->last_name
                        : 'Unassigned',
                
                    ],
                    
                'url' => route('manager.programmes.sessions.edit', [
                    $session->programme_id,
                    $session->id,
                ]),
            ];
        });

        // Combine appointments and programme sessions.
        $events = $appointmentEvents
            ->concat($programmeEvents)
            ->values();

        return response()->json($events);
    }
}
