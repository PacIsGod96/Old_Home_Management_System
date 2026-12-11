<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Carbon\Carbon;

class PatientsController extends HomeAccessController
{
    public function index()
    {
        $this->requireRole(['admin', 'administrator', 'supervisor', 'doctor', 'caregiver']);

        return view('layouts.patients');
    }

    public function patientList()
    {
        $this->requireRole(['admin', 'administrator', 'supervisor', 'doctor', 'caregiver']);

        $patients = Patient::with('user')
            ->orderBy('PatientID')
            ->get();

        return response()->json($patients->map(function ($patient) {
            return [
                'patientID' => $patient->PatientID,
                'patient_name' => $this->fullName($patient->user),
                'age' => $patient->user?->DOB ? Carbon::parse($patient->user->DOB)->age : null,
                'emergency_contact' => $patient->EmergencyContact,
                'emergency_contact_name' => $patient->EmergencyContactName,
                'admission_date' => $patient->AdmissionDate
            ];
        }));
    }
}