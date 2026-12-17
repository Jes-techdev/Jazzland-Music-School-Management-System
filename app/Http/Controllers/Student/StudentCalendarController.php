<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ProgrammeSession;

class StudentCalendarController extends Controller
{
    private function student()
    {
        return auth()->user()->student()->firstOrFail();
    }

    public function index()
    {
        return view('student.calendar.index');
    }

    public function events()
    {
        $student = $this->student();

        // Retrieve only appointments involving this student.
        $appointments = Appointment::with([
            'course',
            'instructors',
        ])
            ->whereHas('students', function ($query) use ($student) {
                $query->where('students.id', $student->id);
            })
            ->orderBy('start_at')
            ->get();

        $appointmentEvents = $appointments->map(function ($appointment) {

            $instructorNames = $appointment->instructors
                ->map(fn ($instructor) =>
                    $instructor->first_name . ' ' . $instructor->last_name
                )
                ->implode(', ');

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
                'url' => route('student.lessons.show', $appointment->id),
                'start' => $appointment->start_at->toIso8601String(),
                'end' => $appointment->end_at->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'event_type' => 'appointment',
                    'status' => $appointment->status,
                    'location' => $appointment->location,
                    'instructor' => $instructorNames ?: 'Not specified',
                ],
            ];
        });

        // Retrieve programme sessions with confirmed enrolment
        // belonging to this student only.
        $programmeSessions = ProgrammeSession::with([
            'programme',
            'course',
            'instructor',
        ])
            ->where('status', 'scheduled')
            ->whereHas('programme.enrolments', function ($query) use ($student) {
                $query->where('student_id', $student->id)
                    ->where('status', 'confirmed');
            })
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();

        $programmeEvents = $programmeSessions->map(function ($session) {

            $instructorName = $session->instructor
                ? $session->instructor->first_name . ' '
                    . $session->instructor->last_name
                : 'Not specified';

            return [
                'id' => 'session-' . $session->id,
                'url' => route('student.programme-sessions.show', $session->id),
                'title' => $session->programme->title
                    . ' - ' . ($session->course->name ?? 'Programme Session'),
                'start' => $session->session_date->format('Y-m-d')
                    . 'T' . $session->start_time,
                'end' => $session->session_date->format('Y-m-d')
                    . 'T' . $session->end_time,
                'backgroundColor' => '#7c3aed',
                'borderColor' => '#7c3aed',
                'extendedProps' => [
                    'event_type' => 'programme_session',
                    'status' => $session->status,
                    'location' => $session->location,
                    'instructor' => $instructorName,
                ],
            ];
        });

        $events = $appointmentEvents
            ->concat($programmeEvents)
            ->values();

        return response()->json($events);
    }
}
