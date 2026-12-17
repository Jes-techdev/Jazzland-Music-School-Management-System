<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Course;
use App\Models\ProgrammeEnrolment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Notifications\SystemNotification;
use App\Models\User;

class ParentAppointmentController extends Controller
{
    public function index()
    {
        $studentIds = $this->guardian()->students()->pluck('students.id');

        $appointments = Appointment::with([
            'course',
            'students' => fn ($query) => $query->whereIn('students.id', $studentIds),
        ])
            ->where('requested_by', auth()->id())
            ->whereHas('students', fn ($query) => $query->whereIn('students.id', $studentIds))
            ->orderByDesc('start_at')
            ->paginate(15);

        return view('parent.appointments.index', compact('appointments'));
    }
    
    private function guardian()
    {
        return auth()->user()->guardian()->firstOrFail();
    }

    public function create(Request $request)
    {
        $students = $this->guardian()->students()
            ->where('students.status', 'active')
            ->orderBy('first_name')
            ->get();

        $courses = Course::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedCourseId = $request->query('course_id');

        return view('parent.appointments.create', compact(
            'students',
            'courses',
            'selectedCourseId'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'appointment_type' => ['required', 'in:individual,group'],
            'start_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $guardian = $this->guardian();

        $student = $guardian->students()
            ->where('students.id', $data['student_id'])
            ->where('students.status', 'active')
            ->first();

        abort_unless($student, 403, 'You cannot book lessons for this student.');

        $course = Course::where('is_active', true)
            ->findOrFail($data['course_id']);

        // Ensure group courses have a configured capacity.
        if (
            $data['appointment_type'] === 'group'
            && (!$course->default_capacity || $course->default_capacity < 1)
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'appointment_type' => 'This course is not currently configured for group lesson bookings. Please contact the school.',
            ]);
        }

        if (
            $data['appointment_type'] === 'individual'
            && !in_array($course->lesson_type, ['individual', 'both'])
        ) {
            abort(422, 'This course does not offer individual lessons.');
        }

        if (
            $data['appointment_type'] === 'group'
            && !in_array($course->lesson_type, ['group', 'both'])
        ) {
            abort(422, 'This course does not offer group lessons.');
        }

        $start = Carbon::parse($data['start_at']);
        $end = $start->copy()->addMinutes($course->duration_minutes);

        if (!$start->isSameDay($end)) {
            abort(422, 'The requested lesson must finish on the same day it starts.');
        }

        // Prevent this student from requesting overlapping lessons.
        // Perform booking checks and creation inside one transaction.

        $appointment = DB::transaction(function () use (
            $data,
            $course,
            $student,
            $guardian,
            $start,
            $end
        ) {
            // Lock the student record to prevent simultaneous conflicting bookings.
            $lockedStudent = \App\Models\Student::whereKey($student->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();
        
            if (
                !$lockedStudent ||
                !$guardian->students()
                    ->where('students.id', $student->id)
                    ->exists()
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'student_id' => 'This student is no longer available for booking.',
                ]);
            }
        
            // Check for overlapping pending or confirmed appointments.
            $hasAppointmentConflict = Appointment::whereHas(
                'students',
                fn ($query) => $query->where('students.id', $lockedStudent->id)
            )
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->exists();
        
            if ($hasAppointmentConflict) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'start_at' => 'This student already has a lesson request or booking at that time.',
                ]);
            }
        
            // Check for conflicts with confirmed vacation programme sessions.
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
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'start_at' => 'This student has a confirmed programme session at that time.',
                ]);
            }
        
            // Create the parent's pending appointment request.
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
        
            // Record the initial booking request in appointment history.
            \App\Models\AppointmentHistory::create([
                'appointment_id' => $appointment->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_status' => 'pending',
                'notes' => 'Lesson request submitted by parent.',
            ]);
        
            return $appointment;
        });
            
        // Send notification after the transaction succeeds.
        auth()->user()->notify(new SystemNotification(
            title: 'Lesson Request Submitted',
            message: 'Your lesson request for ' . $student->first_name .
                ' ' . $student->last_name .
                ' has been submitted successfully and is awaiting manager approval.',
            url: route('parent.appointments.show', $appointment->id, false),
            type: 'appointment'
        ));      
        
        
        // Notify all managers about the new appointment request.
        $managers = User::whereHas('role', function ($query) {
            $query->where('name', 'manager');
        })->get();

        foreach ($managers as $manager) {
            $manager->notify(new SystemNotification(
                title: 'New Lesson Booking Request',
                message: 'A new lesson request has been submitted for '
                    . $student->first_name . ' ' . $student->last_name
                    . ' for ' . $course->name
                    . ' on ' . $start->format('d M Y, h:i A')
                    . '. It is awaiting your approval.',
                url: route('manager.appointments.index', [], false),
                type: 'appointment'
            ));
        }

        

        return redirect()->route('parent.appointments.index')
            ->with('success', 'Your lesson request has been submitted for manager approval.');
    }


    public function show(Appointment $appointment)
    {
        $studentIds = $this->guardian()->students()->pluck('students.id');

        $appointment = Appointment::with([
            'course',
            'students' => fn ($query) => $query->whereIn('students.id', $studentIds),
            'instructors',
            'history' => fn ($query) => $query
                ->with('user')
                ->latest(),
        ])
            ->where('requested_by', auth()->id())
            ->whereHas('students')
            ->findOrFail($appointment->id);

        return view('parent.appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $studentIds = $this->guardian()->students()->pluck('students.id');

        return DB::transaction(function () use ($appointment, $data, $studentIds) {

            $appointment = Appointment::whereKey($appointment->id)
                ->where('requested_by', auth()->id())
                ->whereHas('students', function ($query) use ($studentIds) {
                    $query->whereIn('students.id', $studentIds);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending lesson requests can be cancelled by parents.'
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
                'cancellation_reason' => $data['cancellation_reason'] ?? 'Cancelled by parent.',
            ]);

            $appointment->history()->create([
                'user_id' => auth()->id(),
                'action' => 'cancelled',
                'old_status' => 'pending',
                'new_status' => 'cancelled',
                'notes' => 'Lesson request cancelled by parent.',
            ]);

            return redirect()
                ->route('parent.appointments.index')
                ->with('success', 'Your lesson request has been cancelled.');
        });
    }

}