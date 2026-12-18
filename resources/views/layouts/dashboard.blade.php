<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <title>@yield('title', 'Dashboard') | Jazzland Music School</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            background: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 15px 10px;
        }

        .sidebar-brand {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            padding: 10px 5px;
        }

        .sidebar-logo {
            display: block;
            width: 100%;
            max-width: 155px;
            height: auto;
            object-fit: contain;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            margin-bottom: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 22px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .sidebar-brand {
                padding: 5px 0 15px;
            }

            .sidebar-logo {
                width: 48px;
            }

            .sidebar .menu-text {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 12px 5px;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>


<aside class="sidebar">

    <div class="sidebar-brand">
        <img src="{{ asset('images/jazzland-logo.png') }}"
            alt="Jazzland Music School"
            class="sidebar-logo">
    </div>

    {{-- MANAGER NAVIGATION --}}
    @if(auth()->user()->role->name === 'manager')

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-grid"></i>
            <span class="menu-text"> Dashboard</span>
        </a>

        <hr class="border-secondary">

        <small class="text-secondary menu-text">MANAGEMENT</small>

        <a href="{{ route('manager.students.index') }}">
            <i class="bi bi-people"></i> Students
        </a>

        <a href="{{ route('manager.guardians.index') }}">
            <i class="bi bi-person-hearts"></i> Guardians
        </a>

        <a href="{{ route('manager.instructors.index') }}">
            <i class="bi bi-person-workspace"></i> Instructors
        </a>

        <a href="{{ route('manager.courses.index') }}">
            <i class="bi bi-music-note-list"></i> Courses
        </a>

        <a href="{{ route('manager.programmes.index') }}">
            <i class="bi bi-calendar-event"></i> Vacation Programmes
        </a>

        <a href="{{ route('manager.appointments.index') }}">
            <i class="bi bi-calendar-check"></i> Appointments
        </a>

        <a href="{{ route('manager.calendar') }}"
            class="{{ request()->routeIs('manager.calendar*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i>
            <span class="menu-text"> School Calendar</span>
        </a>

        <a href="{{ route('manager.reports.students') }}"
            class="{{ request()->routeIs('manager.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i>
            <span class="menu-text"> Reports</span>
        </a>

        <a href="{{ route('manager.appointments.requests') }}">
            <i class="bi bi-inbox"></i> Booking Requests
        </a>


        <a href="{{ route('manager.notifications') }}"
            class="{{ request()->routeIs('manager.notifications*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span class="menu-text"> Notifications</span>

            @php
                $unreadNotificationCount = auth()->user()
                    ->unreadNotifications()
                    ->count();
            @endphp

            @if($unreadNotificationCount > 0)
                <span class="badge bg-danger rounded-pill ms-auto">
                    {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                </span>
            @endif
        </a>


    {{-- INSTRUCTOR NAVIGATION --}}
    @elseif(auth()->user()->role->name === 'instructor')

        <a href="{{ route('instructor.dashboard') }}"
            class="{{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span class="menu-text"> Dashboard</span>
        </a>

        <hr class="border-secondary">

        <small class="text-secondary menu-text">TEACHING</small>

        <a href="{{ route('instructor.calendar') }}"
            class="{{ request()->routeIs('instructor.calendar*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i>
            <span class="menu-text"> My Calendar</span>
        </a>

        <a href="{{ route('instructor.lessons') }}"
            class="{{ request()->routeIs('instructor.lessons') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i>
            <span class="menu-text"> My Lessons</span>
        </a>

        <a href="{{ route('instructor.availability') }}"
            class="{{ request()->routeIs('instructor.availability*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span class="menu-text"> My Availability</span>
        </a>

        <a href="{{ route('instructor.attendance-history') }}"
            class="{{ request()->routeIs('instructor.attendance-history') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i>
            <span class="menu-text"> Attendance History</span>
        </a>

        <a href="{{ route('instructor.profile') }}"
            class="{{ request()->routeIs('instructor.profile*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span class="menu-text"> My Profile</span>
        </a>

        
        <a href="{{ route('instructor.notifications') }}"
            class="{{ request()->routeIs('instructor.notifications*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span class="menu-text"> Notifications</span>

            @php
                $unreadNotificationCount = auth()->user()
                    ->unreadNotifications()
                    ->count();
            @endphp

            @if($unreadNotificationCount > 0)
                <span class="badge bg-danger rounded-pill ms-auto">
                    {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                </span>
            @endif
        </a>
    

    
        {{-- STUDENT NAVIGATION --}}
        @elseif(auth()->user()->role->name === 'student')

            <a href="{{ route('student.dashboard') }}"
                class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text"> Dashboard</span>
            </a>

            <hr class="border-secondary">

            <small class="text-secondary menu-text">MY LEARNING</small>

            <a href="{{ route('student.lessons.index') }}"
                class="{{ request()->routeIs('student.lessons*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                <span class="menu-text"> My Lessons</span>
            </a>

            <a href="{{ route('student.appointments.index') }}"
                class="{{ request()->routeIs('student.appointments*') ? 'active' : '' }}">
                <i class="bi bi-calendar-plus"></i>
                <span class="menu-text"> My Lesson Requests</span>
            </a>

            <a href="{{ route('student.calendar') }}"
                class="{{ request()->routeIs('student.calendar*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i>
                <span class="menu-text"> My Calendar</span>
            </a>

            <a href="{{ route('student.programmes.index') }}"
                class="{{ request()->routeIs('student.programmes*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span class="menu-text"> My Programmes</span>
            </a>

            <hr class="border-secondary">

            <small class="text-secondary menu-text">MY ACCOUNT</small>

            <a href="{{ route('student.profile') }}"
                class="{{ request()->routeIs('student.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span class="menu-text"> My Profile</span>
            </a>

            <a href="{{ route('student.notifications') }}"
                class="{{ request()->routeIs('student.notifications*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span class="menu-text"> Notifications</span>

                @php
                    $unreadNotificationCount = auth()->user()
                        ->unreadNotifications()
                        ->count();
                @endphp

                @if($unreadNotificationCount > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </a>

            {{-- PARENT NAVIGATION --}}
            @elseif(auth()->user()->role->name === 'parent')

                <a href="{{ route('parent.dashboard') }}"
                    class="{{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span class="menu-text"> Dashboard</span>
                </a>

                <hr class="border-secondary">

                <small class="text-secondary menu-text">FAMILY</small>

                <a href="{{ route('parent.students.index') }}"
                    class="{{ request()->routeIs('parent.students*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span class="menu-text"> My Children</span>
                </a>

                <a href="{{ route('parent.appointments.index') }}"
                    class="{{ request()->routeIs('parent.appointments*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span class="menu-text"> Appointments</span>
                </a>

                <a href="{{ route('parent.calendar') }}"
                    class="{{ request()->routeIs('parent.calendar*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i>
                    <span class="menu-text"> Family Calendar</span>
                </a>

                <a href="{{ route('parent.programmes.index') }}"
                    class="{{ request()->routeIs('parent.programmes*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i>
                    <span class="menu-text"> My Programmes</span>
                </a>

                <a href="{{ route('parent.notifications') }}"
                    class="{{ request()->routeIs('parent.notifications*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span class="menu-text"> Notifications</span>
                </a>
                
        @endif



    <hr class="border-secondary">

    <a href="#" title="Coming soon">
        <i class="bi bi-gear"></i>
        <span class="menu-text"> Settings</span>
    </a>

</aside>



<main class="main-content">

    <header class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-0">@yield('page-heading', 'Dashboard')</h5>
            <small class="text-muted">Jazzland Music School Management System</small>
        </div>

        <div class="d-flex align-items-center gap-3">

            <div class="text-end d-none d-sm-block">
                <strong>{{ auth()->user()->name }}</strong>
                <br>
                <small class="text-muted text-capitalize">
                    {{ auth()->user()->role?->name }}
                </small>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </div>

    </header>

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
