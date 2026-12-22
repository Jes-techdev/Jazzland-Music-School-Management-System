<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class InstructorProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $instructor = $user->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $instructor->load('instruments');

        return view('instructor.profile.index', compact('instructor'));
    }

    public function edit()
    {
        $user = auth()->user();

        $instructor = $user->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        return view('instructor.profile.edit', compact('instructor'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $instructor = $user->instructor;

        if (!$instructor) {
            abort(403, 'No instructor profile is linked to this account.');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:3000'],
        ]);

        $validated['email'] = strtolower(trim($validated['email']));

        $emailChanged = $user->email !== $validated['email'];

        DB::transaction(function () use (
            $user,
            $instructor,
            $validated,
            $emailChanged
        ) {

            $instructor->update($validated);

            $user->name = trim(
                $validated['first_name'] . ' ' .
                $validated['last_name']
            );

            $user->email = $validated['email'];

            if ($emailChanged) {
                $user->email_verified_at = null;
                $user->email_verification_required = true;
            }

            $user->save();
        });

        // Send verification email after the database transaction succeeds.
        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()
            ->route('instructor.profile')
            ->with(
                'success',
                $emailChanged
                    ? 'Your profile has been updated. Please verify your new email address.'
                    : 'Your profile has been updated successfully.'
            );
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        $request->session()->regenerate();

        return back()->with(
            'password_success',
            'Your password has been changed successfully.'
        );
    }
}
