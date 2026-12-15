<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\RosterCaregiver;
use App\Models\DailyLog;

class CaregiverController extends HomeAccessController
{
    public function index() 
    {
        $user = $this->requireRole(['caregiver']);

        $today = now()->toDateString();

        $patientGroups = RosterCaregiver::where('CaregiverID', $user->UserID)
            ->whereHas('roster', function ($query) use ($today) {
                $query->whereDate('RosterDate', $today);
            })
            ->pluck('PatientGroup')
            ->unique();

        $patients = Patient::with('user')
            ->whereIn('PatientGroup', $patientGroups)
            ->get();

        $logs = DailyLog::where('CaregiverID', $user->UserID)
            ->whereDate('LogDate', $today)
            ->whereIn('PatientID', $patients->pluck('PatientID'))
            ->get()
            ->keyBy('PatientID');

        foreach ($patients as $patient) {
            $patient->dailyLog = $logs->get($patient->PatientID);
        }

        return view('layouts.caregiverPage', compact('patients'));
    }
}
