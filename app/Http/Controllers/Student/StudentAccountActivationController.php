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
     * Display the initial password setup form.
     */
    public function show(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $student->load('user');

        $activationMethod = $request->query('method', 'in_person');

        if (!in_array($activationMethod, ['in_person', 'email'], true)) {
            abort(403, 'Invalid account activation method.');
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

        $consentService->assertStudentAccountConsent($student);

        // Preserve the expiry of the original signed activation link.
        $expiresAt = Carbon::createFromTimestamp(
            (int) $request->query('expires')
        );

        // Generate a separate signed URL for password submission.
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
     * Save the student's password and activate the account.
     */
    public function activate(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $activationMethod = $request->query('method', 'in_person');

        if (!in_array($activationMethod, ['in_person', 'email'], true)) {
            abort(403, 'Invalid account activation method.');
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(function () use (
            $student,
            $validated,
            $consentService,
            $activationMethod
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

            // Check consent again immediately before activation.
            $consentService->assertStudentAccountConsent($lockedStudent);

            $lockedStudent->user->password = Hash::make(
                $validated['password']
            );

            // Only email-based activation verifies the email address.
            if ($activationMethod === 'email') {
                $lockedStudent->user->email_verified_at = now();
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
