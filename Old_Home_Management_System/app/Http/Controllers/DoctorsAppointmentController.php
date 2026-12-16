<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Employees;

class DoctorsAppointmentController extends Controller
{
    public function index()
    {
        return view('layouts.doctors_appointment');
    }

    public function getAvailableDoctors(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $doctors = Employees::with('user')
            ->whereHas('user.role', function ($query) {
                $query->where('RoleName', 'Doctor');
            })
            ->get();

        $doctors = $doctors->map(function ($employee) {
            return [
                'id' => $employee->EmployeeID,
                'name' => $employee->user->FirstName . ' ' . 
                          $employee->user->LastName
            ];
        });

        return response()->json($doctors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'PatientID' => 'required|exists:patients,PatientID',
            'DoctorID' => 'required|exists:employees,EmployeeID',
            'AppointmentDate' => 'required|date'
        ]);

        $isDoctor = Employees::where('EmployeeID', $validated['DoctorID'])
            ->whereHas('user.role', function ($query) {
                $query->where('RoleName', 'Doctor');
            })
            ->exists();

        if (!$isDoctor) {
            return response()->json([
                'message' => 'The selected employee is not a doctor.'
            ], 422);
        }

        Appointment::create([
            'PatientID' => $validated['PatientID'],
            'DoctorID' => $validated['DoctorID'],
            'AppointmentDate' => $validated['AppointmentDate'],
            'AppointmentStatus' => 'Scheduled'
        ]);

        return response()->json([
            'message' => 'Appointment successfully created!'
        ]);
    }
}
