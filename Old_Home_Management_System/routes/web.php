<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\AdditionalPatientInfoController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NewRosterController;
use App\Http\Controllers\DoctorsAppointmentController;
use App\Http\Controllers\AdminsReportController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('home');
});

// REGISTER PAGE
Route::get('/register', [RegisterController::class, 'showRegister']);
Route::post('/register', [RegisterController::class, 'register']);

// LOGIN PAGE
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

//Additional Patient Information
Route::get('/additional_patient_info', [AdditionalPatientInfoController::class, 'index']);
    //->middleware('access:6');

Route::get('/patients/{patientID}', [AdditionalPatientInfoController::class, 'findPatient']);
    //->middleware('access:6');

Route::get('/caregiver', function () {
    return view('layouts.caregiverPage');
});

// Preview
Route::get('/roster', function () {
    return view('layouts.Roster');
});

//Doctors Appointment
Route::get('/doctors_appointment', [DoctorsAppointmentController::class, 'index']);
    //->middleware('access:6');

Route::get('/available-doctors', [DoctorsAppointmentController::class, 'getAvailableDoctors']);
    //->middleware('access:6');

Route::post('/doctors_appointment', [DoctorsAppointmentController::class, 'store']);
    //->middleware('access:6');

//Roll Assignment
Route::get('/role_assignment', [RoleController::class, 'index']);
    //->middleware('access:7');

Route::post('/role_assignment', [RoleController::class, 'store']); 
    //->middleware('access:7');

//Registration Approval
Route::get('/registration_approval', [RegistrationApprovalController::class, 'index']); 
    //->middleware('access:6);

Route::get('/pending_registrations', [RegistrationApprovalController::class, 'pendingRegistrations']);
    //->middleware('access:6');

Route::post('registration_approval', [RegistrationApprovalController::class, 'store']);
    //->middleware('access:6');

Route::get('/doctors_home', function() {
    return view('layouts.doctors_home');
}); //->middleware('access:6');

Route::get('/patients', function() {
    return view('layouts.patients');
}); //->middleware('access:6');

Route::get('/patient_of_doctor', function() {
    return view('layouts.patient_of_doctor');
}); //->middleware('access:6');

//Payment
Route::get('/payment', [PaymentController::class, 'index']); 
    //->middleware('access:7');

Route::get('/payment/patient/{id}', [PaymentController::class, 'getPatientBalance']);
    //->middleware('access:7');

Route::post('/payment/update-billing', [PaymentController::class, 'updateBilling']);
    //->middleware('access:7');

Route::post('/payment/submit-billing', [PaymentController::class, 'submitBilling']);
    //->middleware('access:7');

//New Roster
Route::get('/new_roster', [NewRosterController::class, 'index']); 
    //->middleware('access:6');

Route::get('/new_roster/available-employees', [NewRosterController::class, 'getAvailableEmployees']);
    //->middleware('access:6');

Route::post('/new_roster', [NewRosterController::class, 'store']);
    //->middleware('access:6');

//Employees
Route::get('/employees', [EmployeeController::class, 'index']); 
    //->middleware('access:6');

Route::get('/employees/list', [EmployeeController::class, 'getEmployees']);
    //->middleware('access:6');

Route::post('/employees/salary', [EmployeeController::class, 'updateSalary']);
    //->middleware('access:7');

Route::get('/patients', function() {
    return view('layouts.patients');
}); //->middleware('access:6');

Route::get('/familymember_home', function() {
    return view('layouts.familymember_home');
}); //->middleware('access:6');

//Admins Report
Route::get('/admins_report', [AdminsReportController::class, 'index']); 
    //->middleware('access:6')

Route::get('/admins_report/missed-activity', [AdminsReportController::class, 'getMissedActivity']);
    //->middleware('access:6')
