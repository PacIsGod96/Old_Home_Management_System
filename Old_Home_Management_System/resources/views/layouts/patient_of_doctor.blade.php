@extends('layouts.header_footer')

@section('title', 'Patients of Doctor')

@section('content')
<div class="card">
    <h2>My Patients</h2>
    <p>View patients currently assigned to you.</p>

    <form action="/patients_of_doctor" method="GET">
        <div class="form-group">
            <label for="patientID">Patient ID</label>
            <input type="text" id="patientID"
                   name="patientID"
                   placeholder="Enter Patient ID">
        </div>

        <button type="submit" class="btn">
            Find Patient
        </button>

        <a href="/patients_of_doctor" class="btn-outline">
            View All Assigned Patients
        </a>
    </form>
</div>

<div class="card">
    <h2>Assigned Patients</h2>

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
                            View Patient
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        No assigned patients found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <a href="/doctor_home" class="btn">
        Return to Doctor Dashboard
    </a>
</div>
@endsection