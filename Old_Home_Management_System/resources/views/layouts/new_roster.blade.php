@extends('layouts.header_footer')

@section('title', 'New Roster')

@section('content')
<div class="card">
    <h2>New Roster</h2>
    <form action="/new_roster" method="POST" id="newRosterForm">
        @csrf
        <div class="form-group" id="newRosterDate">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>
        </div>
        <button type="button" class="btn" id="enterDate">Enter Date</button>
        <div class="form-group" id="newRosterContent" style="display: none">
            <label for="supervisor">Supervisor</label>
            <select name="supervisor" id="supervisor" required>
                <option value="">Select a Supervisor</option>
            </select>

            <label for="doctor">Doctor</label>
            <select name="doctor" id="doctor" required>
                <option value="">Select a doctor</option>
            </select>

            <label for="caregiver1">Caregiver 1</label>
            <select name="caregiver1" id="caregiver1" required>
                <option value="">Select a Caregiver</option>
            </select>

            <label for="caregiver2">Caregiver 2</label>
            <select name="caregiver2" id="caregiver2" required>
                <option value="">Select a Caregiver</option>
            </select>

            <label for="caregiver3">Caregiver 3</label>
            <select name="caregiver3" id="caregiver3" required>
                <option value="">Select a Caregiver</option>
            </select>

            <label for="caregiver4">Caregiver 4</label>
            <select name="caregiver4" id="caregiver4" required>
                <option value="">Select a Caregiver</option>
            </select>
            <button type="button" class="btn" id="submitRoster">Submit Roster</button>
        </div>
    </form>
</div>
<script>
    const dateInput = document.getElementById("date");
    const rosterContent = document.getElementById("newRosterContent");

    let availableCaregivers = [];

    const caregiverSelectIds =[
        "caregiver1",
        "caregiver2",
        "caregiver3",
        "caregiver4"
    ];

    document.getElementById("enterDate").addEventListener("click", function() {
        const date = dateInput.value;

        rosterContent.style.display = "none";

        if (!date) {
            alert("Please select a date.");
            return;
        }

        fetch(`/new_roster/available-employees?date=${encodeURIComponent(date)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve available employees.");
            }

            return response.json();
        })
        .then(employees => {
            populateSelect("supervisor", employees.supervisors, "Select a Supervisor");
            populateSelect("doctor", employees.doctors, "Select a Doctor");

            availableCaregivers = employees.caregivers;

            updateCaregiverOptions();

            rosterContent.style.display = "block";
        })
        .catch(error => {
            alert(error.message);
        });
    });

    function populateSelect(selectID, employees, placeholder) {
        const select = document.getElementById(selectID);

        select.innerHTML = "";

        const option = document.createElement("option");

        option.value = "";
        option.textContent = placeholder;
        option.disabled = true;
        option.selected = true;

        select.appendChild(option);

        employees.forEach(employee => {
            const option = document.createElement("option");

            option.value = employee.id;
            option.textContent = employee.name;

            select.appendChild(option)
        });
    }

    function updateCaregiverOptions() {
        const selectedCaregivers = {};

        caregiverSelectIds.forEach(id => {
            selectedCaregivers[id] = document.getElementById(id).value;
        });

        caregiverSelectIds.forEach(id => {
            const select = document.getElementById(id);

            const selectedByOthers = new Set(
                caregiverSelectIds
                    .filter(otherID => otherID !== id)
                    .map(otherID => selectedCaregivers[otherID])
                    .filter(value => value !== "")
            );

            select.innerHTML ="";

            const placeholder = document.createElement("option");

            placeholder.value = "";
            placeholder.textContent = "Select a Caregiver";
            placeholder.disabled = true;
            placeholder.selected = true;

            select.appendChild(placeholder);

            availableCaregivers.forEach(caregiver => {
                if (!selectedByOthers.has(String(caregiver.id))) {
                    const option = document.createElement("option");

                    option.value = String(caregiver.id);
                    option.textContent = caregiver.name;

                    select.appendChild(option);
                }
            });

            select.value = selectedCaregivers[id];
        });
    }

    caregiverSelectIds.forEach(id => {
        document.getElementById(id).addEventListener("change", function() {
            updateCaregiverOptions();
        });
    });

    dateInput.addEventListener("change", function() {
        rosterContent.style.display = "none";

        availableCaregivers = [];

        caregiverSelectIds.forEach(id => {
            document.getElementById(id).innerHTML = 
                '<option value="">Select a Caregiver</option>';
        });
    });

    document.getElementById("submitRoster").addEventListener("click", function() {
        const form = document.getElementById("newRosterForm");

        if (!form.reportValidity()) {
            return;
        }

        fetch(form.action, {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: new FormData(form)
        })
        .then(async response => {
            const result = await response.json();

            if (!response.ok) {
                const errorMessage = result.errors
                    ? Object.values(result.errors).flat().join("\n")
                    : result.message;

                throw new Error(errorMessage || "Could not create roster.");
            }

            return result;
        })
        .then(result => {
            alert(result.message);

            form.reset();
            rosterContent.style.display = "none";
            availableCaregivers = [];
        })
        .catch(error => {
            alert(error.message);
        });
    });
</script>
@endsection