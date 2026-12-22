<?php

namespace App\Services;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\StudentConsent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

class StudentConsentService
{
    /**
     * Validate a new consent decision against the approved configuration.
     */
    public function validateDecision(array $data): array
    {
        $consentTypes = array_keys(
            config('student_consents.types', [])
        );

        $statuses = array_keys(
            config('student_consents.statuses', [])
        );

        $methods = array_keys(
            config('student_consents.methods', [])
        );

        return Validator::make($data, [
            'consent_type' => [
                'required',
                'string',
                Rule::in($consentTypes),
            ],

            'status' => [
                'required',
                'string',
                Rule::in($statuses),
            ],

            'consent_version' => [
                'required',
                'string',
                'max:30',
            ],

            'method' => [
                'required',
                'string',
                Rule::in($methods),
            ],

            'evidence_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ])->validate();
    }

    /**
     * Record a new consent decision.
     */
    public function recordDecision(
        Student $student,
        array $data,
        string $consentedByType,
        ?Guardian $guardian = null,
        ?User $consentedByUser = null,
        ?User $recordedByUser = null
    ): StudentConsent {

        $validated = $this->validateDecision($data);

        if (!in_array($consentedByType, ['guardian', 'student'], true)) {
            throw ValidationException::withMessages([
                'consented_by_type' => 'The consent giver must be a guardian or student.',
            ]);
        }

        return DB::transaction(function () use (
            $student,
            $validated,
            $consentedByType,
            $guardian,
            $consentedByUser,
            $recordedByUser
        ) {

            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();
            
            // A date of birth is required to determine who may give consent.
            if (!$lockedStudent->date_of_birth) {
                throw ValidationException::withMessages([
                    'date_of_birth' => 'A date of birth is required before recording consent.',
                ]);
            }

            // Determine whether the student is legally an adult.
            $isAdult = Carbon::parse($lockedStudent->date_of_birth)->age >= 18;

            // Guardian consent must identify a linked guardian.
            if ($consentedByType === 'guardian') {
                if ($isAdult) {
                    throw ValidationException::withMessages([
                        'consented_by_type' => 'An adult student must give their own consent.',
                    ]);
                }

                if (!$guardian) {
                    throw ValidationException::withMessages([
                        'guardian' => 'A guardian must be identified for guardian consent.',
                    ]);
                }

                $guardianIsLinked = $lockedStudent->guardians()
                    ->where('guardians.id', $guardian->id)
                    ->exists();

                if (!$guardianIsLinked) {
                    throw ValidationException::withMessages([
                        'guardian' => 'This guardian is not linked to the selected student.',
                    ]);
                }

                if (
                    $consentedByUser &&
                    $guardian->user_id !== $consentedByUser->id
                ) {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'The user is not associated with the selected guardian.',
                    ]);
                }

                if ($consentedByUser && $consentedByUser->role?->name !== 'parent') {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'Only a parent account can give guardian consent.',
                    ]);
                }
            }

            // Student consent must not identify a guardian.
            if ($consentedByType === 'student') {
                if (!$isAdult) {
                    throw ValidationException::withMessages([
                        'consented_by_type' => 'A guardian must give consent for a student under 18.',
                    ]);
                }

                if ($guardian !== null) {
                    throw ValidationException::withMessages([
                        'guardian' => 'A guardian must not be recorded as the giver of student consent.',
                    ]);
                }

                if (
                    $consentedByUser &&
                    $lockedStudent->user_id !== $consentedByUser->id
                ) {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'The user is not associated with the selected student.',
                    ]);
                }

