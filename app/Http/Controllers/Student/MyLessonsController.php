<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class MyLessonsController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the student profile linked to the logged-in user.
        $student = $request->user()->student;

        if (!$student) {
            abort(403, 'No student profile is linked to your account.');
        }

        $now = now();

        // Retrieve upcoming confirmed lessons.
        $upcomingLessons = $student->appointments()
            ->with(['course', 'instructors'])
            ->where('status', 'confirmed')
            ->where('start_at', '>=', $now)
            ->orderBy('start_at')
            ->get();

        // Retrieve future lessons awaiting confirmation.
        $pendingLessons = $student->appointments()
            ->with(['course', 'instructors'])
            ->where('status', 'pending')
            ->where('start_at', '>=', $now)
            ->orderBy('start_at')
            ->get();

        // Retrieve past lessons, excluding cancelled appointments.
        $pastLessons = $student->appointments()
            ->with(['course', 'instructors'])
            ->where('end_at', '<', $now)
            ->whereIn('status', ['confirmed', 'completed', 'no_show'])
            ->orderByDesc('start_at')
            ->get();

        return view('student.lessons.index', compact(
            'student',
            'upcomingLessons',
            'pendingLessons',
            'pastLessons'
        ));
    }

    public function show(Request $request, Appointment $appointment)
    {
        $student = $request->user()->student;

        if (!$student) {
            abort(403, 'No student profile is linked to your account.');
        }

        // Ensure this appointment belongs to the authenticated student.
        $appointment = $student->appointments()
            ->with(['course', 'instructors'])
            ->where('appointments.id', $appointment->id)
            ->firstOrFail();

        return view('student.lessons.show', compact('student', 'appointment'));
    }
}