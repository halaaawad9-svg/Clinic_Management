<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController as AdminAuthController;
use App\Http\Controllers\Api\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Api\Admin\DoctorController;
use App\Http\Controllers\Api\Admin\PatientController;
use App\Http\Controllers\Api\Admin\SpecializationController;

// Patient
use App\Http\Controllers\Api\Patient\Auth\AuthController as PatientAuthController;
use App\Http\Controllers\Api\Patient\AppointmentController as PatientAppointmentController;
use Illuminate\Http\Request;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Patient CRUD Operations
Route::apiResource('patients',PatientController::class);

//Authn functions
Route::post('/register',[PatientAuthController::class,'register']);
Route::post('/login',[AdminAuthController::class,'login']);
Route::post('/logout',[AdminAuthController::class,'logout'])->middleware('auth:admin-api,doctor-api,patient-api');
//Admin Functions
Route::prefix('admin')->middleware('auth:admin-api')->group(
    function(){
        //Doctor CRUD Operations
Route::apiResource('doctors',DoctorController::class);
//Specialization CRUD Operations
Route::apiResource('specializations',SpecializationController::class);
//Appointment CRUD Operations
Route::apiResource('appointments',AdminAppointmentController::class);
  }
);
Route::prefix('patient')->middleware('auth:patient-api')->group(
    function(){
//Appointment CRUD Operations
Route::post('/appointments',[PatientAppointmentController::class,'bookAppointment']);
  });