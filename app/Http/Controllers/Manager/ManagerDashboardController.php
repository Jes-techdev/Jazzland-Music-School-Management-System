<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Instructor;
use App\Models\Programme;
use App\Models\ProgrammeEnrolment;
use App\Models\Student;
use Illuminate\Support\Carbon;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Student statistics
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $pendingStudentAccounts = Student::where('account_status', 'pending')->count();

        // Instructor statistics
        $totalInstructors = Instructor::count();
        $activeInstructors = Instructor::where('status', 'active')->count();
        $inactiveInstructors = Instructor::where('status', 'inactive')->count();

        // Appointment statistics
        $totalAppointments = Appointment::count();

        $todayAppointments = Appointment::whereDate('start_at', $today)
            ->whereIn('status', ['confirmed', 'completed'])
            ->count();

        $upcomingAppointmentsCount = Appointment::where('start_at', '>', now())
            ->where('status', 'confirmed')
            ->count();

        $pendingAppointmentRequests = Appointment::where('status', 'pending')
            ->count();

        // Programme statistics
        $publishedProgrammes = Programme::where('status', 'published')->count();

        $confirmedEnrolments = ProgrammeEnrolment::where('status', 'confirmed')
            ->count();

        // Upcoming appointments
        $upcomingAppointments = Appointment::with([
                'course',
                'students',
                'instructors',
            ])
            ->where('start_at', '>', now())
            ->where('status', 'confirmed')
            ->orderBy('start_at')
            ->limit(6)
            ->get();

        // Recent appointment requests
        $recentRequests = Appointment::with([
                'course',
                'students',
                'requester',
            ])
            ->where('status', 'pending')
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboards.manager', compact(
            'totalStudents',
            'activeStudents',
            'pendingStudentAccounts',
            'totalInstructors',
            'activeInstructors',
            'inactiveInstructors',
            'totalAppointments',
            'todayAppointments',
            'upcomingAppointmentsCount',
            'pendingAppointmentRequests',
            'publishedProgrammes',
            'confirmedEnrolments',
            'upcomingAppointments',
            'recentRequests'
        ));
    }
}
