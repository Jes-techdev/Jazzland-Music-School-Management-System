<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Manager\StudentController;
use App\Http\Controllers\Manager\ReportController;
use App\Http\Controllers\Manager\GuardianController;

use App\Http\Controllers\Manager\InstructorController;
use App\Http\Controllers\Manager\InstructorAvailabilityController;
use App\Http\Controllers\Instructor\InstructorDashboardController;

use App\Http\Controllers\Manager\CourseController;
use App\Http\Controllers\Manager\ProgrammeSessionController;
use App\Http\Controllers\Manager\ProgrammeEnrolmentController;
use App\Http\Controllers\Manager\AppointmentController;
use App\Http\Controllers\PublicBookingController;

use App\Http\Controllers\Parent\ParentPortalController;
use App\Http\Controllers\Parent\ParentProgrammeEnrolmentController;
use App\Http\Controllers\Parent\ParentAppointmentController;
use App\Http\Controllers\Parent\ParentNotificationController;

use App\Http\Controllers\Manager\ManagerNotificationController;

use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\MyLessonsController;
use App\Http\Controllers\Student\MyProgrammesController;
use App\Http\Controllers\Student\StudentNotificationController;
use App\Http\Controllers\Student\StudentProfileController;

use App\Http\Controllers\Student\StudentAccountActivationController;

use App\Http\Controllers\Auth\AdultStudentRegistrationController;

// Route::get('/', function(){
//     return view('welcome');
// });

// Adult student self-registration
Route::middleware('guest:web')->group(function () {
    Route::get(
        '/register/adult-student',
        [AdultStudentRegistrationController::class, 'create']
    )->name('adult-student.register');

    Route::post(
        '/register/adult-student',
        [AdultStudentRegistrationController::class, 'store']
    )->name('adult-student.register.store');
});

Route::get('/', [PublicBookingController::class, 'index'])
    ->name('public.home');

Route::get('/courses/{course}', [PublicBookingController::class, 'showCourse'])
    ->name('public.courses.show');

Route::get('/programmes/{programme}', [PublicBookingController::class, 'showProgramme'])
    ->name('public.programmes.show');

    
