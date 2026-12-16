<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentProfileController extends Controller
{
    /**
     * Display the student's personal profile and account details.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $student = $user->student;

        if (!$student) {
            abort(403, 'No student profile is linked to your account.');
        }

        return view('student.profile.index', compact(
            'student',
            'user'
        ));
    }


    /**
     * Update the student's account email address.
     */
    public function updateEmail(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $newEmail = filled($validated['email'])
            ? strtolower(trim($validated['email']))
            : null;

        if ($user->email !== $newEmail) {
            $user->email = $newEmail;

            // A changed email address must be verified again.
            $user->email_verified_at = null;

            $user->save();
        }

        return redirect()
            ->route('student.profile')
            ->with('success', 'Your email address has been updated successfully.');
    }


    /**
     * Change the student's account password.
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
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

        // The User model's hashed cast hashes the new password.
        $user->password = $validated['password'];
        $user->save();

        // Regenerate the current session after the password change.
        $request->session()->regenerate();

        return redirect()
            ->route('student.profile')
            ->with('success', 'Your password has been changed successfully.');
    }


}
