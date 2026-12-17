<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\SpecializationController as AdminSpecializationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Patient\Auth\AuthController as AuthAuthController;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Patient CRUD Operations
Route::apiResource('patients',PatientController::class);

//Authn functions
Route::post('/register',[AuthAuthController::class,'register']);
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
Route::apiResource('appointments',AppointmentController::class);
  }
);
