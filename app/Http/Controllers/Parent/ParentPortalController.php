<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentConsent;
use App\Services\StudentAccountService;
use App\Services\StudentConsentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class ParentPortalController extends Controller
{
    private function guardian()
    {
        return auth()->user()->guardian()->firstOrFail();
    }

    public function dashboard()
    {
        $guardian = $this->guardian();

        $students = $guardian->students()
            ->orderBy('first_name')
            ->get();

        $totalChildren = $students->count();

        $activeChildren = $students
            ->where('status', 'active')
            ->count();

        $inactiveChildren = $students
            ->where('status', '!=', 'active')
            ->count();

        // Retrieve upcoming lessons for all children.
        $studentIds = $students->pluck('id');

        $upcomingLessons = \App\Models\Appointment::with([
                'course',
                'students',
                'instructors',
            ])
            ->whereHas('students', function ($query) use ($studentIds) {
                $query->whereIn('students.id', $studentIds);
            })
            ->where('start_at', '>=', now())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('start_at')
            ->take(5)
            ->get();

        return view('parent.dashboard', compact(
            'guardian',
            'students',
            'totalChildren',
            'activeChildren',
            'inactiveChildren',
            'upcomingLessons'
        ));
    }

    public function profile()
    {
        $guardian = $this->guardian();

        return view('parent.profile', compact('guardian'));
    }

    public function updateProfile(Request $request)
    {
        
        $guardian = $this->guardian();

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(auth()->id()),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($guardian, $data) {
            $guardian->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
            ]);

            $user = auth()->user();

            $emailChanged = $user->email !== $data['email'];

            $user->name = trim($data['first_name'] . ' ' . $data['last_name']);
            $user->email = $data['email'];

            if ($emailChanged) {
                $user->email_verified_at = null;
            }

            $user->save();
        });

        return back()->with('success', 'Your profile has been updated.');
    }

    public function students()
    {
        $students = $this->guardian()
            ->students()
            ->with(['user', 'consents'])
            ->orderBy('first_name')
            ->paginate(15);

        return view('parent.students.index', compact('students'));
    }

    public function createStudentAccount(
        Request $request,
        Student $student,
        StudentAccountService $accountService
    ) {
        $guardian = $this->guardian();
    
        // Ensure the student belongs to the authenticated parent.
        abort_unless(
            $guardian->students()
                ->where('students.id', $student->id)
                ->exists(),
            404
        );
    
        // Only minors can use the parent-assisted account process.
        abort_unless(
            $student->date_of_birth &&
            \Carbon\Carbon::parse($student->date_of_birth)->age < 18,
            403,
            'Parent-assisted account creation is only available for minor students.'
        );
    
        // Validate the optional student's own email address.
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
        ]);
    
        // Retrieve the latest student-account consent.
        $latestConsent = $student->consents()
        ->where('consent_type', 'student_account')
        ->orderByDesc('decided_at')
        ->orderByDesc('id')
        ->first();

        // Require valid consent from this particular parent.
        abort_unless(
            $latestConsent &&
            $latestConsent->status === 'granted' &&
            !$latestConsent->withdrawn_at &&
            (int) $latestConsent->guardian_id === (int) $guardian->id,
            403,
            'Valid student-account consent from this parent is required.'
        );
    
        // Create the account using the shared account service.
        $user = $accountService->createAccount(
            $student,
            $request->user(),
            $validated['email'] ?? null
        );
    
        return redirect()
            ->route('parent.students.index')
            ->with(
                'success',
                'Student login account created successfully. The student must now complete their password setup.'
            );
    }

    public function showStudentAccountSetup(
        Student $student,
        StudentConsentService $consentService
    ) {
        $guardian = $this->guardian();
    
        // Ensure the student belongs to the authenticated parent.
        abort_unless(
            $guardian->students()
                ->where('students.id', $student->id)
                ->exists(),
            404
        );
    
        // Parent-assisted setup is only for minors.
        abort_unless(
            $student->date_of_birth &&
            \Carbon\Carbon::parse($student->date_of_birth)->age < 18,
            403
        );
    
        $student->load('user');
    
        // Only existing pending accounts can complete setup.
        abort_unless(
            $student->user &&
            $student->status === 'active' &&
            $student->account_status === 'pending',
            403,
            'This student account is not awaiting password setup.'
        );
    
        // Confirm that the latest consent belongs to this parent.
        $latestConsent = $student->consents()
            ->where('consent_type', 'student_account')
            ->orderByDesc('decided_at')
            ->orderByDesc('id')
            ->first();
    
        abort_unless(
            $latestConsent &&
            $latestConsent->status === 'granted' &&
            !$latestConsent->withdrawn_at &&
            (int) $latestConsent->guardian_id === (int) $guardian->id,
            403,
            'Valid student-account consent from this parent is required.'
        );
    
        // Recheck consent using the central consent service.
        $consentService->assertStudentAccountConsent($student);
    
        // Generate a temporary signed link for in-person password setup.
        $activationUrl = URL::temporarySignedRoute(
            'student.account-activation.show',
            now()->addMinutes(30),
            [
                'student' => $student->id,
                'method' => 'in_person',
            ]
        );
    
        // Open the student-facing password setup page.
        return redirect()->to($activationUrl);
    }
    
    public function studentConsents(Student $student)
    {
        $guardian = $this->guardian();

        // Ensure this student belongs to the authenticated parent.
        abort_unless(
            $guardian->students()
                ->where('students.id', $student->id)
                ->exists(),
            404
        );

        $consents = $student->consents()
            ->with([
                'guardian',
                'consentedByUser',
                'recordedByUser',
                'withdrawnByUser',
            ])
            ->orderByDesc('decided_at')
            ->get();

        return view('parent.students.consents', compact(
            'student',
            'consents'
        ));
    }

    public function withdrawStudentConsent(
        Request $request,
        Student $student,
        StudentConsent $consent,
        StudentConsentService $consentService
    ) {
        $guardian = $this->guardian();
    
        // Confirm that the student belongs to this parent.
        abort_unless(
            $guardian->students()
                ->where('students.id', $student->id)
                ->exists(),
            404
        );
    
        // Confirm that this consent belongs to the selected student.
        abort_unless(
            $consent->student_id === $student->id,
            404
        );
    
        $data = $request->validate([
            'withdrawal_method' => [
                'required',
                Rule::in(['parent_portal']),
            ],
            'withdrawal_notes' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);
    
        $consentService->withdrawConsent(
            $consent,
            $request->user(),
            $data['withdrawal_method'],
            $data['withdrawal_notes']
        );
    
        return redirect()
            ->route('parent.students.consents', $student)
            ->with('success', 'Consent withdrawn successfully.');
    }

    public function storeStudentConsent(
        Request $request,
        Student $student,
        StudentConsentService $consentService
    ) {
        $guardian = $this->guardian();
    
        // Confirm that this student belongs to the authenticated parent.
        abort_unless(
            $guardian->students()
                ->where('students.id', $student->id)
                ->exists(),
            404
        );
    
        // Validate the decision submitted by the parent.
        $data = $request->validate([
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
    
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    
        // Record the decision through the existing consent service.
        $consentService->recordDecision(
            $student,
            [
                'consent_type' => $data['consent_type'],
                'status' => $data['status'],
                'consent_version' => '1.0',
                'method' => 'parent_portal',
                'notes' => $data['notes'] ?? null,
            ],
            'guardian',
            $guardian,
            $request->user(),
            null
        );
    
        return redirect()
            ->route('parent.students.consents', $student)
            ->with('success', 'Your consent decision has been recorded successfully.');
    }

    public function createStudent()
    {
        return view('parent.students.create');
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'relationship_type' => [
                'required',
                'in:mother,father,guardian,grandparent,other',
            ],
        ]);

        DB::transaction(function () use ($data) {
            $student = Student::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'status' => 'active',
            ]);

            $this->guardian()->students()->attach($student->id, [
                'relationship_type' => $data['relationship_type'],
                'is_primary' => true,
            ]);
        });

        return redirect()
            ->route('parent.students.index')
            ->with('success', 'Child registered successfully.');
    }

    public function editStudent(Student $student)
    {
        $guardian = $this->guardian();

        abort_unless(
            $guardian->students()->where('students.id', $student->id)->exists(),
            404
        );

        $relationship = $guardian->students()
            ->where('students.id', $student->id)
            ->first()
            ->pivot
            ->relationship_type;

        return view('parent.students.edit', compact(
            'student',
            'relationship'
        ));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $guardian = $this->guardian();

        abort_unless(
            $guardian->students()->where('students.id', $student->id)->exists(),
            404
        );

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'relationship_type' => [
                'required',
                'in:mother,father,guardian,grandparent,other',
            ],
        ]);

        DB::transaction(function () use ($student, $guardian, $data) {
            $student->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
            ]);

            $guardian->students()->updateExistingPivot($student->id, [
                'relationship_type' => $data['relationship_type'],
            ]);
        });

        return redirect()
            ->route('parent.students.index')
            ->with('success', 'Child information updated successfully.');
    }

    
    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();

        // The User model's hashed cast hashes the new password.
        $user->password = $data['password'];
        $user->save();

        // Regenerate the current session after the password change.
        $request->session()->regenerate();

        return back()->with(
            'password_success',
            'Your password has been changed successfully.'
        );
    }

}