Route::get('/dashboard', function () {

    $role = auth()->user()->role?->name;

    return match ($role) {
        'manager' => redirect()->route('manager.dashboard'),
        'instructor' => redirect()->route('instructor.dashboard'),
        'parent' => redirect()->route('parent.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default => abort(403),
    };

})->middleware('auth')->name('dashboard');


Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Manager\ManagerDashboardController::class, 'index'])
            ->name('dashboard');

        
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/students', [ReportController::class, 'students'])
            ->name('reports.students');

        Route::get('/reports/appointments', [ReportController::class, 'appointments'])
            ->name('reports.appointments');

        Route::get('/reports/attendance', [ReportController::class, 'attendance'])
            ->name('reports.attendance');

        Route::get('/reports/instructors', [ReportController::class, 'instructors'])
            ->name('reports.instructors');

        Route::get('/reports/programmes', [ReportController::class, 'programmes'])
            ->name('reports.programmes');

        Route::resource('students', StudentController::class)
            ->except(['destroy']);

        Route::post('/students/{student}/consents', [StudentController::class, 'storeConsent'])
            ->name('students.consents.store');

        Route::post('/students/{student}/consents/{consent}/withdraw', [StudentController::class, 'withdrawConsent'])
            ->name('students.consents.withdraw');

        // Student account management
        Route::post('/students/{student}/create-account', [StudentController::class, 'createAccount'])
            ->name('students.create-account');

        Route::get('/students/{student}/account-setup', [StudentController::class, 'showAccountSetup'])
            ->name('students.account-setup');

        // Route::post('/students/{student}/account-setup', [StudentController::class, 'completeAccountSetup'])
        //     ->name('students.complete-account-setup');

        Route::post(
            '/students/{student}/reactivate-account',
            [StudentController::class, 'reactivateAccount']
        )->name('students.reactivate-account');

        Route::post(
            '/students/{student}/suspend-account',
            [StudentController::class, 'suspendAccount']
        )->name('students.suspend-account');

        Route::resource('guardians', GuardianController::class)
            ->except(['destroy']);

        Route::get('/guardians/{guardian}/students',
            [GuardianController::class, 'editStudents'])
            ->name('guardians.students.edit');

        Route::put('/guardians/{guardian}/students',
            [GuardianController::class, 'updateStudents'])
            ->name('guardians.students.update');

        Route::resource('instructors', InstructorController::class)
        ->except(['destroy']);

        Route::post(
            'instructors/{instructor}/create-account',
            [InstructorController::class, 'createAccount']
        )->name('instructors.create-account');

        Route::post(
            'instructors/{instructor}/send-password-setup',
            [InstructorController::class, 'sendPasswordSetup']
        )->name('instructors.send-password-setup');

        Route::get(
            'instructors/{instructor}/availability',
            [InstructorAvailabilityController::class, 'index']
        )->name('instructors.availability.index');
        
        Route::post(
            'instructors/{instructor}/availability',
            [InstructorAvailabilityController::class, 'store']
        )->name('instructors.availability.store');
        
        Route::delete(
            'instructors/{instructor}/availability/{availability}',
            [InstructorAvailabilityController::class, 'destroy']
        )->name('instructors.availability.destroy');

        Route::resource('courses', CourseController::class)
        ->except(['destroy']);

        Route::resource('programmes', \App\Http\Controllers\Manager\ProgrammeController::class)
        ->except('destroy');

        Route::patch('programmes/{programme}/status',
            [\App\Http\Controllers\Manager\ProgrammeController::class, 'updateStatus']
        )->name('programmes.status');

        Route::get(
            'programmes/{programme}/sessions/create',
            [ProgrammeSessionController::class, 'create']
        )->name('programmes.sessions.create');
        
        Route::post(
            'programmes/{programme}/sessions',
            [ProgrammeSessionController::class, 'store']
        )->name('programmes.sessions.store');

        Route::get(
            'programmes/{programme}/sessions/{session}/edit',
            [ProgrammeSessionController::class, 'edit']
        )->name('programmes.sessions.edit');
        
        Route::put(
            'programmes/{programme}/sessions/{session}',
            [ProgrammeSessionController::class, 'update']
        )->name('programmes.sessions.update');
        
        Route::patch(
            'programmes/{programme}/sessions/{session}/cancel',
            [ProgrammeSessionController::class, 'cancel']
        )->name('programmes.sessions.cancel');

        Route::get(
            'programmes/{programme}/enrolments',
            [ProgrammeEnrolmentController::class, 'index']
        )->name('programmes.enrolments.index');
        
        Route::get(
            'programmes/{programme}/enrolments/create',
            [ProgrammeEnrolmentController::class, 'create']
        )->name('programmes.enrolments.create');
        
        Route::post(
            'programmes/{programme}/enrolments',
            [ProgrammeEnrolmentController::class, 'store']
        )->name('programmes.enrolments.store');
        
        Route::patch(
            'programmes/{programme}/enrolments/{enrolment}/status',
            [ProgrammeEnrolmentController::class, 'updateStatus']
        )->name('programmes.enrolments.status');

        Route::get(
            'appointments/requests',
            [AppointmentController::class, 'requests']
        )->name('appointments.requests');
        
        Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

        Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
            ->name('appointments.cancel');

        Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
            ->name('appointments.status');

        // Manager Calendar
        Route::get(
            '/calendar',
            [\App\Http\Controllers\Manager\CalendarController::class, 'index']
        )->name('calendar');

        Route::get(
            '/calendar/events',
            [\App\Http\Controllers\Manager\CalendarController::class, 'events']
        )->name('calendar.events');

        // Manager Notifications
        Route::get('/notifications', [ManagerNotificationController::class, 'index'])
        ->name('notifications');

        Route::get('/notifications/{notificationId}/open', [ManagerNotificationController::class, 'open'])
        ->name('notifications.open');

        Route::post('/notifications/{notificationId}/read', [ManagerNotificationController::class, 'markAsRead'])
        ->name('notifications.read');

        Route::post('/notifications/read-all', [ManagerNotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

});



