<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyLog;
use App\Models\Appointment;

class AdminsReportController extends Controller
{
    public function index()
    {
        return view('layouts.admins_report');
    }

    public function getMissedActivity(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date'
        ]);

        $logs = DailyLog::with([
            'patient.user',
            'caregiver.user'
        ])
        ->whereDate('LogDate', $validated['date'])
        ->get();

        $patientIDs = $logs->pluck('PatientID')->unique();

        $appointments = Appointment::with('employee.user')
            ->whereIn('PatientID', $patientIDs)
            ->whereDate('AppointmentDate', $validated['date'])
            ->get()
            ->groupBy('PatientID');

        $records = [];

        foreach ($logs as $log) {
            $morningMedicine = empty($log->MorningMedTaken)
                ? 'Missed' : 'Completed';

            $afternoonMedicine = empty($log->AfternoonMedTaken)
                ? 'Missed' : 'Completed';

            $nightMedicine = empty($log->NightMedTaken)
                ? 'Missed' : 'Completed';

            $breakfast = empty($log->Breakfast)
                ? 'Missed' : 'Completed';

            $lunch = empty($log->Lunch)
                ? 'Missed' : 'Completed';

            $dinner = empty($log->Dinner)
                ? 'Missed' : 'Completed';

            if (
                $morningMedicine === 'Completed' &&
                $afternoonMedicine === 'Completed' &&
                $nightMedicine === 'Completed'&&
                $breakfast === 'Completed' &&
                $lunch === 'Completed' &&
                $dinner === 'Completed'
            ) {
                continue;
            }

            $patientName = $log->patient && $log->patient->user
                ? $log->patient->user->FirstName . ' ' .
                  $log->patient->user->LastName
                : 'N/A';

            $caregiverName = $log->caregiver && $log->caregiver->user
                ? $log->caregiver->user->FirstName . ' ' .
                  $log->caregiver->user->LastName
                : 'N/A';

            $patientAppointments = $appointments->get($log->PatientID, collect());

            $doctorNames = $patientAppointments
                ->map(function ($appointment) {
                    if ($appointment->employee && $appointment->employee->user) {
                        return $appointment->employee->user->FirstName . ' ' .
                               $appointment->employee->user->LastName;
                    }

                    return null;
                })
                ->filter()
                ->unique()
                ->values()
                ->implode(', ');

            $appointmentStatuses = $patientAppointments
                ->map(function ($appointment) {
                    return $appointment->AppointmentStatus ?? 'Appointment found';
                })
                ->unique()
                ->values()
                ->implode(', ');

            $records[] = [
                'patient_name' => $patientName,
                'doctor_name' => $doctorNames ?: 'No appointment',
                'doctor_appointment' => $appointmentStatuses ?: 'No appointment',
                'caregiver_name' =>$caregiverName,
                'morning_medicine' => $morningMedicine,
                'afternoon_medicine' => $afternoonMedicine,
                'night_medicine' =>$nightMedicine,
                'breakfast' => $breakfast,
                'lunch' => $lunch,
                'dinner' => $dinner
            ];
        }

        return response()->json($records);
    }
}
