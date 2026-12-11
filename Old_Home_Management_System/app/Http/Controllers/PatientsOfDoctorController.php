<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Prescription;

class PatientsOfDoctorController extends HomeAccessController
{
    public function index()
    {
        $this->requireRole(['doctor']);

        return view('layouts.patient_of_doctor');
    }

    public function prescriptions(Request $request)
    {
        $doctor = $this->requireRole(['doctor']);

        $validated = $request->validate([
            'patientID' => 'required|integer'
        ]);

        $appointments = Appointment::where('DoctorID', $doctor->UserID)
            ->where('PatientID', $validated['patientID']);

        abort_unless((clone $appointments)->exists(), 403);

        $prescriptions = Prescription::whereIn(
            'AppointmentID',
            (clone $appointments)->select('AppointmentID')
        )
            ->orderByDesc('Date')
            ->get();

        $canPrescribe = $appointments
            ->whereDate('AppointmentDate', today())
            ->whereDoesntHave('prescription')
            ->exists();

        return response()->json([
            'canPrescribe' => $canPrescribe,

            'prescriptions' => $prescriptions->map(function ($prescription) {
                return [
                    'date' => $prescription->Date,
                    'comment' => $prescription->Comment,
                    'morning_med' => $prescription->MorningMed,
                    'afternoon_med' => $prescription->AfternoonMed,
                    'night_med' => $prescription->NightMed
                ];
            })
        ]);
    }

    public function store(Request $request)
    {
        $doctor = $this->requireRole(['doctor']);

        $validated = $request->validate([
            'patientID' => 'required|integer',
            'comment' => 'required|string|max:255',
            'morning_med' => 'nullable|string|max:255',
            'afternoon_med' => 'nullable|string|max:255',
            'night_med' => 'nullable|string|max:255'
        ]);

        DB::transaction(function () use ($doctor, $validated) {
            $appointments = Appointment::where('DoctorID', $doctor->UserID)
                ->where('PatientID', $validated['patientID'])
                ->whereDate('AppointmentDate', today())
                ->orderBy('AppointmentID')
                ->lockForUpdate()
                ->get();

            abort_if($appointments->isEmpty(), 403, 'No appointment today.');

            $appointment = $appointments->first(function ($item) {
                return !$item->prescription()->exists();
            });

            abort_unless($appointment, 409, 'Prescription already exists.');

            Prescription::create([
                'AppointmentID' => $appointment->AppointmentID,
                'Date' => today()->toDateString(),
                'Comment' => $validated['comment'],
                'MorningMed' => $validated['morning_med'] ?? null,
                'AfternoonMed' => $validated['afternoon_med'] ?? null,
                'NightMed' => $validated['night_med'] ?? null
            ]);
        });

        return response()->json([
            'message' => 'Prescription saved successfully.'
        ], 201);
    }
}