Route::middleware([
    'auth',
    'role:instructor',
    'instructor.active',
    'instructor.email.verified',
])->group(function () {

    Route::get(
        '/instructor/dashboard',
        [\App\Http\Controllers\Instructor\InstructorDashboardController::class, 'index']
    )->name('instructor.dashboard');

    Route::get(
        '/instructor/lessons',
        [\App\Http\Controllers\Instructor\InstructorDashboardController::class, 'lessons']
    )->name('instructor.lessons');

    Route::get(
        '/instructor/lessons/{appointmentId}',
        [\App\Http\Controllers\Instructor\InstructorDashboardController::class, 'showLesson']
    )->name('instructor.lessons.show');

    // Instructor Availability
    Route::get(
        '/instructor/availability',
        [\App\Http\Controllers\Instructor\InstructorAvailabilityController::class, 'index']
    )->name('instructor.availability');

    Route::post(
        '/instructor/availability',
        [\App\Http\Controllers\Instructor\InstructorAvailabilityController::class, 'store']
    )->name('instructor.availability.store');

    Route::delete(
        '/instructor/availability/{availability}',
        [\App\Http\Controllers\Instructor\InstructorAvailabilityController::class, 'destroy']
    )->name('instructor.availability.destroy');

    Route::get('/lessons/{appointmentId}/attendance', [
        InstructorDashboardController::class,
        'attendance'
    ])->name('instructor.lessons.attendance');
    
    Route::post('/lessons/{appointmentId}/attendance', [
        InstructorDashboardController::class,
        'saveAttendance'
    ])->name('instructor.lessons.attendance.save');

    Route::post('/lessons/{appointmentId}/complete', [
        InstructorDashboardController::class,
        'completeLesson'
    ])->name('instructor.lessons.complete');

    Route::get('/attendance-history', [
        InstructorDashboardController::class,
        'attendanceHistory'
    ])->name('instructor.attendance-history');

    Route::get('/calendar', [
        InstructorDashboardController::class,
        'calendar'
    ])->name('instructor.calendar');
    
    Route::get('/calendar/events', [
        InstructorDashboardController::class,
        'calendarEvents'
    ])->name('instructor.calendar.events');

    // Instructor Profile
    Route::get(
        '/instructor/profile',
        [\App\Http\Controllers\Instructor\InstructorProfileController::class, 'index']
    )->name('instructor.profile');

    Route::get(
        '/instructor/profile/edit',
        [\App\Http\Controllers\Instructor\InstructorProfileController::class, 'edit']
    )->name('instructor.profile.edit');

    Route::put(
        '/instructor/profile',
        [\App\Http\Controllers\Instructor\InstructorProfileController::class, 'update']
    )->name('instructor.profile.update');

    Route::put(
        '/instructor/profile/password',
        [\App\Http\Controllers\Instructor\InstructorProfileController::class, 'updatePassword']
    )->name('instructor.profile.password');

    Route::get('/instructor/notifications', [
        \App\Http\Controllers\Instructor\InstructorNotificationController::class,
        'index'
    ])->name('instructor.notifications');
    
    Route::post('/instructor/notifications/{notificationId}/read', [
        \App\Http\Controllers\Instructor\InstructorNotificationController::class,
        'markAsRead'
    ])->name('instructor.notifications.read');
    
    Route::post('/instructor/notifications/read-all', [
        \App\Http\Controllers\Instructor\InstructorNotificationController::class,
        'markAllAsRead'
    ])->name('instructor.notifications.read-all');


    Route::get('/instructor/notifications/{notificationId}/open', [
        \App\Http\Controllers\Instructor\InstructorNotificationController::class,
        'open'
    ])->name('instructor.notifications.open');


});



