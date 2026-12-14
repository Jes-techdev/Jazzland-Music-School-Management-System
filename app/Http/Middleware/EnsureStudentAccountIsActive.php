<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentAccountIsActive
{
    /**
     * Ensure the student has an active student profile
     * and an active portal account.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Find the student record linked to this user.
        $student = $user?->student;

        // Reject access if the student record is missing,
        // the student is inactive, or the portal account is inactive.
        if (
            !$student ||
            $student->status !== 'active' ||
            $student->account_status !== 'active'
        ) {
            // Log the user out.
            Auth::logout();

            // Invalidate the current session for security.
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Your student portal account is inactive or suspended. Please contact the school.',
                ]);
        }

        return $next($request);
    }
}
