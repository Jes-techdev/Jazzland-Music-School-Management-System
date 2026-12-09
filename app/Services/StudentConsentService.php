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

            // Guardian consent must identify a linked guardian.
            if ($consentedByType === 'guardian') {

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
            }

            // Student consent must not identify a guardian.
            if ($consentedByType === 'student') {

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
     * Withdraw a previously granted consent.
     */
    public function withdrawConsent(
        StudentConsent $consent
    ): StudentConsent {

        return DB::transaction(function () use ($consent) {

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

            $lockedConsent->update([
                'withdrawn_at' => now(),
            ]);

            return $lockedConsent->fresh();
        });
    }
}
