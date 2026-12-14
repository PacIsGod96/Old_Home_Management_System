@extends('layouts.header_footer')

@section('title', "Family Member's Home")

@section('content')
<div class="card">
    <h2>Family Member's Home</h2>

    <form action="/family_member_home" method="POST" id="familyMemberForm">
        @csrf

        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" id="date" name="date"
                   value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label for="family_code">Family Code</label>
            <input type="password" id="family_code" name="family_code" required>
        </div>

        <div class="form-group">
            <label for="patientID">Patient ID</label>
            <input type="text" id="patientID" name="patientID" required>
        </div>

        <button type="button" class="btn" id="okBtn">Ok</button>
        <button type="reset" class="btn-outline" id="cancelBtn">Cancel</button>

        <table id="familyActivityTable" style="display: none">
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
            <tbody id="familyActivityInfo">

            </tbody>
        </table>
    </form>
</div>

<script>
    const dateInput = document.getElementById("date");
    const familyCode = document.getElementById("family_code");
    const patientID = document.getElementById("patientID");
    const familyMemberForm = document.getElementById("familyMemberForm");
    const familyActivityTable = document.getElementById("familyActivityTable");
    const familyActivityInfo = document.getElementById("familyActivityInfo");
    const okBtn = document.getElementById("okBtn");
    const cancelBtn = document.getElementById("cancelBtn");

    let requestID = 0;

    okBtn.addEventListener("click", function() {
        const date = dateInput.value;
        const code = familyCode.value;
        const id = patientID.value.trim();

        if (!date || !code || !id) {
            alert("Please fill out all fields.");
            return;
        }

        familyActivityInfo.innerHTML = "";
        familyActivityTable.style.display = "none";

        const currentRequest = ++requestID;
        const formData = new FormData(familyMemberForm);

        fetch("/family_member_home/patient-activity", {
            method: "POST",
            headers: {
                "Accept": "application/json"
            },
            body: formData
        })
        .then(async response => {
            const data = await response.json()

            if (!response.ok) {
                console.log("Laravel error:", data);
                throw new Error(data.message || "Something went wrong");
            }

            return data;
        })
        .then(records => {
            if (currentRequest !== requestID) {
                return;
            }

            if (records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 9;
                cell.textContent = "No patient activity found for this date.";

                row.appendChild(cell);
                familyActivityInfo.appendChild(row);
            } else {
                records.forEach(record => {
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

                    familyActivityInfo.appendChild(row);
                });
            }

            familyActivityTable.style.display = "table";
        })
        .catch(error => {
            if (currentRequest === requestID) {
                alert(error.message);
            }
        });
    });

    dateInput.addEventListener("change", function() {
        requestID++;

        familyActivityTable.style.display = "none";
        familyActivityInfo.innerHTML = "";
    });

    familyCode.addEventListener("input", function() {
        requestID++;

        familyActivityTable.style.display = "none";
        familyActivityInfo.innerHTML = "";
    });

    patientID.addEventListener("input", function() {
        requestID++;

        familyActivityTable.style.display = "none";
        familyActivityInfo.innerHTML = "";
    });

    cancelBtn.addEventListener("click", function() {
        requestID++;

        familyActivityTable.style.display = "none";
        familyActivityInfo.innerHTML = "";
    });
</script>
@endsection