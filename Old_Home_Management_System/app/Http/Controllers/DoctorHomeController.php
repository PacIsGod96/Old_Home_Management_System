<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class DoctorHomeController extends HomeAccessController
{
    public function index()
    {
        $this->requireRole(['doctor']);
        return view('layouts.doctors_home');
    }

    public function oldAppointments()
    {
        $doctor = $this->requireRole(['doctor']);
        $appointments = Appointment::with('patient.user', 'prescription')
            ->where('DoctorID', $doctor->UserID)
            ->where(function ($query) {
                $query->whereDate('AppointmentDate', '<', today())
                      ->orWhere('AppointmentStatus', 'Completed');
            })
            ->orderByDesc('AppointmentDate')->get();
        return response()->json($appointments->map(function ($appointment) {
            return [
                'patientID' => $appointment->PatientID,
                'patient_name' => $this->fullName($appointment->patient?->user),
                'appointment_date' => $appointment->AppointmentDate,
                'comment' => $appointment->prescription?->Comment,
                'morning_med' => $appointment->prescription?->MorningMed,
                'afternoon_med' => $appointment->prescription?->AfternoonMed,
                'night_med' => $appointment->prescription?->NightMed
            ];
        }));
    }

    public function upcomingAppointments(Request $request)
    {
        $doctor = $this->requireRole(['doctor']);
        $validated = $request->validate(['date' => 'required|date_format:Y-m-d|after_or_equal:today']);
        $appointments = Appointment::with('patient.user')
            ->where('DoctorID', $doctor->UserID)
            ->whereDate('AppointmentDate', '>=', today())
            ->whereDate('AppointmentDate', '<=', $validated['date'])
            ->where('AppointmentStatus', '!=', 'Completed')
            ->orderBy('AppointmentDate')->get();
        return response()->json($appointments->map(function ($appointment) {
            return [
                'appointmentID' => $appointment->AppointmentID,
                'patientID' => $appointment->PatientID,
                'patient_name' => $this->fullName($appointment->patient?->user),
                'appointment_date' => $appointment->AppointmentDate,
                'appointment_status' => $appointment->AppointmentStatus
            ];
        }));
    }

    public function markAsSeen(Request $request)
    {
        $doctor = $this->requireRole(['doctor']);

        $validated = $request->validate([
            'appointmentID' => 'required|integer'
        ]);

        $appointment = Appointment::where(
            'AppointmentID',
            $validated['appointmentID']
        )
        ->where('DoctorID', $doctor->UserID)
        ->firstOrFail();

        if ($appointment->AppointmentStatus !== 'Scheduled') {
            return response()->json([
                'message' => 'This appointment has already been updated.'
            ], 422);
        }

        $appointment->AppointmentStatus = 'Completed';
        $appointment->save();

        return response()->json([
            'message' => 'Appointment successfully marked as completed!',
            'status' => 'Completed'
        ]);
    }
}
