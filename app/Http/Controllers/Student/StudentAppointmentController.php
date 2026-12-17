<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Appointment;
use App\Models\AppointmentHistory;
use App\Models\Course;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentAppointmentController extends Controller
{
    /**
     * Retrieve and verify the authenticated adult student's profile.
     */
    private function student(): Student
    {
        $student = auth()->user()->student;

        abort_unless(
            $student && $student->status === 'active',
            403,
            'Your student profile is unavailable or inactive. Please contact the school.'
        );

        abort_if(
            !$student->date_of_birth,
            403,
            'Your date of birth is missing. Please contact the school.'
        );

        $age = Carbon::parse($student->date_of_birth)->age;

        abort_if(
            $age < 18,
            403,
            'Only adult students aged 18 or older can request their own lessons. Please ask your parent or guardian to make the request.'
        );

        return $student;
    }

    public function index()
    {
        $student = $this->student();

        $appointments = \App\Models\Appointment::with([
            'course',
            'students',
            'instructors',
        ])
            ->where('requested_by', auth()->id())
            ->whereHas('students', function ($query) use ($student) {
                $query->where('students.id', $student->id);
            })
            ->orderByDesc('start_at')
            ->paginate(15);

        return view('student.appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        $this->student();

        $courses = \App\Models\Course::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedCourseId = $request->query('course_id');

        return view('student.appointments.create', compact(
            'courses',
            'selectedCourseId'
        ));
    }


    public function store(Request $request)
    {
        $student = $this->student();

        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'appointment_type' => ['required', 'in:individual,group'],
            'start_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $course = Course::where('is_active', true)
            ->findOrFail($data['course_id']);

        if (
            $data['appointment_type'] === 'individual'
            && !in_array($course->lesson_type, ['individual', 'both'])
        ) {
            throw ValidationException::withMessages([
                'appointment_type' => 'This course does not offer individual lessons.',
            ]);
        }

        if (
            $data['appointment_type'] === 'group'
            && !in_array($course->lesson_type, ['group', 'both'])
        ) {
            throw ValidationException::withMessages([
                'appointment_type' => 'This course does not offer group lessons.',
            ]);
        }

        if (
            $data['appointment_type'] === 'group'
            && (!$course->default_capacity || $course->default_capacity < 1)
        ) {
            throw ValidationException::withMessages([
                'appointment_type' => 'This course is not configured for group lessons. Please contact the school.',
            ]);
        }

        if (!$course->duration_minutes || $course->duration_minutes < 1) {
            throw ValidationException::withMessages([
                'course_id' => 'This course does not have a valid lesson duration. Please contact the school.',
            ]);
        }

        $start = Carbon::parse($data['start_at'], config('app.timezone'));
        $end = $start->copy()->addMinutes($course->duration_minutes);

        if (!$start->isSameDay($end)) {
            throw ValidationException::withMessages([
                'start_at' => 'The requested lesson must finish on the same day it starts.',
            ]);
        }

        $appointment = DB::transaction(function () use (
            $student,
            $course,
            $data,
            $start,
            $end
        ) {
            $lockedStudent = Student::whereKey($student->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$lockedStudent || !$lockedStudent->date_of_birth) {
                throw ValidationException::withMessages([
                    'start_at' => 'Your student profile is no longer eligible for booking. Please contact the school.',
                ]);
            }

            if (Carbon::parse($lockedStudent->date_of_birth)->age < 18) {
                throw ValidationException::withMessages([
                    'start_at' => 'Only adult students can request their own lessons. Please ask your parent or guardian to make the request.',
                ]);
            }

            $hasAppointmentConflict = Appointment::whereHas(
                'students',
                fn ($query) => $query->where('students.id', $lockedStudent->id)
            )
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->exists();

            if ($hasAppointmentConflict) {
                throw ValidationException::withMessages([
                    'start_at' => 'You already have a lesson request or booking at that time.',
                ]);
            }

            $hasProgrammeConflict = DB::table('programme_enrolments')
                ->join(
                    'programme_sessions',
                    'programme_sessions.programme_id',
                    '=',
                    'programme_enrolments.programme_id'
                )
                ->where('programme_enrolments.student_id', $lockedStudent->id)
                ->where('programme_enrolments.status', 'confirmed')
                ->where('programme_sessions.status', 'scheduled')
                ->whereDate('programme_sessions.session_date', $start->toDateString())
                ->where('programme_sessions.start_time', '<', $end->format('H:i:s'))
                ->where('programme_sessions.end_time', '>', $start->format('H:i:s'))
                ->exists();

            if ($hasProgrammeConflict) {
                throw ValidationException::withMessages([
                    'start_at' => 'You have a confirmed programme session at that time.',
                ]);
            }

            $appointment = Appointment::create([
                'course_id' => $course->id,
                'appointment_type' => $data['appointment_type'],
                'start_at' => $start,
                'end_at' => $end,
                'capacity' => $data['appointment_type'] === 'individual'
                    ? 1
                    : $course->default_capacity,
                'status' => 'pending',
                'location' => null,
                'notes' => $data['notes'] ?? null,
                'created_by' => null,
                'requested_by' => auth()->id(),
            ]);

            $appointment->students()->attach($lockedStudent->id);

            AppointmentHistory::create([
                'appointment_id' => $appointment->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_status' => 'pending',
                'notes' => 'Lesson request submitted by adult student.',
            ]);

            return $appointment;
        });

        auth()->user()->notify(new SystemNotification(
            title: 'Lesson Request Submitted',
            message: 'Your request for ' . $course->name .
                ' on ' . $start->format('d M Y, h:i A') .
                ' has been submitted and is awaiting manager approval.',
            url: route('student.appointments.show', $appointment->id, false),
            type: 'appointment'
        ));

        $managers = User::whereHas('role', function ($query) {
            $query->where('name', 'manager');
        })->get();

        foreach ($managers as $manager) {
            $manager->notify(new SystemNotification(
                title: 'New Student Lesson Request',
                message: 'A new lesson request has been submitted by ' .
                    $student->first_name . ' ' . $student->last_name .
                    ' for ' . $course->name .
                    ' on ' . $start->format('d M Y, h:i A') .
                    '. It is awaiting your approval.',
                url: route('manager.appointments.index', [], false),
                type: 'appointment'
            ));
        }

        return redirect()
            ->route('student.appointments.index')
            ->with('success', 'Your lesson request has been submitted for manager approval.');
    }

    public function show(Appointment $appointment)
    {
        $student = $this->student();

        $appointment = Appointment::with([
            'course',
            'students',
            'instructors',
            'history' => function ($query) {
                $query->with('user')->latest();
            },
        ])
            ->where('requested_by', auth()->id())
            ->whereHas('students', function ($query) use ($student) {
                $query->where('students.id', $student->id);
            })
            ->findOrFail($appointment->id);

        return view('student.appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $student = $this->student();

        $data = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        return DB::transaction(function () use ($appointment, $student, $data) {
            $appointment = Appointment::whereKey($appointment->id)
                ->where('requested_by', auth()->id())
                ->whereHas('students', function ($query) use ($student) {
                    $query->where('students.id', $student->id);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending lesson requests can be cancelled by students.'
                );
            }

            if ($appointment->start_at->isPast()) {
                return back()->with(
                    'error',
                    'You cannot cancel a lesson request that has already started.'
                );
            }

            $appointment->update([
                'status' => 'cancelled',
                'cancellation_reason' => $data['cancellation_reason']
                    ?? 'Cancelled by student.',
            ]);

            $appointment->history()->create([
                'user_id' => auth()->id(),
                'action' => 'cancelled',
                'old_status' => 'pending',
                'new_status' => 'cancelled',
                'notes' => 'Lesson request cancelled by adult student.',
            ]);

            return redirect()
                ->route('student.appointments.index')
                ->with('success', 'Your lesson request has been cancelled.');
        });
    }

}
