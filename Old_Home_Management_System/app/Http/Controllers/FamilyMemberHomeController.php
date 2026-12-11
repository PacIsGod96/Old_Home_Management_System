<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class FamilyMemberHomeController extends HomeAccessController
{
    public function index()
    {
        $this->requireRole(['familymember', 'family']);
        return view('layouts.familymember_home');
    }

    public function patientActivity(Request $request)
    {
        $this->requireRole(['familymember', 'family']);
        $validated = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'patientID' => 'required|integer',
            'family_code' => 'required|string|max:255'
        ]);
        $patient = Patient::find($validated['patientID']);
        abort_unless($patient && (string) $patient->FamilyCode !== '' &&
            hash_equals((string) $patient->FamilyCode, $validated['family_code']), 403, 'Invalid patient ID or family code.');
        return response()->json($this->dailyActivity($patient->PatientID, $validated['date']));
    }
}
