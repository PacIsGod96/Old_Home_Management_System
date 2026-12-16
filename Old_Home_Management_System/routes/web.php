<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\DoctorHomeController;
use App\Http\Controllers\PatientsOfDoctorController;
use App\Http\Controllers\PatientHomeController;
use App\Http\Controllers\FamilyMemberHomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\AdditionalPatientInfoController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NewRosterController;
use App\Http\Controllers\DoctorsAppointmentController;
use App\Http\Controllers\AdminsReportController;
use App\Http\Controllers\CaregiverController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RosterController;
use App\Models\Roster;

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

// Additional Patient Information
Route::get('/additional_patient_info', [AdditionalPatientInfoController::class, 'index']);
//->middleware('access:6');

// Caregiver
Route::get('/caregiver', [CaregiverController::class, 'index']);
Route::post('/caregiver/logs', [CaregiverController::class, 'store']);

// Roster
Route::get('/roster', [RosterController::class, 'index']);

//Doctors Appointment
Route::get('/doctors_appointment', [DoctorsAppointmentController::class, 'index']);
    //->middleware('access:6');

Route::get('/available-doctors', [DoctorsAppointmentController::class, 'getAvailableDoctors']);
    //->middleware('access:6');

Route::post('/doctors_appointment', [DoctorsAppointmentController::class, 'store']);
    //->middleware('access:6');

// Role Assignment
Route::get('/role_assignment', [RoleController::class, 'index']);
//->middleware('access:7');

Route::post('/role_assignment', [RoleController::class, 'store']);
//->middleware('access:7');

// Registration Approval
Route::get('/registration_approval', [RegistrationApprovalController::class, 'index']);
//->middleware('access:6');

Route::get('/pending_registrations', [RegistrationApprovalController::class, 'pendingRegistrations']);
//->middleware('access:6');

Route::post('/registration_approval', [RegistrationApprovalController::class, 'store']);
//->middleware('access:6');

// Payment
Route::get('/payment', [PaymentController::class, 'index']);
//->middleware('access:7');

Route::get('/payment/patient/{id}', [PaymentController::class, 'getPatientBalance']);
//->middleware('access:7');

Route::post('/payment/update-billing', [PaymentController::class, 'updateBilling']);
//->middleware('access:7');

Route::post('/payment/submit-billing', [PaymentController::class, 'submitBilling']);
//->middleware('access:7');

// New Roster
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

// Patients
Route::get('/patients', [PatientsController::class, 'index']);

Route::get('/patients/patient-list', [PatientsController::class, 'patientList']);

Route::get('/patients/{patientID}', [AdditionalPatientInfoController::class, 'findPatient']);
//->middleware('access:6');

// Doctor's Home
Route::get('/doctors_home', [DoctorHomeController::class, 'index']);

Route::get('/doctors_home/old-appointments', [DoctorHomeController::class, 'oldAppointments']);

Route::get('/doctors_home/upcoming-appointments', [DoctorHomeController::class, 'upcomingAppointments']);

Route::post('/doctor_home/mark-as-seen', [DoctorHomeController::class, 'markAsSeen']);

// Patient of Doctor
Route::get('/patient_of_doctor', [PatientsOfDoctorController::class, 'index']);

Route::get('/patient_of_doctor/prescriptions', [PatientsOfDoctorController::class, 'prescriptions']);

Route::post('/patient_of_doctor/save-prescription', [PatientsOfDoctorController::class, 'store']);

// Patient's Home
Route::get('/PatientsHome', [PatientHomeController::class, 'index']);

Route::get('/PatientsHome/patient-activity', [PatientHomeController::class, 'patientActivity']);

// Family Member's Home
Route::get('/familymember_home', [FamilyMemberHomeController::class, 'index']);

Route::post('/familymember_home/patient-activity', [FamilyMemberHomeController::class, 'patientActivity'])
    ->middleware('throttle:10,1');

// Compatibility with previous JavaScript endpoints
Route::get('/doctor_home', [DoctorHomeController::class, 'index']);

Route::get('/doctor_home/old-appointments', [DoctorHomeController::class, 'oldAppointments']);

Route::get('/doctor_home/upcoming-appointments', [DoctorHomeController::class, 'upcomingAppointments']);

Route::get('/patients_of_doctor', [PatientsOfDoctorController::class, 'index']);

Route::get('/patients_of_doctor/prescriptions', [PatientsOfDoctorController::class, 'prescriptions']);

Route::post('/patients_of_doctor/save-prescription', [PatientsOfDoctorController::class, 'store']);

Route::get('/patient_home', [PatientHomeController::class, 'index']);

Route::get('/patient_home/patient-activity', [PatientHomeController::class, 'patientActivity']);

Route::get('/family_member_home', [FamilyMemberHomeController::class, 'index']);

Route::post('/family_member_home/patient-activity', [FamilyMemberHomeController::class, 'patientActivity'])
    ->middleware('throttle:10,1');
//Admins Report
Route::get('/admins_report', [AdminsReportController::class, 'index']); 
    //->middleware('access:6')

Route::get('/admins_report/missed-activity', [AdminsReportController::class, 'getMissedActivity']);
    //->middleware('access:6')
