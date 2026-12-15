<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Show the login page (matches resources/views/layouts/Login.blade.php)
    public function showLogin()
    {
        return view('layouts.Login');
    }

    // Handle POST /login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Join users with roles to get RoleName and AccessLevel
        $user = DB::table('users')
            ->join('roles', 'users.RoleID', '=', 'roles.RoleID')
            ->select('users.*', 'roles.RoleName', 'roles.AccessLevel')
            ->where('users.Email', $request->email)
            ->first();

        // 1. Check email & password (supports hashed or plain-text test rows)
        if (!$user || (!Hash::check($request->password, $user->Password) && $request->password !== $user->Password)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        // 2. Check if Admin/Supervisor has approved the account
        if (!$user->IsApproved) {
            return back()->withErrors(['email' => 'Your account is still pending approval.'])->withInput();
        }

        // 3. Store session values expected by CheckAccessLevel.php and header_footer.blade.php
        session([
            'user_id' => $user->UserID,
            'user_name' => $user->FirstName . ' ' . $user->LastName,
            'role' => $user->RoleName,
            'access_level' => $user->AccessLevel,
        ]);

        // 4. Redirect to the matching route in routes/web.php
        return match ($user->RoleName) {
            'Admin', 'Supervisor' => redirect('/roster'),
            'Doctor' => redirect('/doctors_home'),
            'Caregiver' => redirect('/caregiver'),
            'Patient' => redirect('/PatientsHome'),
            'Family Member' => redirect('/familymember_home'),
            default => redirect('/'),
        };
    }

    // Handle GET /logout
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }
}