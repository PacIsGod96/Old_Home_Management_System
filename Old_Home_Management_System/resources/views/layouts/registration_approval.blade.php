@extends('layouts.header_footer')

@section('title', 'Registration Approval')

@section('content')
<div class="card">
    <h2>Registration Approval</h2>
    <form action="/registration_approval" method="GET" id="registrationApprovalForm">
        @csrf
        <table id="registrationApprovalTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Approve</th>
                    <th>Deny</th>
                </tr>
            </thead>
            <tbody id="registrationList">
                
            </tbody>
        </table>
        <button type="button" id="submitDecision" class="btn" style="margin: 10px 0 0 0">Submit Decisions</button>
    </form>
</div>
 <script>
    const registrationList = document.getElementById("registrationList");

    fetch("/pending_registrations", {
        headers: {
            "Accept": "application/json"
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error("Could not retrieve registrations.");
        }

        return response.json();
    })
    .then(registrations => {
        registrationList.innerHTML = "";

        registrations.forEach(function(registration) {
            const row = document.createElement("tr");

            row.innerHTML = `
                <td>${registration.name}</td>
                <td>${registration.role}</td>
                <td>
                    <input type="checkbox" class="approve" value="1">
                </td>
                <td>
                    <input type="checkbox" class="deny" value="1">
                </td>
            `;

            row.dataset.id = registration.id;

            registrationList.appendChild(row);
        });
    });

    document.getElementById("submitDecision").addEventListener("click", function() {
        const rows = registrationList.querySelectorAll("tr");
        const decisions = [];

        for (const row of rows) {
            const approve = row.querySelector(".approve").checked;
            const deny = row.querySelector(".deny").checked;

            if (approve && deny) {
                alert("You cannot approve and deny the same registration");
                return;
            }

            if (approve || deny) {
                decisions.push({
                    id: row.dataset.id,
                    approved: approve
                });
            }
        });

        if (decisions.length === 0) {
            alert("Please select at least one decisions.");
            return;
        }

        fetch("/registration_approval", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                decisions: decisions
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not submit registration decisions.");
            }

            return response.json();
        })
        .then(result => {
            alert("Registration decisions successfully submitted;");
            location.reload();
        })
        .catch(error => {
            alert(error.message);
        });
    });
 </script>
@endsection