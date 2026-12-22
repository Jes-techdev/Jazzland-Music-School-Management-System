<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param array<string, string> $input
     *
     * @throws ValidationException
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        $updates = [
            'password' => Hash::make($input['password']),
        ];

        // Successfully completing a password reset proves
        // access to the instructor's registered email address.
        if ($user->role?->name === 'instructor') {

            if ($user->email_verified_at === null) {
                $updates['email_verified_at'] = now();
            }
        
            $updates['email_verification_required'] = false;
        }

        $user->forceFill($updates)->save();
    }
}
