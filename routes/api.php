<?php

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SpecializationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//Specialization CRUD Operations
Route::get('/specializations',[SpecializationController::class,'index']);
Route::post('/specializations',[SpecializationController::class,'store']);
Route::get('/specializations/{id}',[SpecializationController::class,'show']);
Route::put('/specializations/{id}',[SpecializationController::class,'update']);
Route::delete('/specializations/{id}',[SpecializationController::class,'destroy']);
//Doctor CRUD Operations
Route::get('/doctors',[DoctorController::class,'index']);
Route::post('/doctors',[DoctorController::class,'store']);
Route::get('/doctors/{id}',[DoctorController::class,'show']);
Route::put('/doctors/{id}',[DoctorController::class,'update']);
Route::delete('/doctors/{id}',[DoctorController::class,'destroy']);
//Patient CRUD Operations
Route::get('/patients',[PatientController::class,'index']);
Route::post('/patients',[PatientController::class,'store']);
Route::get('/patients/{id}',[PatientController::class,'show']);
Route::put('/patients/{id}',[PatientController::class,'update']);
Route::delete('/patients/{id}',[PatientController::class,'destroy']);
//Appointment CRUD Operations
Route::get('/appointments',[AppointmentsController::class,'index']);
Route::post('/appointments',[AppointmentsController::class,'store']);
Route::get('/appointments/{id}',[AppointmentsController::class,'show']);
Route::put('/appointments/{id}',[AppointmentsController::class,'update']);
Route::delete('/appointments/{id}',[AppointmentsController::class,'destroy']);
//Authn functions
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:admin-api,doctor-api,patient-api');