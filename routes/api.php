<?php

use App\Http\Admin\Controllers\AppointmentController as ControllersAppointmentController;
use App\Http\Admin\Controllers\PatientController as ControllersPatientController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Patient\Auth\AuthController as PatientAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Patient CRUD Operations
Route::apiResource('patients',ControllersPatientController::class);

//Authn functions
Route::post('/register',[PatientAuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:admin-api,doctor-api,patient-api');
//Admin Functions
Route::prefix('admin')->middleware('auth:admin-api')->group(
    function(){
        //Doctor CRUD Operations
Route::apiResource('doctors',DoctorController::class);
//Specialization CRUD Operations
Route::apiResource('specializations',SpecializationController::class);
//Appointment CRUD Operations
Route::apiResource('appointments',ControllersAppointmentController::class);
  }
);
