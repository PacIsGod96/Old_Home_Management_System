@extends('layouts.header_footer')

@section('title', 'Additional Patient Information')

@section('content')
<div class="card">
    <h2>Additional Patient Information</h2>
    <form action="/additional_patient_info" method="GET">
        @csrf
        <div id="patientID_name">
            <div class="form-group">
                <label for="patientID">Patient ID</label>
                <input type="text" name="patientID" required>
            </div>
            <div class="form-group additional_info" style="display: none">
                <label for="patient_name">Patient Name</label>
                <input type="text" name="patient_name" readonly>
            </div>
        </div>
        <button type="submit" class="btn" style="margin: 0 0 10px 0">Find Patient</button>
        <div class="additional_info" style="display: none;">
            <div class="form-group">
                <label for="patient_group">Patient Group</label>
                <input type="text" name="patient_group" readonly>
            </div>
            <div class="form-group">
                <label for="patient_addmission_date">Patient Addmission Date</label>
                <input type="text" name="patient_addmission_date" readonly>
            </div>
        </div>

        <p id="errorMessage" style="display: none;"></p>
    </form>
</div>

<script>
    const patientForm = document.getElementById('patientForm');
    const additionalInfo = document.querySelectorALL('.additional_info');
    const errorMessage = document.getElementById('errorMessage');

    patientForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const patientID = document.getElementById('patientID').value.trim();
    
        additionalInfo.forEach(function(element) {
            element.style.display = 'none';
        });

        errorMessage.style.display = 'none';
    })

    if (patients[patientID]) {
        document.getElementById('patient_name').value = patients[patientID].group;
        document.getElementById('patient_group').value = patients[patientID].group;
        document.getElementById('patient_addmission_date').value = patients[patientID].admission_date;

        additionalInfo.forEach(function(element) {
            element.style.display = 'block';
        })
    } else {
        errorMessage.textContent = 'Patient ID not found. Please try again';

        errorMessage.style.display ='block';
    }
</script>
@endsection