<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show registration form
    public function showRegister()
    {
        return view('layouts.register');
    }

    // Handle POST /register
    public function register(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,Email',
            'phone' => 'required|string|max:255',
            'password' => 'required|string|min:4',
            'dob' => 'required|date',
            'family_code' => 'required_if:role,Patient|nullable|string|max:255',
            'emergency_contact_name' => 'required_if:role,Patient|nullable|string|max:255',
            'emergency_contact' => 'required_if:role,Patient|nullable|string|max:255',
            'emergency_contact_relation' => 'required_if:role,Patient|nullable|string|max:255',
        ]);

        // Look up RoleID from roles table (creates it automatically if roles table isn't seeded yet)
        $role = DB::table('roles')->where('RoleName', $request->role)->first();

        if (!$role) {
            $defaultLevels = [
                'Admin' => 7,
                'Supervisor' => 6,
                'Doctor' => 5,
                'Caregiver' => 4,
                'Employee' => 3,
                'Patient' => 2,
                'Family Member' => 1,
            ];

            $roleId = DB::table('roles')->insertGetId([
                'RoleName' => $request->role,
                'AccessLevel' => $defaultLevels[$request->role] ?? 1,
            ]);
        } else {
            $roleId = $role->RoleID;
        }

        // Wrap inserts in a transaction so all related tables stay in sync
        DB::transaction(function () use ($request, $roleId) {
            // 1. Insert into users (IsApproved starts as false until Admin/Supervisor approves)
            $userId = DB::table('users')->insertGetId([
                'FirstName' => $request->name,
                'LastName' => $request->last_name,
                'Email' => $request->email,
                'Phone' => $request->phone,
                'Password' => Hash::make($request->password),
                'DOB' => $request->dob,
                'IsApproved' => false,
                'RoleID' => $roleId,
            ]);

            // 2. Insert pending record into approvals table
            DB::table('approvals')->insert([
                'ApproveDate' => null,
                'IsApproved' => null,
                'UserID' => $userId,
                'ApprovedBy' => null,
            ]);

            // 3. Insert into patients OR employees based on selected role
            if ($request->role === 'Patient') {
                DB::table('patients')->insert([
                    'PatientID' => $userId,
                    'FamilyCode' => $request->family_code,
                    'EmergencyContact' => $request->emergency_contact,
                    'EmergencyContactName' => $request->emergency_contact_name,
                    'RelationContact' => $request->emergency_contact_relation,
                    'PatientGroup' => 'Unassigned',
                    'AdmissionDate' => date('Y-m-d'),
                ]);
            } elseif (in_array($request->role, ['Admin', 'Supervisor', 'Doctor', 'Caregiver', 'Employee'])) {
                DB::table('employees')->insert([
                    'EmployeeID' => $userId,
                    'Salary' => 0,
                ]);
            }
        });

        return redirect('/login')->withErrors([
            'email' => 'Registration submitted! Please wait for Admin or Supervisor approval before logging in.',
        ]);
    }
}