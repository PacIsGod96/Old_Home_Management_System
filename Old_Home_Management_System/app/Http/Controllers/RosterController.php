<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roster;
use App\Models\RosterCaregiver;
use App\Models\Employees;

class RosterController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        $roster = Roster::whereDate('RosterDate', $date)->first();

        $supervisor =null;
        $doctor = null;
        $caregivers = collect();

        if ($roster) {
            $supervisor = Employees::with('user')
                ->find($roster->SupervisorID);

            $doctor = Employees::with('user')
                ->find($roster->DoctorID);

            $caregivers = RosterCaregiver::with('employee.user')
                ->where('RosterID', $roster->RosterID)
                ->get();
        }

        return view('layouts.Roster', compact(
            'date',
            'roster',
            'supervisor',
            'doctor',
            'caregivers'
        ));
    }
}
