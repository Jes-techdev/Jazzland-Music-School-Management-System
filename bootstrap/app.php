<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureInstructorEmailIsVerified;
use App\Http\Middleware\EnsureStudentAccountIsActive;
use App\Http\Middleware\EnsureInstructorAccountIsActive;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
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
