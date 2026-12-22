<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ProgrammeSession;
use Illuminate\Http\Request;

class MyProgrammesController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the student profile linked to the logged-in user.
        $student = $request->user()->student;

        if (!$student) {
            abort(403, 'No student profile is linked to your account.');
        }

        // Retrieve only this student's programme enrolments.
        $programmeEnrolments = $student->programmeEnrolments()
            ->with([
                'programme.sessions.course',
                'programme.sessions.instructor',
            ])
            ->orderByDesc('enrolled_at')
            ->get();

        // Separate confirmed enrolments.
        $confirmedEnrolments = $programmeEnrolments
            ->where('status', 'confirmed');

        // Separate pending enrolments.
        $pendingEnrolments = $programmeEnrolments
            ->where('status', 'pending');

        // Include other statuses, such as cancelled or completed.
        // Separate completed enrolments.
        $completedEnrolments = $programmeEnrolments
        ->where('status', 'completed');

        // Separate other enrolments, such as cancelled.
        $otherEnrolments = $programmeEnrolments
        ->whereNotIn('status', ['confirmed', 'pending', 'completed']);

        return view('student.programmes.index', compact(
            'student',
            'confirmedEnrolments',
            'pendingEnrolments',
            'completedEnrolments',
            'otherEnrolments'
        ));
    }

    
    public function show(Request $request, ProgrammeSession $session)
    {
    $student = $request->user()->student;

    if (!$student) {
        abort(403, 'No student profile is linked to your account.');
    }

    // Only allow access to sessions in programmes
    // where this student has a confirmed or completed enrolment.
    $session = ProgrammeSession::with([
        'programme',
        'course',
        'instructor',
    ])
        ->where('id', $session->id)
        ->whereHas('programme.enrolments', function ($query) use ($student) {
            $query->where('student_id', $student->id)
                ->whereIn('status', ['confirmed', 'completed']);
        })
        ->firstOrFail();

    return view('student.programmes.sessions.show', compact(
        'student',
        'session'
    ));
    }

}