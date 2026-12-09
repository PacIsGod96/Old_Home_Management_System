<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employees;
use App\Models\Patient;
use App\Models\Roster;
use App\Models\RosterCaregiver;

class NewRosterController extends Controller
{
    public function index()
    {
        return view('layouts.new_roster');
    }

    public function getAvailableEmployees(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date'
        ]);

        $date = $validated['date'];

        $supervisors = Employees::with('user')
            ->whereHas('user.role', function ($query) {
                $query->where('RoleName', 'Supervisor');
            })
            ->whereDoesntHave('rosterSupervisor', function($query) use ($date) {
                $query->whereHas('roster', function($rosterQuery) use ($date) {
                    $rosterQuery->whereDate('RosterDate', $date);
                });
            })
            ->whereDoesntHave('rosterDoctor', function ($query) use ($date) {
                $query->whereHas('roster', function ($rosterQuery) use ($date) {
                    $rosterQuery->whereDate('RosterDate', $date);
                });
            })
            ->get();

        $doctors = Employees::with('user')
            ->whereHas('user.role', function ($query) {
                $query->where('RoleName', 'Doctor');
            })
            ->whereDoesntHave('rosterSupervisor', function($query) use ($date) {
                $query->whereHas('roster', function($rosterQuery) use ($date) {
                    $rosterQuery->whereDate('RosterDate', $date);
                });
            })
            ->whereDoesntHave('rosterDoctor', function ($query) use ($date) {
                $query->whereHas('roster', function ($rosterQuery) use ($date) {
                    $rosterQuery->whereDate('RosterDate', $date);
                });
            })
            ->get();

        $caregivers = Employees::with('user')
            ->whereHas('user.role', function ($query) {
                $query->where('RoleName', 'Caregiver');
            })
            ->whereDoesntHave('rosterCaregiver', function ($query) use ($date) {
                $query->whereHas('roster', function ($rosterQuery) use ($date) {
                    $rosterQuery->whereDate('RosterDate', $date);
                });
            })
            ->get();

        $formatEmployees = function ($employees) {
            return $employees->map(function ($employee) {
                return [
                    'id' => $employee->EmployeeID,
                    'name' => $employee->user->FirstName . " " . 
                              $employee->user->LastName
                ];
            });
        };

        return response()->json([
            'supervisors' => $formatEmployees($supervisors),
            'doctors' => $formatEmployees($doctors),
            'caregivers' => $formatEmployees($caregivers)
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'supervisor' => 'required|integer|exists:employees,EmployeeID',
            'doctor' => 'required|integer|exists:employees,EmployeeID',
            'caregiver1' => 'required|integer|exists:employees,EmployeeID',
            'caregiver2' => 'required|integer|exists:employees,EmployeeID',
            'caregiver3' => 'required|integer|exists:employees,EmployeeID',
            'caregiver4' => 'required|integer|exists:employees,EmployeeID'
        ]);

        $date = $validated['date'];
        $supervisorID = $validated['supervisor'];
        $doctorID = $validated['doctor'];

        $caregiverIDs = [
            $validated['caregiver1'],
            $validated['caregiver2'],
            $validated['caregiver3'],
            $validated['caregiver4']
        ];

        if (count(array_unique($caregiverIDs)) !== 4) {
            return response()->json([
                'message' => 'You cannot select the same caregiver more than once.'
            ], 422);
        }

        if (!$this->employeeHasRole($supervisorID, 'Supervisor')) {
            return response()->json([
                'message' => 'The selected supervisor is invalid.'
            ], 422);
        }

        if (!$this->employeeHasRole($doctorID, 'Doctor')) {
            return response()->json([
                'message' => 'The selected doctor is invalid.'
            ], 422);
        }

        foreach ($caregiverIDs as $caregiverID) {
            if (!$this->employeeHasRole($caregiverID, 'Caregiver')) {
                return response()->json([
                    'message' => 'One of the selected caregivers is invalid.'
                ], 422);
            }
        }

        $staffAlreadyAssigned = Roster::whereDate('RosterDate', $date)
            ->where(function ($query) use ($supervisorID, $doctorID) {
                $query->whereIn('SupervisorID', [$supervisorID, $doctorID])
                    ->orWhereIn('DoctorID', [$supervisorID, $doctorID]);
            })
            ->exists();

        if ($staffAlreadyAssigned) {
            return response()->json([
                'message' => 'The supervisor or doctor is already assigned to a roster n this date.'
            ], 422);
        }

        $caregiverAlreadyAssigned = RosterCaregiver::whereIn(
            'CaregiverID',
            $caregiverIDs
        )
        ->whereHas('roster', function ($query) use ($date) {
            $query->whereDate('RosterDate', $date);
        })
        ->exists();

        if ($caregiverAlreadyAssigned) {
            return response()->json([
                'message' => 'One of the selected caregivers is already assigned on this date.'
            ], 422);
        }

        $groups = Patient::whereNotNull('PatientGroup')
            ->where('PatientGroup', '!=', '')
            ->distinct()
            ->pluck('PatientGroup')
            ->toArray();

        if (count($groups) < 4) {
            return response()->json([
                'message' => 'There must be at least four different patient groups to create this roster.'
            ], 422);
        }

        shuffle($groups);

        DB::transaction(function () use (
            $date,
            $supervisorID,
            $doctorID,
            $caregiverIDs,
            $groups
        ) {
            $roster = Roster::create([
                'RosterDate' => $date,
                'SupervisorID' => $supervisorID,
                'DoctorID' => $doctorID
            ]);

            foreach ($caregiverIDs as $index => $caregiverID) {
                RosterCaregiver::create([
                    'RosterID' => $roster->RosterID,
                    'CaregiverID' => $caregiverID,
                    'PatientGroup' => $groups[$index]
                ]);
            }
        });

        return response()->json([
            'message' => 'Roster successfully created.'
        ], 201);
    }

    private function employeeHasRole(int $employeeID, string $roleName): bool
    {
        return Employees::where('EmployeeID', $employeeID)
            ->whereHas('user.role', function ($query) use ($roleName) {
                $query->where('RoleName', $roleName);
            })
            ->excits();
    }
}
