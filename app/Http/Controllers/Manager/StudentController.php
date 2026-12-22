<?php

namespace App\Http\Controllers\Manager;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
// use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentConsent;
use App\Services\StudentConsentService;
use App\Services\StudentAccountService;
use App\Mail\StudentAccountActivationMail;



class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('guardians')
            ->latest()
            ->paginate(10);

        return view('manager.students.index', compact('students'));
    }

    public function create()
    {
        return view('manager.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Student::create($validated);

        return redirect()
            ->route('manager.students.index')
            ->with('success', 'Student registered successfully.');
    }

    
    public function show(Student $student)
    {
        $student->load([
            'user',
            'guardians',
            'consents' => function ($query) {
                $query->with([
                    'guardian',
                    'consentedByUser',
                    'recordedByUser',
                    'withdrawnByUser',
                ])->latest('decided_at');
            },
        ]);

        $consentTypes = config('student_consents.types', []);

        return view('manager.students.show', compact(
            'student',
            'consentTypes'
        ));
    }


    public function storeConsent(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $validated = $request->validate([
            'consent_type' => [
                'required',
                'string',
                Rule::in(array_keys(config('student_consents.types', []))),
            ],
            'status' => [
                'required',
                'string',
                Rule::in(['granted', 'declined']),
            ],
            'consent_version' => ['required', 'string', 'max:30'],
            'method' => [
                'required',
                'string',
                Rule::in(['paper_form', 'in_person']),
            ],
            'guardian_id' => ['nullable', 'integer', 'exists:guardians,id'],
            'evidence_reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if (!$student->date_of_birth) {
            throw ValidationException::withMessages([
                'date_of_birth' => 'A date of birth is required before recording consent.',
            ]);
        }

        $isAdult = Carbon::parse($student->date_of_birth)->age >= 18;

        if ($isAdult) {
            if (!empty($validated['guardian_id'])) {
                throw ValidationException::withMessages([
                    'guardian_id' => 'An adult student must give their own consent.',
                ]);
            }

            $consentedByType = 'student';
            $guardian = null;
            $consentedByUser = null;
        } else {
            if (empty($validated['guardian_id'])) {
                throw ValidationException::withMessages([
                    'guardian_id' => 'Please select a linked guardian to give consent for this student.',
                ]);
            }

            $guardian = $student->guardians()
                ->where('guardians.id', $validated['guardian_id'])
                ->first();

            if (!$guardian) {
                throw ValidationException::withMessages([
                    'guardian_id' => 'The selected guardian is not linked to this student.',
                ]);
            }

            $consentedByType = 'guardian';
            $consentedByUser = $guardian->user;
        }

        $consentService->recordDecision(
            $student,
            $validated,
            $consentedByType,
            $guardian,
            $consentedByUser,
            $request->user()
        );

        return redirect()
            ->route('manager.students.show', $student)
            ->with('success', 'Consent decision recorded successfully.');
    }

    public function withdrawConsent(
        Request $request,
        Student $student,
        StudentConsent $consent,
        StudentConsentService $consentService
    ) {
        // Ensure this consent belongs to the student in the URL.
        if ((int) $consent->student_id !== (int) $student->id) {
            abort(404);
        }
    
        $validated = $request->validate([
            'withdrawal_method' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::in([
                    'paper_form',
                    'in_person',
                ]),
            ],
            'withdrawal_notes' => [
                'required',
                'string',
                'max:5000',
            ],
            'withdrawal_evidence_reference' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);
    
        $consentService->withdrawConsent(
            $consent,
            $request->user(),
            $validated['withdrawal_method'],
            $validated['withdrawal_notes'],
            $validated['withdrawal_evidence_reference'] ?? null
        );
    
        return redirect()
            ->route('manager.students.show', $student)
            ->with('success', 'Consent withdrawal recorded successfully.');
    }


    
    public function createAccount(
        Request $request,
        Student $student,
        StudentAccountService $accountService
    ) {
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        // Create the student login account.
        $user = $accountService->createAccount(
            $student,
            $request->user(),
            $validated['email'] ?? null
        );

        // Reload the student and its newly linked user.
        $student->refresh();
        $student->load('user');

        // If an email address was supplied, send an activation email.
        if ($user->email) {

            $activationUrl = URL::temporarySignedRoute(
                'student.account-activation.show',
                now()->addMinutes(30),
                [
                    'student' => $student->id,
                    'method' => 'email',
                ]
            );

            Mail::to($user->email)->send(
                new StudentAccountActivationMail(
                    $student,
                    $activationUrl
                )
            );

            return redirect()
                ->route('manager.students.show', $student)
                ->with(
                    'success',
                    'Student account created. An activation email has been generated for the student.'
                );
        }

        // If there is no email address, retain in-person activation.
        return redirect()
            ->route('manager.students.account-setup', $student)
            ->with(
                'success',
                'Student account created. Complete the in-person password setup.'
            );
    }
    
    
    public function showAccountSetup(Student $student)
    {
        $student->load('user');

        if (!$student->user) {
            return redirect()
                ->route('manager.students.show', $student)
                ->with('error', 'This student does not have a login account yet.');
        }

        if ($student->account_status !== 'pending') {
            return redirect()
                ->route('manager.students.show', $student)
                ->with('error', 'Password setup is only available for pending accounts.');
        }

        $activationUrl = URL::temporarySignedRoute(
            'student.account-activation.show',
            now()->addMinutes(30),
            ['student' => $student->id]
        );

        return view('manager.students.account-setup', compact(
            'student',
            'activationUrl'
        ));
    }


    // public function completeAccountSetup(
    //     Request $request,
    //     Student $student,
    //     StudentConsentService $consentService
    // ) {
    //     $validated = $request->validate([
    //         'password' => ['required', 'string', 'min:8', 'confirmed'],
    //     ]);

    //     \Illuminate\Support\Facades\DB::transaction(function () use (
    //         $student,
    //         $validated,
    //         $consentService
    //     ) {
    //         $lockedStudent = Student::whereKey($student->id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         if (!$lockedStudent->user_id || !$lockedStudent->user) {
    //             throw ValidationException::withMessages([
    //                 'account' => 'This student does not have a login account.',
    //             ]);
    //         }

    //         if ($lockedStudent->account_status !== 'pending') {
    //             throw ValidationException::withMessages([
    //                 'account' => 'Only pending accounts can complete initial password setup.',
    //             ]);
    //         }

    //         if ($lockedStudent->status !== 'active') {
    //             throw ValidationException::withMessages([
    //                 'account' => 'Only active students can activate their login accounts.',
    //             ]);
    //         }

    //         // Check that the required student-account consent is still valid.
    //         $consentService->assertStudentAccountConsent($lockedStudent);

    //         $lockedStudent->user->update([
    //             'password' => Hash::make($validated['password']),
    //         ]);

    //         $lockedStudent->update([
    //             'account_status' => 'active',
    //         ]);
    //     });

    //     return redirect()
    //         ->route('manager.students.show', $student)
    //         ->with('success', 'Student login account activated successfully.');
    // }


    public function edit(Student $student)
    {
        return view('manager.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $student->update($validated);

        return redirect()
            ->route('manager.students.index')
            ->with('success', 'Student details updated successfully.');
    }

    public function reactivateAccount(
        Student $student,
        StudentAccountService $accountService
    ) {
        $accountService->reactivateAccount(
            $student,
            auth()->user()
        );

        return redirect()
            ->route('manager.students.show', $student)
            ->with('success', 'Student account reactivated successfully.');
    }

    public function suspendAccount(
        Request $request,
        Student $student,
        StudentAccountService $accountService
    ) {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:5000'],
        ]);
    
        $accountService->suspendAccount(
            $student,
            $validated['reason'],
            $request->user()
        );
    
        return redirect()
            ->route('manager.students.show', $student)
            ->with('success', 'Student account suspended successfully.');
    }
}
