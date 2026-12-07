@extends('layouts.header_footer')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="card">
    <h2>Doctor Dashboard</h2>

    <p>Welcome, Dr. {{ session('name', 'Doctor') }}</p>

    <p>
        Manage your assigned patients, appointments,
        and patient information.
    </p>
</div>

<div style="display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;">

    <div class="card">
        <h3>Assigned Patients</h3>
        <h2>{{ $patientCount ?? '—' }}</h2>

        <a href="/patients_of_doctor" class="btn">
            View My Patients
        </a>
    </div>

    <div class="card">
        <h3>Today's Appointments</h3>
        <h2>{{ $appointmentCount ?? '—' }}</h2>

        <a href="/appointments" class="btn">
            View Appointments
        </a>
    </div>

    <div class="card">
        <h3>Patient Information</h3>

        <p>Search for additional patient information.</p>

        <a href="/additional_patient_info" class="btn">
            Find Patient
        </a>
    </div>
</div>

<div class="card">
    <h2>Upcoming Appointments</h2>

    <table style="width: 100%; text-align: left;">
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Appointment Date</th>
                <th>Appointment Time</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($appointments ?? [] as $appointment)
                <tr>
                    <td>{{ $appointment->patient_name }}</td>
                    <td>{{ $appointment->appointment_date }}</td>
                    <td>{{ $appointment->appointment_time }}</td>
                    <td>{{ $appointment->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        No upcoming appointments to display.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection