<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientBalance;
use App\Models\Payment;
use App\Models\Appointment;
use App\Models\PatientMediation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    //Display Payment Page
    public function index() 
    {
        return view('layouts.payment');
    }

    //Retrieve patient's current balance
    public function getPatientBalance(int $id)
    {
        $patient = Patient::with('patientBalance')->find($id);

        if (!$patient || !$patient->patientBalance) {
            return response()->json([
                'message' => 'Patient not found or balance does not exist.'
            ], 404);
        }

        return response()->json([
            'total_due' => $patient->patientBalance->TotalDue
        ]);
    }

    //Calculate new charges without saving them
    public function updateBilling(Request $request) 
    {
        $validated = $request->validate([
            'patientID' => 'required|integer|exists:patients,PatientID'
        ]);

        $patientID = $validated['patientID'];

        $balance =  PatientBalance::where('PatientID', $patientID)->first();

        if (!$balance) {
            return response()->json([
                'message' => 'Patient balance not found.'
            ], 404);
        }

        $lastUpdated = Carbon::parse($balance->LastUpdated);
        $today = Carbon::today();

        $charges = $this->calculateCharges(
            $patientID,
            $lastUpdated,
            $today
        );

        return response()->json([
            'new_charges' => $charges,
            'billing_date' => $today->toDateString()
        ]);
    }

    //Confirm and save the new charges
    public function submitBilling(Request $request)
    {
        $validated = $request->validate([
            'patientID' => 'required|integer|exists:patients,PatientID',
            'billingDate' => 'required|date'
        ]);

        $result = DB::transaction(function () use ($validated) {
            $patientID = $validated['patientID'];

            $balance = PatientBalance::where('PatientID', $patientID)
                ->lockForUpdate()
                ->first();

            if (!$balance) {
                abort(404, 'Patient balance not found.');
            }

            $today = Carbon::today();

            if ($validated['billingDate'] !== $today->toDateString()) {
                abort(422, 'Please calculate the charges again.');
            }

            $lastUpdated = Carbon::parse($balance->LastUpdated);

            $newCharges = $this->calculateCharges(
                $patientID,
                $lastUpdated,
                $today
            );

            if ($newCharges <= 0) {
                abort(422, 'There are no new charges to save.');
            }

            $balance->TotalDue += $newCharges;

            $balance->LastUpdated = $today->toDateString();

            $balance->save();

            return [
                'total_due' => $balance->TotalDue,
                'new_charges' => $newCharges
            ];
        });

        return response()->json([
            'message' => 'Patient balance successfully updated.',
            'total_due' => $result['total_due'],
            'new_charges' => $result['new_charges']
        ]);
    }

    //Calculate all billing charges
    private function calculateCharges(int $patientID, Carbon $lastUpdated, Carbon $today)
    {
        $days = max(
            0,
            $lastUpdated->copy()->startOfDay()
                ->diffInDays($today->copy()->startOfDay())
        );

        $dailyCharges = $days * 10;

        $appointmentCount = Appointment::where('PatientID', $patientID)
            ->where('AppointmentStatus', 'Completed')
            ->whereDate('AppointmentDate', '>', $lastUpdated->toDateString())
            ->whereDate('AppointmentDate', '<=', $today->toDateString())
            ->count();

        $appointmentCharges = $appointmentCount * 50;

        $months = (($today->year - $lastUpdated->year) * 12)
            + ($today->month - $lastUpdated->month);

        $medicationCount = PatientMediation::where('PatientID', $patientID)
            ->where('IsActive', true)
            ->count();

        $medicationCharges = max(0, $months) * $medicationCount * 5;

        return $dailyCharges
            + $appointmentCharges
            + $medicationCharges;
    }
}
