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
            'RoleName' => 'required|string|max:255|unique:roles,RoleName',
            'AccessLevel' => 'required|integer|min:1|max:7'
        ]);

        $role = Role::create($validated);

        return response()->json([
            'message' => 'Role successfully created!',
            'role' => $role
        ], 201);
    }
}
