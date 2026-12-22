<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstructorAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->instructor ||
            $user->instructor->status !== 'active') {

            abort(403, 'Your instructor account is inactive or unavailable. Please contact the manager.');
        }

        return $next($request);
    }
}
