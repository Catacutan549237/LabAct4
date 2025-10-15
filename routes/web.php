<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('welcome'); 
});


Route::get('/register', [RegistrationController::class, 'showForm'])->name('registration.form');


Route::post('/register', [RegistrationController::class, 'submitForm'])->name('registration.submit');

Route::get('/', function () {
    return view('welcome');
});

