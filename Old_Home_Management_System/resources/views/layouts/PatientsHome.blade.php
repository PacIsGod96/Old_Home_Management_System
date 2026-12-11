@extends('layouts.header_footer')

@section('title', "Patient's Home")

@section('content')
<div class="card">
    <h2>Patient's Home</h2>

    <form action="/patient_home" method="GET" id="patientHomeForm">
        <div class="form-group">
            <label for="patientID">Patient ID</label>
            <input type="text" id="patientID" name="patientID" readonly>
        </div>

        <div class="form-group">
            <label for="patient_name">Patient Name</label>
            <input type="text" id="patient_name" name="patient_name" readonly>
        </div>

        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" id="date" name="date"
                   value="{{ date('Y-m-d') }}" required>
        </div>

        <table id="patientActivityTable" style="display: none">
            <thead>
                <tr>
                    <th>Doctor's Name</th>
                    <th>Doctor's Appointment</th>
                    <th>Caregiver's Name</th>
                    <th>Morning Medicine</th>
                    <th>Afternoon Medicine</th>
                    <th>Night Medicine</th>
                    <th>Breakfast</th>
                    <th>Lunch</th>
                    <th>Dinner</th>
                </tr>
            </thead>
            <tbody id="patientActivityInfo">

            </tbody>
        </table>
    </form>
</div>

<script>
    const patientID = document.getElementById("patientID");
    const patientName = document.getElementById("patient_name");
    const dateInput = document.getElementById("date");
    const patientActivityTable = document.getElementById("patientActivityTable");
    const patientActivityInfo = document.getElementById("patientActivityInfo");

    function loadPatientActivity() {
        const date = dateInput.value;

        if (!date) {
            alert("Please select a date.");
            return;
        }

        patientActivityInfo.innerHTML = "";
        patientActivityTable.style.display = "none";

        fetch(`/patient_home/patient-activity?date=${encodeURIComponent(date)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve patient activity.");
            }

            return response.json();
        })
        .then(data => {
            if (dateInput.value !== date) {
                return;
            }

            patientID.value = data.patientID;
            patientName.value = data.patient_name;

            patientActivityInfo.innerHTML = "";

            if (data.records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 9;
                cell.textContent = "No patient activity found for this date.";

                row.appendChild(cell);
                patientActivityInfo.appendChild(row);
            } else {
                data.records.forEach(record => {
                    const row = document.createElement("tr");

                    const values = [
                        record.doctor_name,
                        record.doctor_appointment,
                        record.caregiver_name,
                        record.morning_medicine,
                        record.afternoon_medicine,
                        record.night_medicine,
                        record.breakfast,
                        record.lunch,
                        record.dinner
                    ];

                    values.forEach(value => {
                        const cell = document.createElement("td");

                        cell.textContent = value ?? "N/A";

                        row.appendChild(cell);
                    });

                    patientActivityInfo.appendChild(row);
                });
            }

            patientActivityTable.style.display = "table";
        })
        .catch(error => {
            alert(error.message);
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        loadPatientActivity();
    });

    dateInput.addEventListener("change", function() {
        patientActivityTable.style.display = "none";
        patientActivityInfo.innerHTML = "";

        loadPatientActivity();
    });
</script>
@endsection