                if ($consentedByUser && $consentedByUser->role?->name !== 'student') {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'Only a student account can give student consent.',
                    ]);
                }

            }

            // Portal decisions must be made through the corresponding account.
            if ($validated['method'] === 'parent_portal') {
                if (
                    $consentedByType !== 'guardian' ||
                    !$guardian ||
                    !$consentedByUser
                ) {
                    throw ValidationException::withMessages([
                        'method' => 'Parent portal consent must be given by an authenticated guardian.',
                    ]);
                }
                if ($consentedByUser->role?->name !== 'parent') {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'Only a parent account can submit parent-portal consent.',
                    ]);
                }
            }

            if ($validated['method'] === 'student_portal') {
                if (
                    $consentedByType !== 'student' ||
                    !$consentedByUser
                ) {
                    throw ValidationException::withMessages([
                        'method' => 'Student portal consent must be given by the authenticated student.',
                    ]);
                }
                if ($consentedByUser->role?->name !== 'student') {
                    throw ValidationException::withMessages([
                        'consented_by_user_id' => 'Only a student account can submit student-portal consent.',
                    ]);
                }
            }

            // Offline decisions must be entered by an identified staff member.
            if (
                in_array($validated['method'], ['paper_form', 'in_person'], true)
                && !$recordedByUser
            ) {
                throw ValidationException::withMessages([
                    'recorded_by_user_id' => 'A staff member must be identified when recording offline consent.',
                ]);
            }

            if (
                in_array($validated['method'], ['paper_form', 'in_person'], true)
                && $recordedByUser->role?->name !== 'manager'
            ) {
                throw ValidationException::withMessages([
                    'recorded_by_user_id' => 'Only an authorised manager can record offline consent.',
                ]);
            }

            return StudentConsent::create([
                'student_id' => $lockedStudent->id,
                'guardian_id' => $guardian?->id,
                'consented_by_user_id' => $consentedByUser?->id,
                'consented_by_type' => $consentedByType,
                'recorded_by_user_id' => $recordedByUser?->id,
                'consent_type' => $validated['consent_type'],
                'status' => $validated['status'],
                'consent_version' => $validated['consent_version'],
                'decided_at' => now(),
                'withdrawn_at' => null,
                'method' => $validated['method'],
                'evidence_reference' => $validated['evidence_reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });
    }


    /**
     * Ensure the latest student-account consent is valid.
     */
    public function assertStudentAccountConsent(Student $student): StudentConsent
    {
        if (!$student->date_of_birth) {
            throw ValidationException::withMessages([
                'date_of_birth' => 'A date of birth is required before creating a student account.',
            ]);
        }

        $isAdult = Carbon::parse($student->date_of_birth)->age >= 18;

        // Retrieve the latest student-account consent decision.
        $consent = StudentConsent::with([
            'guardian',
            'consentedByUser.role',
            'recordedByUser.role',
        ])
            ->where('student_id', $student->id)
            ->where('consent_type', 'student_account')
            ->orderByDesc('decided_at')
            ->orderByDesc('id')
            ->first();

        if (
            !$consent ||
            $consent->status !== 'granted' ||
            $consent->withdrawn_at !== null
        ) {
            throw ValidationException::withMessages([
                'consent' => 'Valid student-account consent must be granted before creating this account.',
            ]);
        }

        // Verify guardian consent for students under 18.
        if (!$isAdult) {
            if (
                $consent->consented_by_type !== 'guardian' ||
                !$consent->guardian_id ||
                !$student->guardians()
                    ->where('guardians.id', $consent->guardian_id)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'consent' => 'Valid consent from a currently linked guardian is required.',
                ]);
            }

            $guardian = $consent->guardian;

            if ($consent->method === 'parent_portal') {
                if (
                    !$guardian ||
                    !$guardian->user_id ||
                    (int) $consent->consented_by_user_id !== (int) $guardian->user_id ||
                    $consent->consentedByUser?->role?->name !== 'parent'
                ) {
                    throw ValidationException::withMessages([
                        'consent' => 'The guardian portal consent could not be verified.',
                    ]);
                }
            } elseif (in_array($consent->method, ['paper_form', 'in_person'], true)) {
                if ($consent->recordedByUser?->role?->name !== 'manager') {
                    throw ValidationException::withMessages([
                        'consent' => 'Offline guardian consent must be recorded by a manager.',
                    ]);
                }

                if (
                    !$guardian ||
                    (
                        $consent->consented_by_user_id &&
                        (int) $consent->consented_by_user_id !== (int) $guardian->user_id
                    )
                ) {
                    throw ValidationException::withMessages([
                        'consent' => 'The recorded guardian identity does not match the linked guardian.',
                    ]);
                }
            } else {
                throw ValidationException::withMessages([
                    'consent' => 'The recorded guardian consent method is invalid.',
                ]);
            }
        }

        // Verify the student's own consent for adults.
        if ($isAdult) {
            if (
                $consent->consented_by_type !== 'student' ||
                $consent->guardian_id !== null
            ) {
                throw ValidationException::withMessages([
                    'consent' => 'The adult student must provide their own account consent.',
                ]);
            }

            if ($consent->method === 'student_portal') {
                if (
                    !$student->user_id ||
                    (int) $consent->consented_by_user_id !== (int) $student->user_id ||
                    $consent->consentedByUser?->role?->name !== 'student'
                ) {
                    throw ValidationException::withMessages([
                        'consent' => 'The student portal consent could not be verified.',
                    ]);
                }
            } elseif (in_array($consent->method, ['paper_form', 'in_person'], true)) {
                if ($consent->recordedByUser?->role?->name !== 'manager') {
                    throw ValidationException::withMessages([
                        'consent' => 'Offline student consent must be recorded by a manager.',
                    ]);
                }

                if (
                    $consent->consented_by_user_id &&
                    (int) $consent->consented_by_user_id !== (int) $student->user_id
                ) {
                    throw ValidationException::withMessages([
                        'consent' => 'The recorded student identity does not match the student account.',
                    ]);
                }
            } else {
                throw ValidationException::withMessages([
                    'consent' => 'The recorded student consent method is invalid.',
                ]);
            }
        }

        return $consent;
    }

    /**
     * Withdraw a previously granted consent.
     */
    
    public function withdrawConsent(
        StudentConsent $consent,
        User $actor,
        string $method,
        string $withdrawalNotes,
        ?string $withdrawalEvidenceReference = null
    ): StudentConsent {
        $validated = Validator::make([
            'method' => $method,
            'withdrawal_notes' => $withdrawalNotes,
            'withdrawal_evidence_reference' => $withdrawalEvidenceReference,
        ], [
            'method' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::in(
                    array_keys(config('student_consents.methods', []))
                ),
            ],
            'withdrawal_notes' => ['required', 'string', 'max:5000'],
            'withdrawal_evidence_reference' => ['nullable', 'string', 'max:255'],
        ])->validate();

        return DB::transaction(function () use ($consent, $actor, $validated) {

            $lockedConsent = StudentConsent::whereKey($consent->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedConsent->status !== 'granted') {
                throw ValidationException::withMessages([
                    'consent' => 'Only granted consent can be withdrawn.',
                ]);
            }

            if ($lockedConsent->withdrawn_at !== null) {
                throw ValidationException::withMessages([
                    'consent' => 'This consent has already been withdrawn.',
                ]);
            }

            $student = Student::whereKey($lockedConsent->student_id)
                ->lockForUpdate()
                ->firstOrFail();

            $role = $actor->role?->name;
            $method = $validated['method'];

            $allowed = false;

            // A parent may withdraw consent they personally gave
            // for a minor student linked to their guardian account.
            if ($role === 'parent' && $method === 'parent_portal') {
                $guardian = $actor->guardian;

                $allowed = $guardian !== null
                    && $lockedConsent->consented_by_type === 'guardian'
                    && (int) $lockedConsent->consented_by_user_id === (int) $actor->id
                    && (int) $lockedConsent->guardian_id === (int) $guardian->id
                    && $student->guardians()
                        ->where('guardians.id', $guardian->id)
                        ->exists();
            }

            // An adult student may withdraw their own consent.
            if ($role === 'student' && $method === 'student_portal') {
                $allowed = $lockedConsent->consented_by_type === 'student'
                    && (int) $lockedConsent->consented_by_user_id === (int) $actor->id
                    && (int) $student->user_id === (int) $actor->id
                    && $student->date_of_birth !== null
                    && \Illuminate\Support\Carbon::parse(
                        $student->date_of_birth
                    )->age >= 18;
            }

            // Managers may record an authorised offline withdrawal request.
            if (
                $role === 'manager'
                && in_array($method, ['paper_form', 'in_person'], true)
            ) {
                $allowed = true;
            }

            if (!$allowed) {
                throw ValidationException::withMessages([
                    'consent' => 'You are not authorised to withdraw this consent.',
                ]);
            }

            // Record the consent withdrawal.
            $lockedConsent->update([
                'withdrawn_at' => now(),
                'withdrawn_by_user_id' => $actor->id,
                'withdrawal_method' => $method,
                'withdrawal_evidence_reference' =>
                    $validated['withdrawal_evidence_reference'] ?? null,
                'withdrawal_notes' => $validated['withdrawal_notes'],
            ]);

            // Suspend the student account if student-account consent is withdrawn.
            if ($lockedConsent->consent_type === 'student_account') {

                $previousStatus = $student->account_status;

                if ($previousStatus !== 'suspended') {

                    $student->update([
                        'account_status' => 'suspended',
                    ]);

                    // Record the account-status change for audit purposes.
                    $student->accountHistories()->create([
                        'performed_by_user_id' => $actor->id,
                        'action' => 'suspended',
                        'previous_status' => $previousStatus,
                        'new_status' => 'suspended',
                        'reason' => 'Student-account consent withdrawn.',
                    ]);
                }
            }

            return $lockedConsent->fresh([
                'withdrawnByUser',
                'student',
                'guardian',
            ]);
        });
    }


}
