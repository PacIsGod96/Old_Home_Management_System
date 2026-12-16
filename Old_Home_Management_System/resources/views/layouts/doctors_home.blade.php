@extends('layouts.header_footer')

@section('title', "Doctor's Home")

@section('content')
<div class="card">
    <h2>Doctor's Home</h2>

    <table id="oldAppointmentsTable">
        <h2>Old Appointments</h2>
        <thead>
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Comment</th>
                <th>Morning Med</th>
                <th>Afternoon Med</th>
                <th>Night Med</th>
                <th></th>
            </tr>
            <tr>
                <th><input type="text" class="historySearch" placeholder="Search Name"></th>
                <th><input type="text" class="historySearch" placeholder="Search Date"></th>
                <th><input type="text" class="historySearch" placeholder="Search Comment"></th>
                <th><input type="text" class="historySearch" placeholder="Search Morning Med"></th>
                <th><input type="text" class="historySearch" placeholder="Search Afternoon Med"></th>
                <th><input type="text" class="historySearch" placeholder="Search Night Med"></th>
                <th></th>
            </tr>
        </thead>
        <tbody id="oldAppointmentsInfo">

        </tbody>
    </table>

    <h2>Upcoming Appointments</h2>

    <form action="/doctor_home" method="GET" id="doctorHomeForm">
        <div class="form-group">
            <label for="till_date">Till Date</label>
            <input type="date" id="till_date" name="till_date"
                   min="{{ date('Y-m-d') }}" required>
        </div>

        <button type="button" class="btn" id="submitBtn">Submit</button>

        <table id="upcomingAppointmentsTable" style="display: none">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="upcomingAppointmentsInfo">

            </tbody>
        </table>
    </form>
</div>

<script>
    const dateInput = document.getElementById("till_date");
    const oldAppointmentsInfo = document.getElementById("oldAppointmentsInfo");
    const upcomingAppointmentsTable = document.getElementById("upcomingAppointmentsTable");
    const upcomingAppointmentsInfo = document.getElementById("upcomingAppointmentsInfo");
    const submitBtn = document.getElementById("submitBtn");
    const historySearch = document.querySelectorAll(".historySearch");

    document.addEventListener("DOMContentLoaded", function() {
        fetch("/doctor_home/old-appointments", {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve previous appointments.");
            }

            return response.json();
        })
        .then(records => {
            oldAppointmentsInfo.innerHTML = "";

            if (records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 7;
                cell.textContent = "No previous appointments found.";

                row.appendChild(cell);
                oldAppointmentsInfo.appendChild(row);
            } else {
                records.forEach(record => {
                    const row = document.createElement("tr");

                    const values = [
                        record.patient_name,
                        record.appointment_date,
                        record.comment,
                        record.morning_med,
                        record.afternoon_med,
                        record.night_med
                    ];

                    values.forEach(value => {
                        const cell = document.createElement("td");

                        cell.textContent = value ?? "N/A";

                        row.appendChild(cell);
                    });

                    const cell = document.createElement("td");
                    const viewBtn = document.createElement("a");

                    viewBtn.textContent = "View";
                    viewBtn.className = "btn";
                    viewBtn.href = `/patients_of_doctor?patientID=${encodeURIComponent(record.patientID)}`;

                    cell.appendChild(viewBtn);
                    row.appendChild(cell);

                    oldAppointmentsInfo.appendChild(row);
                });
            }
        })
        .catch(error => {
            alert(error.message);
        });
    });

    submitBtn.addEventListener("click", function() {
        const date = dateInput.value;

        if (!date || !dateInput.checkValidity()) {
            alert("Please select a valid date.");
            return;
        }

        upcomingAppointmentsInfo.innerHTML = "";
        upcomingAppointmentsTable.style.display = "none";

        fetch(`/doctor_home/upcoming-appointments?date=${encodeURIComponent(date)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve upcoming appointments.");
            }

            return response.json();
        })
        .then(records => {
            if (dateInput.value !== date) {
                return;
            }

            upcomingAppointmentsInfo.innerHTML = "";

            if (records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 3;
                cell.textContent = "No upcoming appointments found.";

                row.appendChild(cell);
                upcomingAppointmentsInfo.appendChild(row);
            } else {
                records.forEach(record => {
                    const row = document.createElement("tr");

                    const patientCell = document.createElement("td");
                    const patientLink = document.createElement("a");

                    patientLink.textContent = record.patient_name;
                    patientLink.href = `/patients_of_doctor?patientID=${encodeURIComponent(record.patientID)}`;

                    patientCell.appendChild(patientLink);
                    row.appendChild(patientCell);

                    const dateCell = document.createElement("td");
                    dateCell.textContent = record.appointment_date ?? "N/A";

                    row.appendChild(dateCell);

                    const actionCell = document.createElement("td");
                    const seenBtn = document.createElement("button");

                    seenBtn.type = "button";
                    seenBtn.className = "btn";

                    if (record.appointment_status === "Completed") {
                        seenBtn.textContent = "Completed";
                        seenBtn.disabled = true;
                    } else {
                        seenBtn.textContent = "Mark as Seen";

                        seenBtn.addEventListener("click", function() {
                            fetch("/doctor_home/mark-as-seen", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/x-www-form-urlencoded",
                                    "Accept": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: new URLSearchParams({
                                    appointmentID: record.appointmentID
                                })
                            })
                            .then(async response => {
                                const result = await response.json();

                                if (!response.ok) {
                                    throw new Error(result.message || "Could not update appointment.");
                                }

                                return result;
                            })
                            .then(result => {
                                alert(result.message);
                                location.reload();
                            })
                            .catch(error => {
                                alert(error.message);
                            });
                        });
                    }
                    actionCell.appendChild(seenBtn);
                    row.appendChild(actionCell);

                    upcomingAppointmentsInfo.appendChild(row);
                });
            }

            upcomingAppointmentsTable.style.display = "table";
        })
        .catch(error => {
            alert(error.message);
        });
    });

    dateInput.addEventListener("change", function() {
        upcomingAppointmentsTable.style.display = "none";
        upcomingAppointmentsInfo.innerHTML = "";
    });

    historySearch.forEach(input => {
        input.addEventListener("input", function() {
            const rows = oldAppointmentsInfo.querySelectorAll("tr");

            rows.forEach(row => {
                const cells = row.querySelectorAll("td");

                if (cells.length < historySearch.length) {
                    return;
                }

                const matches = Array.from(historySearch).every((search, index) => {
                    return cells[index].textContent.toLowerCase()
                        .includes(search.value.toLowerCase());
                });

                row.style.display = matches ? "" : "none";
            });
        });
    });
</script>
@endsection