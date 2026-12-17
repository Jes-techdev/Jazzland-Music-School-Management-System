<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function students(Request $request)
    {
        // Validate the report filters.
        $filters = $request->validate([
            'status' => ['nullable', 'in:active,inactive'],
            'account_status' => ['nullable', 'in:pending,active,suspended'],
        ]);

        // Build the student register query.
        $studentsQuery = Student::with('guardians');

        if (!empty($filters['status'])) {
            $studentsQuery->where('status', $filters['status']);
        }

        if (!empty($filters['account_status'])) {
            $studentsQuery->where('account_status', $filters['account_status']);
        }

        $students = $studentsQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Calculate overall student statistics.
        $stats = [
            'total' => Student::count(),

            'active' => Student::where('status', 'active')->count(),

            'inactive' => Student::where('status', 'inactive')->count(),

            'pending_accounts' => Student::where('account_status', 'pending')->count(),

            'active_accounts' => Student::where('account_status', 'active')->count(),

            'suspended_accounts' => Student::where('account_status', 'suspended')->count(),
        ];

        return view('manager.reports.students', compact('students', 'stats'));
    }
}
