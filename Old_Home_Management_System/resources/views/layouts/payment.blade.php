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
            <input type="hidden" id="billingDate">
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
                <button type="button" id="newPaymentBtn" class="btn">Finalize New Amount</button>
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
    const billingDate = document.getElementById("billingDate");

    let previewPatientID = "";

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
        billingDate.value = "";
        previewPatientID = "";

        totalDueDiv.style.display = "none";
        newPaymentDiv.style.display = "none";

        getPatientBalance(id).catch(error => {
            alert(error.message);
        });
    });

    document.getElementById("updateBtn").addEventListener("click", function() {
        const id = patientID.value.trim();

        if (!id || totalDue.value === "") {
            alert("Please find a patient first.");
            return;
        }

        newCharges.value = "";
        billingDate.value ="";
        newPaymentDiv.style.display = "none";

        fetch("/payment/update-billing", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                patientID: id
            })
        })
        .then(async response => {
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || "Could not update patient bills.");
            }

            return result;
        })
        .then(result => {
            const charges = Number(result.new_charges);

            if (charges > 0) {
                newCharges.value = charges.toFixed(2);

                billingDate.value = result.billing_date;

                previewPatientID = id;

                newPaymentDiv.style.display = "block";
            }else {
                alert("No new charges were added.");
            }
        })
        .catch(error => {
            alert(error.message);
        });
    });

    document.getElementById("newPaymentBtn").addEventListener("click", function() {
        const id = patientID.value.trim();

        if (!billingDate.value || previewPatientID !== id) {
            alert("Please calculate the charges again.");
            return;
        }

        fetch("/payment/submit-billing", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                patientID: id,
                billingDate: billingDate.value
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not save the updated balance.");
            }

            return response.json();
        })
        .then(result => {
            totalDue.value = Number(result.total_due).toFixed(2);

            newCharges.value = "";
            billingDate.value = "";
            previewPatientID = "";

            newPaymentDiv.style.display = "none";

            alert("Patient balance successfully updated.");
        })
        .catch(error => {
            alert(error.message);
        });
    });

</script>
@endsection