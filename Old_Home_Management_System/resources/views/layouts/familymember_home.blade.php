@extends('layouts.header_footer')

@section('title', 'Family Member Home')

@section('content')
<div class="card">
    <h2>Family Member Dashboard</h2>

    <p>Welcome, {{ session('name', 'Family Member') }}</p>

    <p>Stay informed about your family member's care,
        appointments, and daily activities.</p>
</div>

<div style="display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;">

    <div class="card">
        <h3>Patient Information</h3>
        <p>View your family member's information.</p>

        <a href="/additional_patient_info" class="btn">
            View Information
        </a>
    </div>

    <div class="card">
        <h3>Daily Care Logs</h3>
        <p>View daily activities and caregiver updates.</p>

        <a href="/daily_logs" class="btn">
            View Daily Logs
        </a>
    </div>

    <div class="card">
        <h3>Appointments</h3>
        <p>View your family member's upcoming appointments.</p>

        <a href="/appointments" class="btn">
            View Appointments
        </a>
    </div>

    <div class="card">
        <h3>Patient Balance</h3>
        <p>View outstanding balances and payment information.</p>

        <a href="/patient_balance" class="btn">
            View Balance
        </a>
    </div>
</div>

<div class="card">
    <h2>My Family Members</h2>

    <table style="width: 100%; text-align: left;">
        <thead>
            <tr>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Patient Group</th>
                <th>Admission Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($patients ?? [] as $patient)
                <tr>
                    <td>{{ $patient->patientID }}</td>
                    <td>{{ $patient->patient_name }}</td>
                    <td>{{ $patient->patient_group }}</td>
                    <td>{{ $patient->admission_date }}</td>

                    <td>
                        <a href="/additional_patient_info?patientID={{ $patient->patientID }}"
                           class="btn">
                            View Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No family members found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Recent Care Updates</h2>

    @forelse($dailyLogs ?? [] as $log)
        <div style="margin-bottom: 15px;">
            <h4>{{ $log->patient_name }}</h4>

            <p>{{ $log->description }}</p>

            <small>{{ $log->created_at }}</small>
        </div>

        <hr>
    @empty
        <p>No recent care updates available.</p>
    @endforelse
</div>
@endsection