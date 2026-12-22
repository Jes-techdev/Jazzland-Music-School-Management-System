<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;

use App\Models\Programme;
use App\Models\ProgrammeEnrolment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\SystemNotification;
use App\Models\User;
use App\Models\Student;

class ParentProgrammeEnrolmentController extends Controller
{
    private function guardian()
    {
        return auth()->user()->guardian()->firstOrFail();
    }

    public function create(Programme $programme)
    {
        abort_unless(
            $programme->status === 'published'
            && $programme->end_date >= now()->toDateString()
            && $programme->sessions()
                ->where('status', 'scheduled')
                ->whereDate('session_date', '>=', now()->toDateString())
                ->exists(),
            404
        );

        $students = $this->guardian()->students()
            ->where('students.status', 'active')
            ->orderBy('first_name')
            ->get();

        return view('parent.programmes.enrol', compact(
            'programme',
            'students'
        ));
    }


    public function store(Request $request, Programme $programme)
    {
        abort_unless(
            $programme->status === 'published'
            && $programme->end_date >= now()->toDateString()
            && $programme->sessions()
                ->where('status', 'scheduled')->exists(),
            404
        );

        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $guardian = $this->guardian();

        abort_unless(
            $guardian->students()
                ->where('students.id', $data['student_id'])
                ->where('students.status', 'active')
                ->exists(),
            403
        );

        $student = $guardian->students()
        ->where('students.id', $data['student_id'])
        ->firstOrFail();

        
        $enrolment = DB::transaction(function () use ($programme, $data, $guardian) {
            $lockedProgramme = Programme::whereKey($programme->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedProgramme->status === 'published'
                && $lockedProgramme->end_date >= now()->toDateString()
                && $lockedProgramme->sessions()
                    ->where('status', 'scheduled')
                    ->whereDate('session_date', '>=', now()->toDateString())
                    ->exists(),
                422,
                'This programme is no longer accepting enrolments.'
            );

            // Revalidate that the student is still active and belongs to this guardian.
            $student = Student::whereKey($data['student_id'])
                ->where('status', 'active')
                ->whereHas('guardians', function ($query) use ($guardian) {
                    $query->where('guardians.id', $guardian->id);
                })
                ->lockForUpdate()
                ->first();

            if (!$student) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'student_id' => 'This student is no longer available for enrolment.',
                ]);
            }

            // Check for an existing enrolment.
            $enrolment = ProgrammeEnrolment::where(
                'programme_id', $lockedProgramme->id
            )
                ->where('student_id', $data['student_id'])
                ->lockForUpdate()
                ->first();

            // Count confirmed and completed enrolments.
            $confirmedCount = ProgrammeEnrolment::where(
                'programme_id', $lockedProgramme->id
            )
                ->whereIn('status', ['confirmed', 'completed'])
                ->count();

            if (
                $lockedProgramme->capacity !== null
                && $confirmedCount >= $lockedProgramme->capacity
            ) {
                abort(422, 'This programme is currently full.');
            }

            if ($enrolment) {
                if ($enrolment->status !== 'cancelled') {
                    abort(422, 'This student already has an enrolment for this programme.');
                }

                $enrolment->update([
                    'requested_by_user_id' => auth()->id(),
                    'status' => 'pending',
                    'enrolled_at' => now(),
                    'notes' => $data['notes'] ?? null,
                ]);

                return $enrolment;
            }

            return ProgrammeEnrolment::create([
                'programme_id' => $lockedProgramme->id,
                'student_id' => $data['student_id'],
                'requested_by_user_id' => auth()->id(),
                'status' => 'pending',
                'enrolled_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);
        });


        // Notify the parent after the enrolment transaction succeeds.
        $programmeTitle = $programme->title ?? $programme->name ?? 'the programme';

        auth()->user()->notify(new SystemNotification(
            title: 'Programme Enrolment Submitted',
            message: 'Your enrolment request for '
                . $student->first_name . ' ' . $student->last_name
                . ' in ' . $programmeTitle
                . ' has been submitted successfully and is awaiting manager approval.',
            url: route('parent.programmes.index', [], false),
            type: 'programme'
        ));


        // Notify all managers about the new programme enrolment.
        $managers = User::whereHas('role', function ($query) {
            $query->where('name', 'manager');
        })->get();

        foreach ($managers as $manager) {
            $manager->notify(new SystemNotification(
                title: 'New Programme Enrolment Request',
                message: 'A new enrolment request has been submitted for '
                    . $student->first_name . ' ' . $student->last_name
                    . ' in ' . $programmeTitle
                    . '. It is awaiting your approval.',
                url: route('manager.programmes.index', [], false),
                type: 'programme'
            ));
        }


        return redirect()->route('parent.programmes.index')
            ->with('success', 'Your enrolment request has been submitted for approval.');
    }

    public function index()
    {
        $enrolments = $this->guardian()->students()
            ->with(['programmeEnrolments.programme', 'programmeEnrolments.student'])
            ->get()
            ->flatMap(function ($student) {
                return $student->programmeEnrolments;
            })
            ->sortByDesc('enrolled_at');

        return view('parent.programmes.index', compact('enrolments'));
    }
}
