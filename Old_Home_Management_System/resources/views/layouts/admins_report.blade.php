@extends('layouts.header_footer')

@section('title', 'Admins Report')

@section('content')
<div class="card">
    <h2>Admin's Report</h2>
    <form action="/admins_report" method="GET" id="adminsReportForm" >
        @csrf

        <div class="form-group" id="dateDiv">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>
        </div>
        <button type="button" class="btn" id="missedActivityBtn">Missed Patient Activety</button>
        <table id="missedInfoTable" style="display: none">
            <thead>
                <tr>
                    <th>Patient's Name</th>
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
            <tbody id="missedActivityInfo">

            </tbody>
        </table>
    </form>
</div>
<script>
    const dateInput = document.getElementById("date");
    const missedInfoTable = document.getElementById("missedInfoTable");
    const missedActivityInfo = document.getElementById("missedActivityInfo");
    const missedActivityBtn = document.getElementById("missedActivityBtn");

    document.getElementById("missedActivityBtn").addEventListener("click", function() {
        const date = dateInput.value;

        if (!date) {
            alert("Please select a date.")
            return;
        }

        missedActivityInfo.innerHTML = "";
        missedInfoTable.style.display = "none";

        fetch(`/admins_report/missed-activity?date=${encodeURIComponent(date)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve missed patient activity.");
            }

            return response.json();
        })
        .then(records => {
            if (records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 10;
                cell.textContent = "No missed patient activities found for this date.";

                row.appendChild(cell);
                missedActivityInfo.appendChild(row);
            } else {
                records.forEach(record => {
                    const row = document.createElement("tr");

                    const values = [
                        record.patient_name,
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

                    missedActivityInfo.appendChild(row);
                });
            }

            missedInfoTable.style.display ="table"
        })
        .catch(error => {
            alert(error.message);
        });
    });

    dateInput.addEventListener("change", function() {
        missedInfoTable.style.display = "none";
        missedActivityInfo.innerHTML = "";
    });
</script>
@endsection