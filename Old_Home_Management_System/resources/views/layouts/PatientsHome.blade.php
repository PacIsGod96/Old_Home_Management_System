@extends('layouts.header_footer')

@section('title', 'Patient Home')

@section('content')
<div class="card">
    <h2>Patient Dashboard</h2>

    <p>Welcome, {{ session('name', 'Patient') }}</p>

    <p>View your personal information, appointments,
        and care information.</p>
</div>

<div style="display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;">

    <div class="card">
        <h3>Patient Information</h3>
        <p>View your personal and admission information.</p>

        <a href="/additional_patient_info" class="btn">
            View Information
        </a>
    </div>

    <div class="card">
        <h3>Appointments</h3>
        <p>View your upcoming doctor appointments.</p>

        <a href="/appointments" class="btn">
            View Appointments
        </a>
    </div>

    <div class="card">
        <h3>Assigned Doctor</h3>

        <p>{{ $doctor->name ?? 'No doctor assigned' }}</p>
    </div>

    <div class="card">
        <h3>Outstanding Balance</h3>

        <h2>${{ number_format($balance ?? 0, 2) }}</h2>

        <a href="/patient_balance" class="btn">
            View Balance
        </a>
    </div>
</div>

<div class="card">
    <h2>Upcoming Appointments</h2>

    <table style="width: 100%; text-align: left;">
        <thead>
            <tr>
                <th>Doctor Name</th>
                <th>Appointment Date</th>
                <th>Appointment Time</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($appointments ?? [] as $appointment)
                <tr>
                    <td>{{ $appointment->doctor_name }}</td>
                    <td>{{ $appointment->appointment_date }}</td>
                    <td>{{ $appointment->appointment_time }}</td>
                    <td>{{ $appointment->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No upcoming appointments.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection