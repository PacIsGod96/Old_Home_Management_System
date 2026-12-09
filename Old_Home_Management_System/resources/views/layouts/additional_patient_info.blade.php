@extends('layouts.header_footer')

@section('title', 'Additional Patient Information')

@section('content')
<div class="card">
    <h2>Additional Patient Information</h2>
    <form action="/additional_patient_info" id="patientForm" method="GET">
        @csrf
        <div id="patientID_name">
            <div class="form-group">
                <label for="patientID">Patient ID</label>
                <input type="text" id="patientID" name="patientID" required>
            </div>
            <div class="form-group additional_info" style="display: none">
                <label for="patient_name">Patient Name</label>
                <input type="text" id="patient_name" name="patient_name" readonly>
            </div>
        </div>
        <button type="button" id="findPatient" class="btn" style="margin: 0 0 10px 0">Find Patient</button>
        <div class="additional_info" style="display: none;">
            <div class="form-group">
                <label for="patient_group">Patient Group</label>
                <input type="text" id="patient_group" name="patient_group" readonly>
            </div>
            <div class="form-group">
                <label for="patient_admission_date">Patient Addmission Date</label>
                <input type="text" id="patient_admission_date" name="patient_addmission_date" readonly>
            </div>
        </div>

        <p id="errorMessage" style="display: none;"></p>
    </form>
</div>

<script>
    const patientForm = document.getElementById("patientForm");
    const patientID = document.getElementById("patientID");
    const patientName = document.getElementById("patient_name");
    const patientGroup = document.getElementById("patient_group");
    const admissionDate = document.getElementById("patient_admission_date");
    const additionalInfo = document.querySelectorAll(".additional_info");
    const errorMessage = document.getElementById("errorMessage");

    document.getElementById("findPatient").addEventListener("click", function() {
        const id = patientID.value.trim();

        if (!id) {
            alert("Please enter a Patient ID.");
            return;
        }

        additionalInfo.forEach(function(element) {
            element.style.display = "none";
        });

        errorMessage.style.display = "none";

        patientName.value = "";
        patientGroup.value = "";
        admissionDate.value = "";

        fetch(`/patients/${encodeURIComponent(id)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Patient ID not found.")
            }

            return response.json();
        })
        .then(patient => {
            patientName.value = patient.name;
            patientGroup.value = patient.group;
            admissionDate.value = patient.admission_date;

            additionalInfo.forEach(function(element) {
                element.style.display = "block";
            });
        })
        .catch(error => {
            errorMessage.textContent = error.message;
            errorMessage.style.display = "block";
        });
    });
</script>
@endsection