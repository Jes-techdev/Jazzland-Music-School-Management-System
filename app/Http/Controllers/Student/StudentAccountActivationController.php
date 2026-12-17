<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\StudentConsentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class StudentAccountActivationController extends Controller
{
    /**
     * Display the appropriate account activation page.
     */
    public function show(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $student->load('user');

        $activationMethod = $request->query('method', 'in_person');
        $flow = $request->query('flow');

        if (!in_array($activationMethod, ['in_person', 'email'], true)) {
            abort(403, 'Invalid account activation method.');
        }

        if (!in_array($flow, [null, 'adult-registration'], true)) {
            abort(403, 'Invalid account activation flow.');
        }

        if (
            !$student->user ||
            $student->status !== 'active' ||
            $student->account_status !== 'pending'
        ) {
            abort(403, 'This student account cannot be activated.');
        }

        if ($activationMethod === 'email' && !$student->user->email) {
            abort(403, 'This account does not have an email address.');
        }

        $consent = $consentService->assertStudentAccountConsent($student);

        // Adult self-registration uses email verification only.
        if ($flow === 'adult-registration') {
            if (
                $activationMethod !== 'email' ||
                $consent->method !== 'student_portal' ||
                Carbon::parse($student->date_of_birth)->age < 18
            ) {
                abort(403, 'This adult registration cannot be verified.');
            }

            $expiresAt = Carbon::createFromTimestamp(
                (int) $request->query('expires')
            );

            $activationUrl = URL::temporarySignedRoute(
                'student.account-activation.activate',
                $expiresAt,
                [
                    'student' => $student->id,
                    'method' => 'email',
                    'flow' => 'adult-registration',
                ]
            );

            return view(
                'student.account-activation.verify-email',
                compact('student', 'activationUrl')
            );
        }

        // Existing manager-created student password setup flow.
        $expiresAt = Carbon::createFromTimestamp(
            (int) $request->query('expires')
        );

        $activationUrl = URL::temporarySignedRoute(
            'student.account-activation.activate',
            $expiresAt,
            [
                'student' => $student->id,
                'method' => $activationMethod,
            ]
        );

        return view(
            'student.account-activation.show',
            compact('student', 'activationUrl')
        );
    }

    /**
     * Activate the account using the appropriate workflow.
     */
    public function activate(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $activationMethod = $request->query('method', 'in_person');
        $flow = $request->query('flow');

        if (!in_array($activationMethod, ['in_person', 'email'], true)) {
            abort(403, 'Invalid account activation method.');
        }

        if (!in_array($flow, [null, 'adult-registration'], true)) {
            abort(403, 'Invalid account activation flow.');
        }

        // Only the existing password-setup flow requires a new password.
        $validated = [];

        if ($flow !== 'adult-registration') {
            $validated = $request->validate([
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ]);
        }

        DB::transaction(function () use (
            $student,
            $validated,
            $consentService,
            $activationMethod,
            $flow
        ) {
            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedStudent->load('user');

            if (
                !$lockedStudent->user ||
                $lockedStudent->status !== 'active' ||
                $lockedStudent->account_status !== 'pending'
            ) {
                abort(403, 'This student account cannot be activated.');
            }

            if (
                $activationMethod === 'email' &&
                !$lockedStudent->user->email
            ) {
                abort(403, 'This account does not have an email address.');
            }

            // Recheck consent immediately before activation.
            $consent = $consentService->assertStudentAccountConsent(
                $lockedStudent
            );

            if ($flow === 'adult-registration') {
                if (
                    $activationMethod !== 'email' ||
                    $consent->method !== 'student_portal' ||
                    Carbon::parse($lockedStudent->date_of_birth)->age < 18
                ) {
                    abort(403, 'This adult registration cannot be verified.');
                }

                // Preserve the password chosen during registration.
                $lockedStudent->user->email_verified_at = now();
            } else {
                // Existing manager-created account password setup.
                $lockedStudent->user->password = Hash::make(
                    $validated['password']
                );

                if ($activationMethod === 'email') {
                    $lockedStudent->user->email_verified_at = now();
                }
            }

            $lockedStudent->user->save();

            $lockedStudent->account_status = 'active';
            $lockedStudent->save();
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Your student account has been activated. You can now log in using your student username and password.'
            );
    }
}
