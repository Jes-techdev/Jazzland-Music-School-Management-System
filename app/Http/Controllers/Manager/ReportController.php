<?php

namespace App\Http\Controllers\Manager;

use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Student;
use App\Models\Instructor;
use App\Models\Programme;
use App\Models\ProgrammeSession;
use App\Models\ProgrammeEnrolment;

class ReportController extends Controller
{
    public function students(Request $request)
    {
        // Validate the report filters.
        $filters = $request->validate([
            'status' => ['nullable', 'in:active,inactive'],
            'account_status' => ['nullable', 'in:pending,active,suspended'],
        ]);

        // Build the student register query.
        $studentsQuery = Student::with('guardians');

        if (!empty($filters['status'])) {
            $studentsQuery->where('status', $filters['status']);
        }

        if (!empty($filters['account_status'])) {
            $studentsQuery->where('account_status', $filters['account_status']);
        }

        $students = $studentsQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Calculate overall student statistics.
        $stats = [
            'total' => Student::count(),

            'active' => Student::where('status', 'active')->count(),

            'inactive' => Student::where('status', 'inactive')->count(),

            'pending_accounts' => Student::where('account_status', 'pending')->count(),

            'active_accounts' => Student::where('account_status', 'active')->count(),

            'suspended_accounts' => Student::where('account_status', 'suspended')->count(),
        ];

        return view('manager.reports.students', compact('students', 'stats'));
    }


