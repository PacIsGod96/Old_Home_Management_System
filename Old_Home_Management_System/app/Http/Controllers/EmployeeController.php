<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employees;
use App\Models\User;

class EmployeeController extends Controller
{
    //Get the employees page 
    public function index()
    {
        $currentUser = User::with('role')->find(session('user_id'));

        $canChangeSalary = $currentUser->role->AccessLevel >= 7;

        return view('layouts.employees', compact('canChangeSalary'));
    }

    //get all current employees
    public function getEmployees(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $employees = Employees::whereHas('user', function ($query) {
            $query->where('IsApproved', true);
        })
        ->with('user.role')
        ->get()
        ->map(function ($employee) {
            $user = $employee->user;

            return [
                'id' => $employee->EmployeeID,
                'name' => $user
                    ? $user->FirstName . ' ' . $user->LastName
                    : 'N/A',
                'role' => $user && $user->role
                    ? $user->role->RoleName
                    : 'N/A',
                'salary' => $employee->Salary
            ];
        });

        switch ($filter) {
            case 'id':
                $employees = $employees->sortBy('id');
                break;
                
            case 'name':
                $employees = $employees->sortBy('name');
                break;

            case 'role':
                $employees = $employees->sortBy('role');
                break;

            case 'salary':
                $employees = $employees->sortBy('salary');
                break;
        }   

        return response()->json($employees->values());
    }

    //save the new salary if changed
    public function updateSalary(Request $request)
    {
        $validated = $request->validate([
            'EmployeeID' => 'required|exists:employees,EmployeeID',
            'Salary' => 'required|numeric|min:0'
        ]);

        $employee = Employees::find($validated['EmployeeID']);

        $employee->update([
            'Salary' => $validated['Salary']
        ]);

        return response()->json([
            'message' => 'Employee salary successfully updated.'
        ]);
    }
}
