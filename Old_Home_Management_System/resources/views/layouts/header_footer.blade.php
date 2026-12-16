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
        <a href="/" class="nav-brand">Old Home Care</a>

        
        <button type="button" class="menu-btn" onclick="document.getElementById('navDrawer').classList.toggle('open')">
            &#9776;
        </button>

        
        <div class="nav-drawer" id="navDrawer">
            <button type="button" class="close-btn" onclick="document.getElementById('navDrawer').classList.remove('open')">
                &times;
            </button>

            @if(!session()->has('user_id'))
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="/login" class="{{ request()->is('login') ? 'active' : '' }}">Login</a>
                <a href="/register" class="{{ request()->is('register') ? 'active' : '' }}">Register</a>
            @else
                <span class="user-badge">{{ session('role') }}</span>
                <a href="/roster" class="{{ request()->is('roster') ? 'active' : '' }}">Roster</a>

                @if(in_array(session('role'), ['Admin', 'Supervisor']))
                    <a href="/registration_approval" class="{{ request()->is('registration_approval') ? 'active' : '' }}">Approvals</a>
                    <a href="/additional_patient_info" class="{{ request()->is('additional_patient_info') ? 'active' : '' }}">Patient Info</a>
                    <a href="/new_roster" class="{{ request()->is('new_roster') ? 'active' : '' }}">New Roster</a>
                    <a href="/doctors_appointment" class="{{ request()->is('doctors_appointment') ? 'active' : '' }}">Appointments</a>
                    <a href="/employees" class="{{ request()->is('employees') ? 'active' : '' }}">Employees</a>
                    <a href="/patients" class="{{ request()->is('patients') ? 'active' : '' }}">Patients</a>
                    <a href="/admins_report" class="{{ request()->is('admins_report') ? 'active' : '' }}">Report</a>
                @endif

                @if(session('role') === 'Admin')
                    <a href="/role_assignment" class="{{ request()->is('role_assignment') ? 'active' : '' }}">Roles</a>
                    <a href="/payment" class="{{ request()->is('payment') ? 'active' : '' }}">Payments</a>
                @endif

                @if(session('role') === 'Doctor')
                    <a href="/doctors_home" class="{{ request()->is('doctors_home') ? 'active' : '' }}">My Appointments</a>
                    <a href="/patients" class="{{ request()->is('patients') ? 'active' : '' }}">Patients</a>
                @endif

                @if(session('role') === 'Caregiver')
                    <a href="/caregiver" class="{{ request()->is('caregiver') ? 'active' : '' }}">Daily Duty</a>
                    <a href="/patients" class="{{ request()->is('patients') ? 'active' : '' }}">Patients</a>
                @endif

                @if(session('role') === 'Patient')
                    <a href="/PatientsHome" class="{{ request()->is('PatientsHome') ? 'active' : '' }}">My Home</a>
                @endif

                @if(session('role') === 'Family Member')
                    <a href="/familymember_home" class="{{ request()->is('familymember_home') ? 'active' : '' }}">Family Portal</a>
                @endif
                <a href="/" class="{{ request()->is('home') ? 'active' : '' }}">Home</a>
                <a href="/logout" class="btn-outline">Logout</a>
            @endif
        </div>
    </nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="site-footer">
    <span>Old Home Care &mdash; Senior Living &amp; Medical Management</span>
    <span>&copy; 2026 Old Home Management System</span>
</footer>
</body>
</html>