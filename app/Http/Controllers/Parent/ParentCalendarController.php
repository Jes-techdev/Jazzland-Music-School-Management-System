<?php

namespace App\Http\Controllers\Parent;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ProgrammeSession;


class ParentCalendarController extends Controller
{
    private function guardian()
    {
        return auth()->user()->guardian()->firstOrFail();
    }

    public function index()
    {
        return view('parent.calendar.index');
    }   

    public function events()
    {
        $studentIds = $this->guardian()->students()
            ->pluck('students.id');

        $appointments = Appointment::with([
            'course',
            'instructors',
            'students' => fn ($query) => $query->whereIn(
                'students.id',
                $studentIds
            ),
        ])
            ->whereHas('students', function ($query) use ($studentIds) {
                $query->whereIn('students.id', $studentIds);
            })
            ->orderBy('start_at')
            ->get();

        $appointmentEvents = $appointments->map(function ($appointment) {

            $studentNames = $appointment->students
                ->map(fn ($student) => $student->first_name . ' ' . $student->last_name)
                ->implode(', ');

            $instructorNames = $appointment->instructors
                ->map(fn ($instructor) => $instructor->first_name . ' ' . $instructor->last_name)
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
                'title' => ($appointment->course->name ?? 'Lesson')
                    . ' - ' . $studentNames,
                'start' => $appointment->start_at->toIso8601String(),
                'end' => $appointment->end_at->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'event_type' => 'appointment',
                    'status' => $appointment->status,
                    'location' => $appointment->location,
                    'instructor' => $instructorNames ?: 'Not specified',
                    'students' => $studentNames,
                ],
            ];
        });

        $programmeSessions = ProgrammeSession::with([
            'programme.enrolments' => function ($query) use ($studentIds) {
                $query->whereIn('student_id', $studentIds)
                    ->where('status', 'confirmed')
                    ->with('student');
            },
            'course',
            'instructor',
        ])
            ->where('status', 'scheduled')
            ->whereHas('programme.enrolments', function ($query) use ($studentIds) {
                $query->whereIn('student_id', $studentIds)
                    ->where('status', 'confirmed');
            })
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();
        
        $programmeEvents = $programmeSessions->map(function ($session) {
        
            $studentNames = $session->programme->enrolments
                ->map(fn ($enrolment) => $enrolment->student)
                ->filter()
                ->map(fn ($student) => $student->first_name . ' ' . $student->last_name)
                ->implode(', ');
        
            return [
                'id' => 'session-' . $session->id,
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
                    'instructor' => $session->instructor
                        ? $session->instructor->first_name . ' ' . $session->instructor->last_name
                        : 'Not specified',
                    'students' => $studentNames,
                ],
            ];
        });
        
        $events = $appointmentEvents->concat($programmeEvents)->values();
        
        return response()->json($events);
    }
}
