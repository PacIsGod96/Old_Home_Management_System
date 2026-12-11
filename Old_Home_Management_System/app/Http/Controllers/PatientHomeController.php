<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientHomeController extends HomeAccessController
{
    public function index()
    {
        $this->requireRole(['patient']);

        return view('layouts.PatientsHome');
    }

    public function patientActivity(Request $request)
    {
        $user = $this->requireRole(['patient']);

        $validated = $request->validate([
            'date' => 'required|date_format:Y-m-d'
        ]);

        $patient = Patient::findOrFail($user->UserID);

        return response()->json([
            'patientID' => $patient->PatientID,
            'patient_name' => $this->fullName($user),
            'records' => $this->dailyActivity(
                $patient->PatientID,
                $validated['date']
            )
        ]);
    }
}