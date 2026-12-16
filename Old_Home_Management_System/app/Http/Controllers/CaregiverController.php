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

    public function store(\Illuminate\Http\Request $request)
    {
        $user = $this->requireRole(['caregiver']);

        $today = now()->toDateString();

        $patientGroups = RosterCaregiver::where('CaregiverID', $user->UserID)
            ->whereHas('roster', function ($query) use ($today) {
                $query->whereDate('RosterDate', $today);
            })
            ->pluck('PatientGroup')
            ->unique();

        $patients = Patient::whereIn('PatientGroup', $patientGroups)
            ->get();

        foreach ($patients as $patient) {
            $log = DailyLog::firstOrNew([
                'PatientID' => $patient->PatientID,
                'LogDate' => $today
            ]);

            $log->CaregiverID = $user->UserID;
            $log->MorningMedTaken = $request->input("logs.{$patient->PatientID}.morning_med", 0);
            $log->AfternoonMedTaken = $request->input("logs.{$patient->PatientID}.afternoon_med", 0);
            $log->NightMedTaken = $request->input("logs.{$patient->PatientID}.night_med", 0);
            $log->Breakfast = $request->input("logs.{$patient->PatientID}.breakfast", 0);
            $log->Lunch = $request->input("logs.{$patient->PatientID}.lunch", 0);
            $log->Dinner = $request->input("logs.{$patient->PatientID}.dinner", 0);

            $log->save();
        }

        return redirect('/caregiver')->with('success', 'Daily checklist successfully saved!');
    }
}
