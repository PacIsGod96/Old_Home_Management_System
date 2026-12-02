@extends('layouts.header_footer')

@section('title', 'Payment')

@section('content')
<div class="card">
    <div class="paymentHeader">
        <h2>Payment</h2>
        <form action="/payment" method="GET" id="paymentForm">
            <div class="form-group">
                <label for="patientID">Patient ID</label>
                <input type="text" id="patientID" name="patientID" required>
            </div>
            <button type="button" id="findPatient" class="btn">Find patient</button>
            <div class="totalDueDiv" id="totalDueDiv" style="display: none">
                <div class="form-group">
                    <label for="totalDue">Total Due</label>
                    <input type="text" id="totalDue" name="totalDue" readonly>
                </div>
                <button type="button" id="updateBtn" class="btn">Update</button>
            </div>
            <div class="newPaymentDiv" id="newPaymentDiv" style="display: none">
                <div class="form-group">
                    <label for="newCharges">New Charges</label>
                    <input type="text" id="newCharges" name="newCharges" readonly>
                </div>
                <button type="button" id="newPaymentBtn" class="btn">Submit Payment</button>
            </div>
        </form>
    </div>
</div>
<script>
    const patientID = document.getElementById("patientID");
    const totalDue = document.getElementById("totalDue");
    const totalDueDiv = document.getElementById("totalDueDiv");
    const newPaymentDiv = document.getElementById("newPaymentDiv");
    const newCharges = document.getElementById("newCharges");

    function getPatientBalance(id) {
        return fetch(`/payment/patient/${id}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Patient not found.");
            }

            return response.json();
        })
        .then(patient => {
            const newDue = Number(patient.total_due);

            totalDue.value = newDue.toFixed(2);
            totalDueDiv.style.display = "block";

            return newDue;
        });    
    }

    document.getElementById("findPatient").addEventListener("click", function() {
        const id = patientID.value.trim();

        if (!id) {
            alert("Please enter a Patient ID.");
            return;
        }

        totalDue.value = "";
        newCharges.value = "";

        totalDueDiv.style.display = "none";
        newPaymentDiv.style.display = "none";

        getPatientBalance(id);
    });

    document.getElementById("updateBtn").addEventListener("click", function() {
        const id = patientID.value.trim();
        const previousDue = Number(totalDue.value);

        fetch("/payment/update-billing", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not update patient bills.");
            }

            return response.json();
        })
        .then(result => {
            return getPatientBalance(id);
        })
        .then(newDue =>{
            const difference = newDue - previousDue;

            if (difference > 0) {
                newCharges.value = difference.toFixed(2);
                newPaymentDiv.style.display = "block";
            } else {
                newCharges.value = "";
                newPaymentDiv.style.display ="none";
                alert("No new charges were added");
            }
        })
        .catch(error => {
            alert(error.message);
        });
    });

</script>
@endsection