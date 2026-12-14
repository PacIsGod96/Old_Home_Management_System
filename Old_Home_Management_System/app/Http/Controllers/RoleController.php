<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    //Display the Role Assignment page
    public function index()
    {
        return view('layouts.role_assignment');
    }
    
    //Create a new role
    public function store(Request $request)
    {
        $validated = $request->validate([
            'RoleName' => 'required|string|exists:roles,RoleName',
            'AccessLevel' => 'required|integer|min:1|max:7'
        ]);

        $role = Role::where('RoleName', $validated['RoleName'])->firstOrFail();

        if ($role->RoleName === 'Admin') {
            return response()->json([
                'message' => 'The admin access level cannot be changed.'
            ], 403);
        }
        $role->AccessLevel = $validated['AccessLevel'];
        $role->save();

        return response()->json([
            'message' => 'Role access level successfully updated!',
            'role' => $role
        ]);
    }
}