Route::middleware(['auth', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {

        Route::get('/dashboard', [ParentPortalController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/profile', [ParentPortalController::class, 'profile'])
            ->name('profile');

        Route::put('/profile', [ParentPortalController::class, 'updateProfile'])
            ->name('profile.update');

        Route::get('/students', [ParentPortalController::class, 'students'])
            ->name('students.index');

        Route::get('/students/create', [ParentPortalController::class, 'createStudent'])
            ->name('students.create');

        Route::post('/students', [ParentPortalController::class, 'storeStudent'])
            ->name('students.store');

        Route::get('/students/{student}/edit', [ParentPortalController::class, 'editStudent'])
            ->name('students.edit');

        Route::put('/students/{student}', [ParentPortalController::class, 'updateStudent'])
            ->name('students.update');

        Route::get('/students/{student}/consents', [ParentPortalController::class, 'studentConsents'])
            ->name('students.consents');

        Route::post('/students/{student}/consents', [ParentPortalController::class, 'storeStudentConsent'])
            ->name('students.consents.store');

        Route::post('/students/{student}/consents/{consent}/withdraw', [ParentPortalController::class, 'withdrawStudentConsent'])
            ->name('students.consents.withdraw');

        Route::post(
            '/students/{student}/create-account',
            [ParentPortalController::class, 'createStudentAccount']
        )->name('students.create-account');

        Route::get(
            '/students/{student}/account-setup',
            [ParentPortalController::class, 'showStudentAccountSetup']
        )->name('students.account-setup');
        
        Route::get('/programmes', [
            ParentProgrammeEnrolmentController::class, 'index'
        ])->name('programmes.index');
        
        Route::get('/programmes/{programme}/enrol', [
            ParentProgrammeEnrolmentController::class, 'create'
        ])->name('programmes.enrol');
        
        Route::post('/programmes/{programme}/enrol', [
            ParentProgrammeEnrolmentController::class, 'store'
        ])->name('programmes.enrol.store');

        Route::get('/appointments', [
            ParentAppointmentController::class, 'index'
        ])->name('appointments.index');
        
        Route::get('/appointments/create', [
            ParentAppointmentController::class, 'create'
        ])->name('appointments.create');
        
        Route::post('/appointments', [
            ParentAppointmentController::class, 'store'
        ])->name('appointments.store');

        Route::get('/appointments/{appointment}', [
            ParentAppointmentController::class, 'show'
        ])->name('appointments.show');
        
        Route::post('/appointments/{appointment}/cancel', [
            ParentAppointmentController::class, 'cancel'
        ])->name('appointments.cancel');

        Route::put('/profile/password', [ParentPortalController::class, 'updatePassword'])
            ->name('profile.password');

        
        Route::get('/notifications', [ParentNotificationController::class, 'index'])
        ->name('notifications');
        
        Route::get('/notifications/{notificationId}/open', [ParentNotificationController::class, 'open'])
            ->name('notifications.open');
        
        Route::post('/notifications/{notificationId}/read', [ParentNotificationController::class, 'markAsRead'])
            ->name('notifications.read');
        
        Route::post('/notifications/read-all', [ParentNotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');

        // Parent Calendar
        Route::get(
            '/calendar',
            [\App\Http\Controllers\Parent\ParentCalendarController::class, 'index']
        )->name('calendar');

        Route::get(
            '/calendar/events',
            [\App\Http\Controllers\Parent\ParentCalendarController::class, 'events']
        )->name('calendar.events');
});



Route::middleware([
    'auth',
    'role:student',
    'student.active',
])->group(function () {

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
        ->name('student.dashboard');

    Route::get('/student/lessons', [MyLessonsController::class, 'index'])
        ->name('student.lessons.index');
    
    Route::get('/student/lessons/{appointment}', [MyLessonsController::class, 'show'])
        ->name('student.lessons.show');

    // Student Appointment Requests
    Route::get(
        '/student/appointments',
        [\App\Http\Controllers\Student\StudentAppointmentController::class, 'index']
    )->name('student.appointments.index');

    Route::get(
        '/student/appointments/create',
        [\App\Http\Controllers\Student\StudentAppointmentController::class, 'create']
    )->name('student.appointments.create');

    Route::post(
        '/student/appointments',
        [\App\Http\Controllers\Student\StudentAppointmentController::class, 'store']
    )->name('student.appointments.store');

    Route::get(
        '/student/appointments/{appointment}',
        [\App\Http\Controllers\Student\StudentAppointmentController::class, 'show']
    )->name('student.appointments.show');

    Route::post(
        '/student/appointments/{appointment}/cancel',
        [\App\Http\Controllers\Student\StudentAppointmentController::class, 'cancel']
    )->name('student.appointments.cancel');

    Route::get('/student/programmes', [MyProgrammesController::class, 'index'])
        ->name('student.programmes.index');

    Route::get(
        '/student/programme-sessions/{session}',
        [MyProgrammesController::class, 'show']
    )->name('student.programme-sessions.show');

    Route::get('/student/notifications', [StudentNotificationController::class, 'index'])
        ->name('student.notifications');
    
    Route::post('/student/notifications/read-all', [StudentNotificationController::class, 'markAllAsRead'])
        ->name('student.notifications.read-all');
    
    Route::get('/student/notifications/{notificationId}/open', [StudentNotificationController::class, 'open'])
        ->name('student.notifications.open');
    
    Route::post('/student/notifications/{notificationId}/read', [StudentNotificationController::class, 'markAsRead'])
        ->name('student.notifications.read');

    Route::get('/student/profile', [StudentProfileController::class, 'index'])
        ->name('student.profile');

    Route::put('/student/profile/email', [StudentProfileController::class, 'updateEmail'])
        ->name('student.profile.email.update');

    Route::put('/student/profile/password', [StudentProfileController::class, 'updatePassword'])
        ->name('student.profile.password.update');

    // Student Calendar
    Route::get(
        '/student/calendar',
        [\App\Http\Controllers\Student\StudentCalendarController::class, 'index']
    )->name('student.calendar');

    Route::get(
        '/student/calendar/events',
        [\App\Http\Controllers\Student\StudentCalendarController::class, 'events']
    )->name('student.calendar.events');

});

// Student account activation (separate routes)
Route::get(
    '/student/activate/{student}',
    [StudentAccountActivationController::class, 'show']
)->middleware('signed')
    ->name('student.account-activation.show');

Route::post(
    '/student/activate/{student}',
    [StudentAccountActivationController::class, 'activate']
)->middleware('signed')
    ->name('student.account-activation.activate');
