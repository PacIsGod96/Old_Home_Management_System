@extends('layouts.header_footer')

@section('title', 'Home Page')

@section('content')
<div class="card hero-card">
    <span class="hero-tag">Senior Living &amp; Medical Management</span>
    <h1>Welcome to Old Home Care</h1>
    <p>
        Coordinating daily caregiver duties, staff rosters, doctor appointments, and family updates in one secure portal.
    </p>

    <div class="hero-actions">
        @if(!session()->has('user_id'))
            <a href="/login" class="btn">Login</a>
            <a href="/register" class="btn btn-secondary">Create Account</a>
        @else
            <a href="/roster" class="btn">View Daily Roster</a>
            <a href="/logout" class="btn btn-secondary">Logout</a>
        @endif
    </div>
</div>

<div class="feature-grid">
    <div class="card feature-card">
        <h3>Staff &amp; Rosters</h3>
        <p>Assign supervisors, doctors, and caregivers across patient groups with clear daily shift schedules.</p>
    </div>

    <div class="card feature-card">
        <h3>Daily Care &amp; Meds</h3>
        <p>Track morning, afternoon, and night medications alongside daily meal logs for every resident.</p>
    </div>

    <div class="card feature-card">
        <h3>Medical &amp; Family Portal</h3>
        <p>Manage doctor appointments, prescriptions, billing balances, and family access seamlessly.</p>
    </div>
</div>
@endsection