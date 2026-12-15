@extends('layouts.header_footer')

@section('title', 'Patients')

@section('content')
<div class="card">
    <h2>Patients</h2>

    <table id="patientsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Emergency Contact</th>
                <th>Emergency Contact Name</th>
                <th>Admission Date</th>
            </tr>
            <tr>
                <th><input type="text" class="patientSearch" placeholder="Search ID"></th>
                <th><input type="text" class="patientSearch" placeholder="Search Name"></th>
                <th><input type="text" class="patientSearch" placeholder="Search Age"></th>
                <th><input type="text" class="patientSearch" placeholder="Search Contact"></th>
                <th><input type="text" class="patientSearch" placeholder="Search Contact Name"></th>
                <th><input type="text" class="patientSearch" placeholder="Search Date"></th>
            </tr>
        </thead>
        <tbody id="patientsInfo">

        </tbody>
    </table>
</div>

<script>
    const patientsInfo = document.getElementById("patientsInfo");
    const patientSearch = document.querySelectorAll(".patientSearch");

    document.addEventListener("DOMContentLoaded", function() {
        fetch("/patients/patient-list", {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(async response => {
            if (!response.ok) {
                const errorText = await response.text();
                console.log("Status:", response.status);
                console.log("Error:", errorText);
                throw new Error("Could not retrieve patients. Status: " + response.status);
            }

            return response.json();
        })
        .then(records => {
            patientsInfo.innerHTML = "";

            if (records.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 6;
                cell.textContent = "No patients found.";

                row.appendChild(cell);
                patientsInfo.appendChild(row);
            } else {
                records.forEach(record => {
                    const row = document.createElement("tr");

                    const values = [
                        record.patientID,
                        record.patient_name,
                        record.age,
                        record.emergency_contact,
                        record.emergency_contact_name,
                        record.admission_date
                    ];

                    values.forEach(value => {
                        const cell = document.createElement("td");

                        cell.textContent = value ?? "N/A";

                        row.appendChild(cell);
                    });

                    patientsInfo.appendChild(row);
                });
            }
        })
        .catch(error => {
            alert(error.message);
        });
    });

    patientSearch.forEach(input => {
        input.addEventListener("input", function() {
            const rows = patientsInfo.querySelectorAll("tr");

            rows.forEach(row => {
                const cells = row.querySelectorAll("td");

                if (cells.length !== patientSearch.length) {
                    return;
                }

                const matches = Array.from(patientSearch).every((search, index) => {
                    return cells[index].textContent.toLowerCase()
                        .includes(search.value.toLowerCase());
                });

                row.style.display = matches ? "" : "none";
            });
        });
    });
</script>
@endsection