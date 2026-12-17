<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentAccountService
{
    /**
     * Create and link a login account to an existing student.
     *
     * The email address is optional.
     */
    public function createAccount(
        Student $student,
        ?string $email = null
    ): User {

        return DB::transaction(function () use ($student, $email) {

            // Lock the student record to prevent duplicate account creation.
            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Check whether the student already has an account.
            if ($lockedStudent->user_id !== null) {
                throw ValidationException::withMessages([
                    'student' => 'This student already has a login account.',
                ]);
            }

            // Only active students can receive login accounts.
            if ($lockedStudent->status !== 'active') {
                throw ValidationException::withMessages([
                    'student' => 'Only active students can have login accounts.',
                ]);
            }

            // A date of birth is required for age-related account safeguards.
            if (!$lockedStudent->date_of_birth) {
                throw ValidationException::withMessages([
                    'date_of_birth' => 'A date of birth is required before creating a student account.',
                ]);
            }

            // Verify that valid student-account consent exists.
            app(StudentConsentService::class)
                ->assertStudentAccountConsent($lockedStudent);

            // Generate the permanent JMS username from the student ID.
            $username = 'JMS-' . str_pad(
                (string) $lockedStudent->id,
                5,
                '0',
                STR_PAD_LEFT
            );

            // Check that the generated username does not conflict
            // with another user's username or email address.
            $usernameExists = User::where('username', $username)
                ->orWhere('email', $username)
                ->exists();

            if ($usernameExists) {
                throw ValidationException::withMessages([
                    'username' => 'The generated student username is already in use.',
                ]);
            }

            // Normalise the optional email address.
            $email = $email !== null && trim($email) !== ''
                ? Str::lower(trim($email))
                : null;

            // Prevent an email address from conflicting with
            // another user's email or username.
            if ($email !== null) {

                $emailExists = User::where('email', $email)
                    ->orWhere('username', $email)
                    ->exists();

                if ($emailExists) {
                    throw ValidationException::withMessages([
                        'email' => 'This email address is already associated with another account or username.',
                    ]);
                }
            }

            // Retrieve the student role.
            $studentRole = Role::where('name', 'student')->firstOrFail();

            // Create the student login account.
            $user = User::create([
                'name' => trim(
                    $lockedStudent->first_name . ' ' .
                    $lockedStudent->last_name
                ),
                'username' => $username,
                'email' => $email,
                'password' => Str::random(64),
                'role_id' => $studentRole->id,
            ]);

            // Link the new account to the existing student record.
            $lockedStudent->user()->associate($user);

            $lockedStudent->account_status = 'pending';

            $lockedStudent->save();

            return $user;
        });
    }


    /**
     * Register an adult student and create their login account.
     *
     * The student chooses their own password and must verify
     * their email before the account can become active.
     */
    public function registerAdultStudent(array $data): Student
    {
        return DB::transaction(function () use ($data) {

            // Verify the date of birth independently on the server.
            if (
                !$data['date_of_birth'] ||
                \Illuminate\Support\Carbon::parse($data['date_of_birth'])->age < 18
            ) {
                throw ValidationException::withMessages([
                    'date_of_birth' => 'Only adults aged 18 or above can register through this form.',
                ]);
            }

            // Normalise the email address.
            $email = Str::lower(trim($data['email']));

            // Prevent email conflicts with existing usernames or emails.
            if (
                User::where('email', $email)
                    ->orWhere('username', $email)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'email' => 'This email address is already associated with another account.',
                ]);
            }

            // Retrieve the student role.
            $studentRole = Role::where('name', 'student')->firstOrFail();

            // Create the student record first so its ID can generate
            // the permanent JMS username.
            $student = Student::create([
                'first_name' => trim($data['first_name']),
                'last_name' => trim($data['last_name']),
                'date_of_birth' => $data['date_of_birth'],
                'status' => 'active',
                'account_status' => 'pending',
            ]);

            // Generate the permanent student username.
            $username = 'JMS-' . str_pad(
                (string) $student->id,
                5,
                '0',
                STR_PAD_LEFT
            );

            // Ensure the generated username is not already in use.
            if (
                User::where('username', $username)
                    ->orWhere('email', $username)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'username' => 'The generated student username is already in use.',
                ]);
            }

            // Create the student login account.
            $user = User::create([
                'name' => trim(
                    $data['first_name'] . ' ' . $data['last_name']
                ),
                'username' => $username,
                'email' => $email,
                'password' => $data['password'],
                'role_id' => $studentRole->id,
            ]);

            // Link the login account to the student.
            $student->user()->associate($user);
            $student->save();

            // Record the adult student's electronic consent.
            app(StudentConsentService::class)->recordDecision(
                $student,
                [
                    'consent_type' => 'student_account',
                    'status' => 'granted',
                    'consent_version' => '1.0',
                    'method' => 'student_portal',
                    'evidence_reference' => null,
                    'notes' => 'Adult student self-registration. 18+ declaration accepted.',
                ],
                'student',
                null,
                $user,
                null
            );

            return $student->fresh('user');
        });
    }



    
    public function suspendAccount(
        Student $student,
        string $reason,
        User $performedBy
    ): Student {
        return DB::transaction(function () use (
            $student,
            $reason,
            $performedBy
        ) {

            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedStudent->user_id || !$lockedStudent->user) {
                throw ValidationException::withMessages([
                    'student' => 'This student does not have a login account.',
                ]);
            }

            if ($lockedStudent->account_status !== 'active') {
                throw ValidationException::withMessages([
                    'student' => 'Only active student accounts can be suspended.',
                ]);
            }

            if ($lockedStudent->status !== 'active') {
                throw ValidationException::withMessages([
                    'student' => 'Only active students can have their accounts suspended.',
                ]);
            }

            $previousStatus = $lockedStudent->account_status;

            $lockedStudent->account_status = 'suspended';
            $lockedStudent->save();

            $lockedStudent->accountHistories()->create([
                'performed_by_user_id' => $performedBy->id,
                'action' => 'suspended',
                'previous_status' => $previousStatus,
                'new_status' => 'suspended',
                'reason' => $reason,
            ]);

            return $lockedStudent;
        });
    }



    /**
     * Reactivate an existing student login account.
     */
    public function reactivateAccount(Student $student): Student
    {
        return DB::transaction(function () use ($student) {

            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedStudent->user_id) {
                throw ValidationException::withMessages([
                    'student' => 'This student does not have a login account.',
                ]);
            }

            if (!$lockedStudent->user) {
                throw ValidationException::withMessages([
                    'student' => 'The linked student login account could not be found.',
                ]);
            }

            if ($lockedStudent->status !== 'active') {
                throw ValidationException::withMessages([
                    'student' => 'Only active students can have their accounts reactivated.',
                ]);
            }

            if ($lockedStudent->account_status !== 'suspended') {
                throw ValidationException::withMessages([
                    'student' => 'Only suspended student accounts can be reactivated.',
                ]);
            }

            // Recheck the latest student-account consent.
            app(StudentConsentService::class)
                ->assertStudentAccountConsent($lockedStudent);

            $previousStatus = $lockedStudent->account_status;

            $lockedStudent->account_status = 'active';
            $lockedStudent->save();
            
            $lockedStudent->accountHistories()->create([
                'performed_by_user_id' => auth()->id(),
                'action' => 'reactivated',
                'previous_status' => $previousStatus,
                'new_status' => 'active',
                'reason' => 'Student account reactivated by manager.',
            ]);
            
            return $lockedStudent;
        });
    }

}
