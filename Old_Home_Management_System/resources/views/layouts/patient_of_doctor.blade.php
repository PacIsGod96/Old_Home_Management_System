@extends('layouts.header_footer')

@section('title', 'Patient of Doctor')

@section('content')
<div class="card">
    <h2>Patient of Doctor</h2>

    <table id="prescriptionTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Comment</th>
                <th>Morning Med</th>
                <th>Afternoon Med</th>
                <th>Night Med</th>
            </tr>
        </thead>
        <tbody id="prescriptionInfo">

        </tbody>
    </table>

    <h3>New Prescription</h3>

    <form action="/patients_of_doctor" method="POST" id="prescriptionForm">
        @csrf

        <input type="hidden" id="patientID" name="patientID"
               value="{{ request('patientID') }}">

        <table id="newPrescriptionTable">
            <thead>
                <tr>
                    <th>Comment</th>
                    <th>Morning Med</th>
                    <th>Afternoon Med</th>
                    <th>Night Med</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <textarea id="comment" name="comment" required disabled></textarea>
                    </td>
                    <td>
                        <input type="text" id="morning_med" name="morning_med" disabled>
                    </td>
                    <td>
                        <input type="text" id="afternoon_med" name="afternoon_med" disabled>
                    </td>
                    <td>
                        <input type="text" id="night_med" name="night_med" disabled>
                    </td>
                </tr>
            </tbody>
        </table>

        <p id="appointmentMessage">
            New prescriptions are only available on the appointment day.
        </p>

        <button type="button" class="btn" id="okBtn" disabled>Ok</button>
        <a href="/doctor_home" class="btn-outline">Cancel</a>
    </form>
</div>

<script>
    const patientID = document.getElementById("patientID");
    const prescriptionInfo = document.getElementById("prescriptionInfo");
    const prescriptionForm = document.getElementById("prescriptionForm");
    const comment = document.getElementById("comment");
    const morningMed = document.getElementById("morning_med");
    const afternoonMed = document.getElementById("afternoon_med");
    const nightMed = document.getElementById("night_med");
    const appointmentMessage = document.getElementById("appointmentMessage");
    const okBtn = document.getElementById("okBtn");

    document.addEventListener("DOMContentLoaded", function() {
        if (!patientID.value) {
            alert("No patient selected.");
            return;
        }

        fetch(`/patients_of_doctor/prescriptions?patientID=${encodeURIComponent(patientID.value)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve prescriptions.");
            }

            return response.json();
        })
        .then(data => {
            prescriptionInfo.innerHTML = "";

            if (data.prescriptions.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 5;
                cell.textContent = "No previous prescriptions found.";

                row.appendChild(cell);
                prescriptionInfo.appendChild(row);
            } else {
                data.prescriptions.forEach(record => {
                    const row = document.createElement("tr");

                    const values = [
                        record.date,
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

                    prescriptionInfo.appendChild(row);
                });
            }

            if (data.canPrescribe === true) {
                comment.disabled = false;
                morningMed.disabled = false;
                afternoonMed.disabled = false;
                nightMed.disabled = false;
                okBtn.disabled = false;

                appointmentMessage.style.display = "none";
            }
        })
        .catch(error => {
            alert(error.message);
        });
    });

    okBtn.addEventListener("click", function() {
        if (!prescriptionForm.reportValidity()) {
            return;
        }

        const formData = new FormData(prescriptionForm);

        okBtn.disabled = true;

        fetch("/patients_of_doctor/save-prescription", {
            method: "POST",
            headers: {
                "Accept": "application/json"
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not save prescription.");
            }

            return response.json();
        })
        .then(data => {
            alert("Prescription saved successfully.");

            location.reload();
        })
        .catch(error => {
            alert(error.message);

            okBtn.disabled = false;
        });
    });
</script>
@endsection