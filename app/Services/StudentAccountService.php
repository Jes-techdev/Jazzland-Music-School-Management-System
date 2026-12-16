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

            $lockedStudent->account_status = 'active';
            $lockedStudent->save();

            return $lockedStudent;
        });
    }

}
