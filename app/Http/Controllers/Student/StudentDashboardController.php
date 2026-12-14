<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the student profile linked to the logged-in user.
        $student = $request->user()->student;
        if (!$student) {
            abort(403, 'No student profile is linked to your account.');
        }

        // Retrieve the student's upcoming appointments.
        $upcomingAppointments = $student->appointments()
            ->with(['course', 'instructors'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->take(5)
            ->get();

        // Retrieve the student's programme enrolments.
        $programmeEnrolments = $student->programmeEnrolments()
            ->with('programme')
            ->latest()
            ->take(5)
            ->get();

        // Count the student's confirmed appointments.
        $confirmedAppointmentsCount = $student->appointments()
            ->where('status', 'confirmed')
            ->count();

        // Count the student's confirmed programme enrolments.
        $confirmedProgrammesCount = $student->programmeEnrolments()
            ->where('status', 'confirmed')
            ->count();

        // Count the student's pending programme enrolments.
        $pendingProgrammesCount = $student->programmeEnrolments()
            ->where('status', 'pending')
            ->count();

        return view('dashboards.student', compact(
            'student',
            'upcomingAppointments',
            'programmeEnrolments',
            'confirmedAppointmentsCount',
            'confirmedProgrammesCount',
            'pendingProgrammesCount'
        ));
    }
}