    public function appointments(Request $request)
    {
        // Validate report filters.
        $filters = $request->validate([
            'status' => ['nullable', 'in:pending,confirmed,completed,cancelled,no_show'],
            'appointment_type' => ['nullable', 'in:individual,group'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);

        // Build the appointment register query.
        $appointmentsQuery = Appointment::with([
            'course',
            'students',
            'instructors',
        ]);

        if (!empty($filters['status'])) {
            $appointmentsQuery->where('status', $filters['status']);
        }

        if (!empty($filters['appointment_type'])) {
            $appointmentsQuery->where('appointment_type', $filters['appointment_type']);
        }

        if (!empty($filters['date_from'])) {
            $appointmentsQuery->whereDate('start_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $appointmentsQuery->whereDate('start_at', '<=', $filters['date_to']);
        }

        $appointments = $appointmentsQuery
            ->latest('start_at')
            ->paginate(15)
            ->withQueryString();

        // Calculate overall appointment statistics.
        $stats = [
            'total' => Appointment::count(),

            'pending' => Appointment::where('status', 'pending')->count(),

            'confirmed' => Appointment::where('status', 'confirmed')->count(),

            'completed' => Appointment::where('status', 'completed')->count(),

            'cancelled' => Appointment::where('status', 'cancelled')->count(),

            'no_show' => Appointment::where('status', 'no_show')->count(),

            'individual' => Appointment::where('appointment_type', 'individual')->count(),

            'group' => Appointment::where('appointment_type', 'group')->count(),
        ];

        return view('manager.reports.appointments', compact(
            'appointments',
            'stats'
        ));
    }


    public function attendance(Request $request)
    {
        // Validate attendance report filters.
        $filters = $request->validate([
            'attendance_status' => [
                'nullable',
                'in:present,absent,not_recorded',
            ],
            'student_id' => ['nullable', 'exists:students,id'],
            'instructor_id' => ['nullable', 'exists:instructors,id'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        // Build the attendance register query.
        $attendanceQuery = Appointment::query()
        ->with([
            'course',
            'instructors',
            'students' => function ($query) use ($filters) {

                if (!empty($filters['attendance_status'])) {
                    $query->where(
                        'appointment_student.attendance_status',
                        $filters['attendance_status']
                    );
                }

                if (!empty($filters['student_id'])) {
                    $query->where(
                        'students.id',
                        $filters['student_id']
                    );
                }
            },
        ])
        ->whereHas('students');

        // Filter by attendance status.
        if (!empty($filters['attendance_status'])) {
            $attendanceQuery->whereHas('students', function ($query) use ($filters) {
                $query->where(
                    'appointment_student.attendance_status',
                    $filters['attendance_status']
                );
            });
        }

        // Filter by student.
        if (!empty($filters['student_id'])) {
            $attendanceQuery->whereHas('students', function ($query) use ($filters) {
                $query->where('students.id', $filters['student_id']);
            });
        }

        // Filter by instructor.
        if (!empty($filters['instructor_id'])) {
            $attendanceQuery->whereHas('instructors', function ($query) use ($filters) {
                $query->where('instructors.id', $filters['instructor_id']);
            });
        }

        // Filter by lesson date.
        if (!empty($filters['date_from'])) {
            $attendanceQuery->whereDate('start_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $attendanceQuery->whereDate('start_at', '<=', $filters['date_to']);
        }

        $appointments = $attendanceQuery
            ->latest('start_at')
            ->paginate(15)
            ->withQueryString();

        // Calculate overall attendance statistics.
        $stats = [
            'total' => DB::table('appointment_student')->count(),

            'present' => DB::table('appointment_student')
                ->where('attendance_status', 'present')
                ->count(),

            'absent' => DB::table('appointment_student')
                ->where('attendance_status', 'absent')
                ->count(),

            'not_recorded' => DB::table('appointment_student')
                ->where('attendance_status', 'not_recorded')
                ->count(),
        ];

        // Calculate attendance rate using recorded attendance only.
        $recorded = $stats['present'] + $stats['absent'];

        $stats['attendance_rate'] = $recorded > 0
            ? round(($stats['present'] / $recorded) * 100, 1)
            : 0;

        $students = Student::orderBy('first_name')->get();

        $instructors = Instructor::orderBy('first_name')->get();

        return view('manager.reports.attendance', compact(
            'appointments',
            'stats',
            'students',
            'instructors'
        ));
    }


    public function instructors(Request $request)
    {
        // Validate report filters.
        $filters = $request->validate([
            'status' => ['nullable', 'in:active,inactive'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        // Build the instructor report query.
        $instructorsQuery = Instructor::with([
            'instruments',
            'availabilities',
            'appointments' => function ($query) use ($filters) {
                $query->whereIn('status', ['confirmed', 'completed']);

                if (!empty($filters['date_from'])) {
                    $query->whereDate('start_at', '>=', $filters['date_from']);
                }

                if (!empty($filters['date_to'])) {
                    $query->whereDate('start_at', '<=', $filters['date_to']);
                }
            },
            'programmeSessions' => function ($query) use ($filters) {
                $query->where('status', 'scheduled');

                if (!empty($filters['date_from'])) {
                    $query->whereDate('session_date', '>=', $filters['date_from']);
                }

                if (!empty($filters['date_to'])) {
                    $query->whereDate('session_date', '<=', $filters['date_to']);
                }
            },
        ]);

        if (!empty($filters['status'])) {
            $instructorsQuery->where('status', $filters['status']);
        }

        $instructors = $instructorsQuery
            ->orderBy('first_name')
            ->get();

        // Calculate workload for each instructor.
        foreach ($instructors as $instructor) {
            $appointmentMinutes = $instructor->appointments->sum(
                fn ($appointment) => $appointment->start_at->diffInMinutes(
                    $appointment->end_at
                )
            );

            $programmeMinutes = $instructor->programmeSessions->sum(
                fn ($session) => \Illuminate\Support\Carbon::parse(
                    $session->start_time
                )->diffInMinutes(
                    \Illuminate\Support\Carbon::parse($session->end_time)
                )
            );

            $instructor->appointment_count = $instructor->appointments->count();

            $instructor->programme_session_count = $instructor->programmeSessions->count();

            $instructor->appointment_hours = round($appointmentMinutes / 60, 1);

            $instructor->programme_hours = round($programmeMinutes / 60, 1);

            $instructor->total_teaching_hours = round(
                ($appointmentMinutes + $programmeMinutes) / 60,
                1
            );

            $instructor->available_slots = $instructor->availabilities
                ->where('is_available', true)
                ->count();

            $instructor->unavailable_slots = $instructor->availabilities
                ->where('is_available', false)
                ->count();
        }

        // Calculate overall instructor statistics.
        $stats = [
            'total' => Instructor::count(),

            'active' => Instructor::where('status', 'active')->count(),

            'inactive' => Instructor::where('status', 'inactive')->count(),

            'total_appointments' => Appointment::whereIn(
                'status',
                ['confirmed', 'completed']
            )->count(),

            'total_programme_sessions' => ProgrammeSession::where(
                'status',
                'scheduled'
            )->count(),
        ];

        return view('manager.reports.instructors', compact(
            'instructors',
            'stats',
            'filters'
        ));
    }


    public function programmes(Request $request)
    {
        // Validate the report filters.
        $filters = $request->validate([
            'status' => ['nullable', 'in:draft,published,ongoing,completed,cancelled'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        // Retrieve programmes and calculate their related record counts.
        $programmesQuery = Programme::withCount([
            'sessions as scheduled_sessions_count' => function ($query) {
                $query->where('status', 'scheduled');
            },
            'enrolments as confirmed_enrolments_count' => function ($query) {
                $query->whereIn('status', ['confirmed', 'completed']);
            },
            'enrolments as pending_enrolments_count' => function ($query) {
                $query->where('status', 'pending');
            },
        ]);

        // Apply the selected filters.
        if (!empty($filters['status'])) {
            $programmesQuery->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $programmesQuery->whereDate('start_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $programmesQuery->whereDate('start_date', '<=', $filters['date_to']);
        }

        // Retrieve the filtered programmes.
        $programmes = $programmesQuery
            ->orderBy('start_date')
            ->paginate(15)
            ->withQueryString();

        // Calculate available spaces for each programme.
        foreach ($programmes as $programme) {
            $programme->available_spaces = $programme->capacity === null
                ? null
                : max(0, $programme->capacity - $programme->confirmed_enrolments_count);
        }

        // Calculate overall summary statistics.
        $stats = [
            'total' => Programme::count(),
            'published' => Programme::where('status', 'published')->count(),
            'ongoing' => Programme::where('status', 'ongoing')->count(),
            'completed' => Programme::where('status', 'completed')->count(),

            'confirmed_enrolments' => ProgrammeEnrolment::whereIn(
                'status',
                ['confirmed', 'completed']
            )->count(),

            'pending_enrolments' => ProgrammeEnrolment::where(
                'status',
                'pending'
            )->count(),
        ];

        return view('manager.reports.programmes', compact(
            'programmes',
            'stats',
            'filters'
        ));
    }


    public function index()
    {
        return view('manager.reports.index');
    }

}
