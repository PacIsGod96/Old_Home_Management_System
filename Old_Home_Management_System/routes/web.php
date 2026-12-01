<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/register', function () {
    return view('layouts.register');
});

Route::get('/login', function () {
    return view('layouts.login');
});

Route::get('/additional_patient_info', function() {
    return view('layouts.additional_patient_info');
}); //->middleware('access:6');

Route::get('/caregiver', function () {
    return view('layouts.caregiverPage');
});
<<<<<<< HEAD


// Preview
Route::get('/roster', function () {
    return view('layouts.Roster');
});
=======
>>>>>>> c5ca0e324a0685cb581fe839681e311f6c42ac4b
