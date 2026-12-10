<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class AdditionalPatientInfoController extends Controller
{
    //Display the Additional Patient Info page
    public function index()
    {
        return view('layouts.additional_patient_info');
    }

    //Find Patient and retreive additional info
    public function findPatient(Request $request)
    {
        $validated = $request->validate([
            'patientID' => 'required|integer'
        ]);

        $patient = Patient::with('user')
            ->find($validated['patientID']);

        if (!$patient || $patient->user) {
            return response()->json([
                'message' => 'Patient ID not found.'
            ], 404);
        }

        return response()->json([
            'name' => $patient->user->FirstName . ' ' . $patient->user->LastName,
            'group' => $patient->PatientGroup,
            'admission_date' => $patient->AdmissionDate
        ]);
    }
}
