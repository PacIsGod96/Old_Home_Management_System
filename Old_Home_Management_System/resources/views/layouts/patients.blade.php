@extends('layouts.header_footer')

@section('title', 'Patients')

@section('content')
<div class="card">
    <h2>Patients</h2>
    <p>View and manage registered patients.</p>

    <form action="/patients" method="GET">
        <div class="form-group">
            <label for="patientID">Patient ID</label>
            <input type="text" id="patientID"
                   name="patientID"
                   placeholder="Enter Patient ID">
        </div>

        <button type="submit" class="btn">
            Find Patient
        </button>

        <a href="/patients" class="btn-outline">
            View All Patients
        </a>
    </form>
</div>

<div class="card">
    <h2>Patient List</h2>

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
                    <td colspan="5">No patients found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection