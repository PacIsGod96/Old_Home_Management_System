<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Old Home Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <nav class="navbar">
        <div class="nav-brand">Old Home Care</div>
        <div class="nav-links">
            @if(!session()->has('user_id'))

                <a href="/">Home</a>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @else
                
                <a href="/dashboard">Dashboard</a>

                @if(session('role') === 'Admin' || session('role') === 'Supervisor')
                    <a href="/admins_report">Admin's Report</a>
                    <a href="/registration_approval">Approvals</a>
                    <a href="/Roster">Roster</a>
                    <a href="/new_roster">New Roster</a>
                    <a href="/employees">Employees</a>
                    <a href="/patients">Patients</a>
                    <a href="/doctore_appointment">Doctor's Appointment</a>
                    <a href="/Additional_patient_info">Additional Patient Information</a>
                @endif

                @if(session('role') === 'Admin')
                    <a href="/payments">Payments</a>
                    <a href="/role_assignment">Access Level</a>
                @endif

                @if(session('role') === 'Doctor')
                    <a href="/doctors_home">Doctor's Home</a>
                    <a href="/appointments">Appointments</a>
                    <a href="/patients">Patients</a>
                @endif

                @if(session('role') === 'Caregiver')
                    <a href="/caregiverPage">Caregiver's Home</a>
                    <a href="/patients">Patients</a>
                    <a href="/Roster">Roster</a>
                @endif

                @if(session('role') === 'Patient')
                    <a href="PatientsHome">Patient's Home</a>
                @endif

                @if(session('role') === 'Family Memeber')
                    <a href="/familymember_home">Family Member's Home</a>
                @endif

                <a href="/logout" class="btn-outline">Logout</a>
            @endif
        </div>
    </nav>
</header>

    <main class="container">
        @yield('content')
    </main>

    <footer style="text-align: center; padding: 2rem; color: var(--text-muted); font-size: 0.85rem;">
        &copy; 2026 Old Home Management System
    </footer>
</body>
</html>