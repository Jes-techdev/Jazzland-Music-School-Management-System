<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureInstructorEmailIsVerified;
use App\Http\Middleware\EnsureStudentAccountIsActive;
use App\Http\Middleware\EnsureInstructorAccountIsActive;
use Illuminate\Http\Request;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Trust Railway's reverse proxy headers.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                    Request::HEADER_X_FORWARDED_HOST |
                    Request::HEADER_X_FORWARDED_PORT |
                    Request::HEADER_X_FORWARDED_PROTO
        );
    
        // Existing middleware aliases.
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'student.active' => EnsureStudentAccountIsActive::class,
            'instructor.active' => EnsureInstructorAccountIsActive::class,
            'instructor.email.verified' => EnsureInstructorEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
