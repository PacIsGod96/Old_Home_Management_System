<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Approval;
use Illuminate\Support\Facades\DB;

class RegistrationApprovalController extends Controller
{
    //Display the Registration Approval page
    public function index() 
    {
        return view('layouts.registration_approval');
    }

    //Retrieve the people awaiting approval
    public function pendingRegistrations() 
    {
        $registrations = Approval::with([
            'userNeedingApproved.role'
        ])
        ->whereNull('IsApproved')
        ->get();

        $results = $registrations->map(function ($approval) {
            $user = $approval->userNeedingApproved;

            return [
                'id' => $approval->ApprovalID,
                'name' => $user->FirstName . ' ' . $user->LastName,
                'role' => $user->role->RoleName
            ];
        });

        return response()->json($results);
    }

    //Process the Admin's decision
    public function store(Request $request)
    {
        $validated = $request->validate([
            'decisions' => 'required|array|min:1',
            'decisions.*.id' => 'required|integer|distinct|exists:approval,ApprovalID',
            'decisions.*.approved' => 'required|boolean'
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['decisions'] as $decision) {
                $approval = Approval::findORFail($decision['id']);

                if ($approval->IsApproved !== null) {
                    continue;
                }

                $approval->IsApproved = $decision['approved'];
                $approval->ApprovedBy = session('user_id');
                $approval->ApproveDate = now();
            }
        });

        return response()->json([
            'message' => 'Registration decisions succesfully submitted!'
        ]);
    }
}
