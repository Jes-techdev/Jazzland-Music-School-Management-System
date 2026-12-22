<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Notifications\SystemNotification;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Find the instructor profile linked to this account.
        $instructor = $user->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $today = now()->toDateString();

        // Get the instructor's assigned appointments.
        $appointments = $instructor->appointments();

        // Lessons scheduled for today.
        $todayLessons = (clone $appointments)
            ->whereDate('start_at', $today)
            ->where('appointments.status', 'confirmed')
            ->count();

        // Upcoming confirmed lessons.
        $upcomingLessons = (clone $appointments)
            ->where('appointments.start_at', '>', now())
            ->where('appointments.status', 'confirmed')
            ->count();

        // Lessons already completed.
        $completedLessons = (clone $appointments)
            ->where('appointments.status', 'completed')
            ->count();

        // Total distinct students assigned to this instructor.
        $totalStudents = DB::table('appointment_student')
            ->join(
                'appointment_instructor',
                'appointment_student.appointment_id',
                '=',
                'appointment_instructor.appointment_id'
            )
            ->where('appointment_instructor.instructor_id', $instructor->id)
            ->distinct()
            ->count('appointment_student.student_id');

        return view('dashboards.instructor', compact(
            'instructor',
            'todayLessons',
            'upcomingLessons',
            'completedLessons',
            'totalStudents'
        ));
    }

    public function lessons()
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $lessons = $instructor->appointments()
            ->with(['course', 'students'])
            ->orderBy('start_at', 'desc')
            ->paginate(15);

        return view('instructor.lessons.index', compact('instructor', 'lessons'));
    }


    public function showLesson($appointmentId)
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        // Only retrieve appointments assigned to this instructor.
        $lesson = $instructor->appointments()
            ->with(['course', 'students'])
            ->findOrFail($appointmentId);

        return view('instructor.lessons.show', compact(
            'instructor',
            'lesson'
        ));
    }

    public function attendance($appointmentId)
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $lesson = $instructor->appointments()
            ->with(['course', 'students'])
            ->findOrFail($appointmentId);

        if (!in_array($lesson->status, ['confirmed', 'completed'])) {
            abort(403, 'Attendance is not available for this lesson.');
        }

        return view('instructor.lessons.attendance', compact(
            'instructor',
            'lesson'
        ));
    }

    
    public function saveAttendance(Request $request, $appointmentId)
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $validated = $request->validate([
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', 'in:present,absent'],
            'attendance.*.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $attendance = $validated['attendance'];

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $instructor,
            $appointmentId,
            $attendance
        ) {
            // Lock the appointment and verify instructor assignment.
            $lesson = $instructor->appointments()
                ->whereKey($appointmentId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lesson->status !== 'confirmed') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'attendance' => 'Attendance can only be updated for confirmed lessons.',
                ]);
            }

            if (now()->lt($lesson->start_at)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'attendance' => 'Attendance can only be recorded once the lesson has started.',
                ]);
            }

            $lesson->load('students');

            $assignedStudentIds = $lesson->students
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $submittedStudentIds = array_map(
                'intval',
                array_keys($attendance)
            );

            // Ensure every assigned student has an attendance entry.
            $missingStudents = array_diff(
                $assignedStudentIds,
                $submittedStudentIds
            );

            if (!empty($missingStudents)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'attendance' => 'Please record attendance for every student.',
                ]);
            }

            // Reject attendance entries for students not assigned to this lesson.
            $unexpectedStudents = array_diff(
                $submittedStudentIds,
                $assignedStudentIds
            );

            if (!empty($unexpectedStudents)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'attendance' => 'Attendance contains students who are not assigned to this lesson.',
                ]);
            }

            // Save all attendance records.
            foreach ($lesson->students as $student) {
                $studentAttendance = $attendance[$student->id];

                $lesson->students()->updateExistingPivot($student->id, [
                    'attendance_status' => $studentAttendance['status'],
                    'attendance_notes' => $studentAttendance['notes'] ?? null,
                    'attendance_marked_at' => now(),
                    'attendance_marked_by' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('instructor.lessons.show', $appointmentId)
            ->with('success', 'Student attendance has been saved successfully.');
    }

    public function completeLesson($appointmentId)
    {
        $instructor = auth()->user()->instructor;
    
        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }
    
        $lesson = \Illuminate\Support\Facades\DB::transaction(function () use (
            $instructor,
            $appointmentId
        ) {
            // Lock the appointment and verify instructor assignment.
            $lesson = $instructor->appointments()
                ->whereKey($appointmentId)
                ->lockForUpdate()
                ->firstOrFail();
    
            if ($lesson->status !== 'confirmed') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'lesson' => 'Only confirmed lessons can be marked as completed.',
                ]);
            }
    
            if (now()->lt($lesson->end_at)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'lesson' => 'A lesson can only be completed after its scheduled end time.',
                ]);
            }
    
            // Load students, guardian accounts and course.
            $lesson->load([
                'students.guardians.user',
                'course',
            ]);
    
            // Ensure attendance has been recorded for every assigned student.
            $unrecordedStudents = $lesson->students->filter(function ($student) {
                return !in_array(
                    $student->pivot->attendance_status,
                    ['present', 'absent'],
                    true
                );
            });
    
            if ($unrecordedStudents->isNotEmpty()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'attendance' => 'Please record attendance for every assigned student before completing this lesson.',
                ]);
            }
    
            $oldStatus = $lesson->status;
    
            $lesson->update([
                'status' => 'completed',
            ]);
    
            $lesson->history()->create([
                'user_id' => auth()->id(),
                'action' => 'lesson_completed',
                'old_status' => $oldStatus,
                'new_status' => 'completed',
                'notes' => 'Lesson marked as completed by the instructor.',
            ]);
    
            return $lesson;
        });
    
        // Notifications are sent only after the transaction commits.
    
        // Notify all managers.
        $managers = User::whereHas('role', function ($query) {
            $query->where('name', 'manager');
        })->get();
    
        $instructorName = $instructor->first_name . ' ' . $instructor->last_name;
        $courseName = $lesson->course->name ?? 'a lesson';
    
        foreach ($managers as $manager) {
            $manager->notify(new SystemNotification(
                title: 'Lesson Completed',
                message: $instructorName . ' has marked '
                    . $courseName . ' as completed on '
                    . $lesson->start_at->format('d M Y, h:i A') . '.',
                url: route('manager.appointments.index', [], false),
                type: 'appointment'
            ));
        }
    
        // Notify all linked guardians who have parent accounts.
        // Group by parent account to prevent duplicate notifications.
        $parentNotifications = [];

        foreach ($lesson->students as $student) {
            foreach ($student->guardians as $guardian) {
                $parent = $guardian->user;

                if (!$parent || $parent->role?->name !== 'parent') {
                    continue;
                }

                $parentNotifications[$parent->id] ??= [
                    'user' => $parent,
                    'children' => [],
                ];

                $parentNotifications[$parent->id]['children'][] =
                    trim($student->first_name . ' ' . $student->last_name);
            }
        }

        foreach ($parentNotifications as $notificationData) {
            $parent = $notificationData['user'];

            $childrenNames = implode(
                ', ',
                array_unique($notificationData['children'])
            );

            $parent->notify(new SystemNotification(
                title: 'Lesson Completed',
                message: 'The lesson for '
                    . $childrenNames
                    . ' in ' . $courseName
                    . ' was completed on '
                    . $lesson->start_at->format('d M Y, h:i A') . '.',
                url: null,
                type: 'appointment'
            ));
        }

    
        return redirect()
            ->route('instructor.lessons.show', $lesson->id)
            ->with('success', 'Lesson has been marked as completed successfully.');
    }

    public function attendanceHistory()
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $lessons = $instructor->appointments()
            ->with(['course', 'students'])
            ->whereHas('students', function ($query) {
                $query->whereIn(
                    'appointment_student.attendance_status',
                    ['present', 'absent']
                );
            })
            ->orderBy('start_at', 'desc')
            ->paginate(15);

        return view('instructor.lessons.attendance-history', compact(
            'instructor',
            'lessons'
        ));
    }

    
    public function calendarEvents()
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        // Retrieve the instructor's appointments.
        $appointments = $instructor->appointments()
            ->with('course')
            ->orderBy('start_at')
            ->get();

        // Convert appointments into FullCalendar events.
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
                ],

                'url' => route(
                    'instructor.lessons.show',
                    $appointment->id
                ),
            ];
        });

        // Retrieve the instructor's scheduled programme sessions.
        $programmeSessions = $instructor->programmeSessions()
            ->with(['programme', 'course'])
            ->where('status', 'scheduled')
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();

        // Convert programme sessions into FullCalendar events.
        $programmeEvents = $programmeSessions->map(function ($session) {

            $color = '#7c3aed';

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

                'backgroundColor' => $color,
                'borderColor' => $color,

                'extendedProps' => [
                    'event_type' => 'programme_session',
                    'status' => $session->status,
                    'location' => $session->location,
                ],
            ];
        });

        // Combine both event collections.
        $events = $appointmentEvents
            ->concat($programmeEvents)
            ->values();

        return response()->json($events);
    }


    public function calendar()
    {
        $instructor = auth()->user()->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        return view('instructor.calendar.index', compact('instructor'));
    }

}
