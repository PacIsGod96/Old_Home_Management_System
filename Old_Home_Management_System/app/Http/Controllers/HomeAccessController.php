<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\DailyLog;

class HomeAccessController extends Controller
{
    protected function requireRole(array $roles)
    {
        $user = User::with('role')->find(session('user_id'));

        abort_unless(
            $user && $user->IsApproved && $user->role,
            403
        );

        $role = strtolower(
            preg_replace('/[^a-zA-Z]/', '', $user->role->RoleName)
        );

        abort_unless(in_array($role, $roles, true), 403);

        return $user;
    }

    protected function fullName($user)
    {
        return $user ? $user->FirstName . ' ' . $user->LastName : null;
    }

    protected function dailyActivity($patientID, $date)
    {
        $appointments = Appointment::with('employee.user')
            ->where('PatientID', $patientID)
            ->whereDate('AppointmentDate', $date)
            ->get();

        $logs = DailyLog::with('caregiver.user')
            ->where('PatientID', $patientID)
            ->whereDate('LogDate', $date)
            ->get();

        if ($appointments->isEmpty() && $logs->isEmpty()) {
            return [];
        }

        $records = [];

        for ($i = 0; $i < max($appointments->count(), $logs->count()); $i++) {
            $appointment = $appointments->get($i);
            $log = $logs->get($i);

            $records[] = [
                'doctor_name' => $this->fullName($appointment?->employee?->user),
                'doctor_appointment' => $appointment?->AppointmentStatus,
                'caregiver_name' => $this->fullName($log?->caregiver?->user),
                'morning_medicine' => $this->medicineStatus($log?->MorningMedTaken),
                'afternoon_medicine' => $this->medicineStatus($log?->AfternoonMedTaken),
                'night_medicine' => $this->medicineStatus($log?->NightMedTaken),
                'breakfast' => $log?->Breakfast,
                'lunch' => $log?->Lunch,
                'dinner' => $log?->Dinner
            ];
        }

        return $records;
    }

    private function medicineStatus($value)
    {
        return $value === null ? null : ((bool) $value ? 'Yes' : 'No');
    }
}