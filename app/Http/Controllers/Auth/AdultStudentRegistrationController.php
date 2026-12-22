<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Mail\StudentAccountActivationMail;
use App\Services\StudentAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

class AdultStudentRegistrationController extends Controller
{
    /**
     * Display the adult student registration form.
     */
    public function create()
    {
        return view('auth.adult-student-register');
    }

    /**
     * Register an adult student and send an activation email.
     */
    public function store(
        Request $request,
        StudentAccountService $accountService
    ) {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'age_confirmation' => ['accepted'],
        ]);

        // Independently enforce the minimum age on the server.
        if (Carbon::parse($validated['date_of_birth'])->age < 18) {
            return back()
                ->withErrors([
                    'date_of_birth' => 'You must be at least 18 years old to register as an adult student.',
                ])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        // Create the student, user account and consent record.
        $student = $accountService->registerAdultStudent($validated);

        $student->load('user');

        // Generate a temporary signed email activation link.
        $activationUrl = URL::temporarySignedRoute(
            'student.account-activation.show',
            now()->addMinutes(30),
            [
                'student' => $student->id,
                'method' => 'email',
                'flow' => 'adult-registration',
            ]
        );

        // Send the existing student account activation email.
        Mail::to($student->user->email)->send(
            new StudentAccountActivationMail(
                $student,
                $activationUrl
            )
        );

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Registration successful. Please check your email and activate your student account within 30 minutes.'
            );
    }
}
