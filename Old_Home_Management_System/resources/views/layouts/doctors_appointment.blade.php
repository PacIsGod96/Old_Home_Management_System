@extends('layouts.header_footer')

@section('title', 'Doctors Appointment')

@section('content')
<div class="card">
    <h2>Doctor's Appoitments</h2>
    <form action="/doctors_appointment" method="GET" id="appointmentForm">
        @csrf
        <div id="patientID_name">
            <div class="form-group">
                <label for="patientID">Patient ID</label>
                <input type="text" id="patientID" name="patientID" required>
            </div>
            <div class="form-group">
                <label for="patient_name">Patient Name</label>
                <input type="text" id="patient_name" name="patient_name" readonly>
            </div>
        </div>
        <button type="button" id="findPatient" class="btn" style="margin: 0 0 10px 0">Find Patient</button>
        <div class="date" id="dateDiv" style="display: none">
            <div class="form-group">
                <label for="appointment_date">Appointment Date</label>
                <input type="date" id="appointment_date" name="appointment_date" placeholder="xx/xx/xxxx" required>
            </div>
            <button type="button" class="btn" id="submitDate">Submit Date</button>
        </div>
        <div class="doctors" id="doctorsDiv" style="display: none">
            <div class="form-group">
                <label for="available_doctors">Doctors Available</label>
                <select name="doctors" id="doctors_available">
                    <option value="">Select a Doctor</option>
                </select>
            </div>
        </div>
        <button type="button" class="btn" id="bookAppointment" style="display: none">Create Appointment</button>
        
    </form>
</div>
<script>
    const patientID = document.getElementById("patientID");
    const patientName = document.getElementById("patient_name");

    const appointmentDate = document.getElementById("appointment_date");
    const doctorsDropdown = document.getElementById("doctors_available");

    const dateDiv = document.getElementById("dateDiv");
    const doctorsDiv = document.getElementById("doctorsDiv");

    document.getElementById("findPatient").addEventListener("click", function() {
        const id = patientID.value.trim();

        if (!id) {
            alert("Please enter a Patient ID.");
            return;
        }

        fetch(`/patients/${id}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Patient not found.")
            }

            return response.json()
        })
        .then(patient => {
            patientName.value = patient.name;

            dateDiv.style.display = "block";
            doctorsDiv.style.display = "none";

            document.getElementById("bookAppointment").style.display = "none";

            appointmentDate.value = "";
            doctorsDropdown.innerHTML = '<option value="">Select a Doctor</option>';
        })
        .catch(error => {
            patientName.value = "";

            dateDiv.style.display = "none";
            doctorsDiv.style.display = "none";

            alert(error.message);
        });
    });

    document.getElementById("submitDate").addEventListener("click", function(){
        const selectedDate = appointmentDate.value;

        if (!selectedDate) {
            alert("Please select an appointment date.");
            return;
        }

        fetch(`/available-doctors?date=${encodeURIComponent(selectedDate)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve available doctors.")
            }

            return response.json();
        })
        .then(doctors => {
            doctorsDropdown.innerHTML = "";
            doctorsDiv.style.display = "block";

            document.getElementById("bookAppointment").style.display = "none";

            if (doctors.length === 0) {
                doctorsDropdown.innerHTML = 
                    '<option value="">No doctors available</option>';
                return;
            }

            doctorsDropdown.innerHTML = 
                '<option value="">Select a Doctor</option>';

            doctors.forEach(function(doctor) {
                const option = document.createElement("option");

                option.value = doctor.id;
                option.textContent = doctor.name;

                doctorsDropdown.appendChild(option)
            });

            document.getElementById("bookAppointment").style.display = "inline-block";
        })
        .catch(error => {
            doctorsDiv.style.display = "none";
            document.getElementById("bookAppointment").style.display = "none";
            alert(error.message);
        });
    });
    document.getElementById("bookAppointment").addEventListener("click", function() {
        const patient = patientID.value.trim();
        const date = appointmentDate.value;
        const doctor = doctorsDropdown.value;

        if (!patient || !date || !doctor) {
            alert("Please complete all appointment fields.");
            return;
        }

        fetch("/doctors_appointment", {
            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },

            body: JSON.stringify({
                PatientID: patient,
                AppointmentDate: date,
                DoctorID: doctor
            })
        })
        .then(async response => {
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || "Could not create appointment");
            }

            return result;
        })
        .then(result => {
            alert(result.message);

            patientID.value = "";
            patientName.value = "";

            appointmentDate.value = "";

            doctorsDropdown.innerHTML = '<option value="">Select a Doctor</option>';

            dateDiv.style.display = "none";
            doctorsDiv.style.display = "none";

            document.getElementById("bookAppointment").style.display = "none";
        })
        .catch(error => {
            alert(error.message);
        })
    })
</script>
@endsection