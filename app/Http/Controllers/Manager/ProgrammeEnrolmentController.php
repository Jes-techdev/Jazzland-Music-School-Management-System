<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Models\ProgrammeEnrolment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Notifications\SystemNotification;

class ProgrammeEnrolmentController extends Controller
{
    public function index(Programme $programme)
    {
        $enrolments = $programme->enrolments()
            ->with('student')
            ->latest()
            ->paginate(15);

        return view(
            'manager.programmes.enrolments.index',
            compact('programme', 'enrolments')
        );
    }

    public function create(Programme $programme)
    {
        $students = Student::where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view(
            'manager.programmes.enrolments.create',
            compact('programme', 'students')
        );
    }

    public function store(Request $request, Programme $programme)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id'
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $student = Student::where('status', 'active')
            ->findOrFail($validated['student_id']);

        DB::transaction(function () use ($programme, $student, $validated) {
            $lockedProgramme = Programme::whereKey($programme->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProgramme->status !== 'published') {
                throw ValidationException::withMessages([
                    'student_id' => 'Students can only be enrolled in published programmes.',
                ]);
            }

            $alreadyEnrolled = ProgrammeEnrolment::where(
                'programme_id',
                $lockedProgramme->id
            )
                ->where('student_id', $student->id)
                ->exists();

            if ($alreadyEnrolled) {
                throw ValidationException::withMessages([
                    'student_id' => 'This student already has an enrolment record for this programme.',
                ]);
            }

            if ($lockedProgramme->capacity !== null) {
                $confirmedCount = ProgrammeEnrolment::where(
                    'programme_id',
                    $lockedProgramme->id
                )
                    ->whereIn('status', ['confirmed', 'completed'])
                    ->count();

                if ($confirmedCount >= $lockedProgramme->capacity) {
                    throw ValidationException::withMessages([
                        'student_id' => 'This programme has reached its maximum capacity.',
                    ]);
                }
            }

            ProgrammeEnrolment::create([
                'programme_id' => $lockedProgramme->id,
                'student_id' => $student->id,
                'status' => 'confirmed',
                'enrolled_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('manager.programmes.enrolments.index', $programme)
            ->with('success', 'Student enrolled successfully.');
    }

    
    public function updateStatus(
        Request $request,
        Programme $programme,
        ProgrammeEnrolment $enrolment
    ) {
        abort_unless($enrolment->programme_id === $programme->id, 404);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,cancelled,completed'
            ],
        ]);

        $shouldNotifyParent = false;
        $parentNotificationTitle = null;

        DB::transaction(function () use (
            $programme,
            $enrolment,
            $validated,
            &$shouldNotifyParent,
            &$parentNotificationTitle
        ) {
            $lockedProgramme = Programme::whereKey($programme->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedEnrolment = ProgrammeEnrolment::whereKey($enrolment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedEnrolment->status;

            // Determine whether the parent should be notified.
            if (
                $oldStatus === 'pending'
                && $validated['status'] === 'confirmed'
            ) {
                $shouldNotifyParent = true;
                $parentNotificationTitle = 'Programme Enrolment Approved';

            } elseif (
                $oldStatus === 'pending'
                && $validated['status'] === 'cancelled'
            ) {
                $shouldNotifyParent = true;
                $parentNotificationTitle = 'Programme Enrolment Declined';

            } elseif (
                $oldStatus === 'confirmed'
                && $validated['status'] === 'cancelled'
            ) {
                $shouldNotifyParent = true;
                $parentNotificationTitle = 'Programme Enrolment Cancelled';
            }

            if ($validated['status'] === 'confirmed') {
                if ($lockedProgramme->status !== 'published') {
                    throw ValidationException::withMessages([
                        'status' => 'Only published programmes can accept confirmed enrolments.',
                    ]);
                }

                if (
                    $lockedEnrolment->status !== 'confirmed' &&
                    $lockedProgramme->capacity !== null
                ) {
                    $confirmedCount = ProgrammeEnrolment::where(
                        'programme_id',
                        $lockedProgramme->id
                    )
                        ->where('status', 'confirmed')
                        ->count();

                    if ($confirmedCount >= $lockedProgramme->capacity) {
                        throw ValidationException::withMessages([
                            'status' => 'The programme has reached its maximum capacity.',
                        ]);
                    }
                }
            }

            $lockedEnrolment->update([
                'status' => $validated['status'],
                'enrolled_at' => $validated['status'] === 'confirmed'
                    ? ($lockedEnrolment->enrolled_at ?? now())
                    : $lockedEnrolment->enrolled_at,
            ]);
        });

        // Notify the primary guardian after the transaction succeeds.
        // Notify the submitting parent and primary guardian after the transaction succeeds.
        if ($shouldNotifyParent) {
            $enrolment->refresh();

            $enrolment->loadMissing([
                'requester',
                'student.guardians.user',
                'programme',
            ]);

            $student = $enrolment->student;

            $programmeTitle = $enrolment->programme->title
                ?? $enrolment->programme->name
                ?? 'the programme';

            if ($student) {
                $primaryGuardian = $student->guardians
                    ->first(fn ($guardian) => (bool) $guardian->pivot->is_primary);

                $recipients = collect([
                    $enrolment->requester,
                    $primaryGuardian?->user,
                ])
                    ->filter()
                    ->unique('id');

                if ($validated['status'] === 'confirmed') {
                    $message = 'The enrolment request for '
                        . $student->first_name . ' ' . $student->last_name
                        . ' in ' . $programmeTitle
                        . ' has been approved.';

                } elseif ($parentNotificationTitle === 'Programme Enrolment Declined') {
                    $message = 'The enrolment request for '
                        . $student->first_name . ' ' . $student->last_name
                        . ' in ' . $programmeTitle
                        . ' has been declined.';

                } else {
                    $message = 'The approved enrolment for '
                        . $student->first_name . ' ' . $student->last_name
                        . ' in ' . $programmeTitle
                        . ' has been cancelled.';
                }

                foreach ($recipients as $recipient) {
                    $recipient->notify(new SystemNotification(
                        title: $parentNotificationTitle,
                        message: $message,
                        url: route('parent.programmes.index', [], false),
                        type: 'programme'
                    ));
                }
            }
        }

        return back()->with('success', 'Enrolment status updated.');
    }

}
