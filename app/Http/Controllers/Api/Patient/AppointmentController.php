<?php

namespace App\Http\Controllers\Api\Patient;

use App\Enums\AppointmentStatusEnum;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pateint\BookAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
 public function bookAppointment(BookAppointmentRequest $request){
    
$data=$request->validated();
$doctor=Doctor::where('id',$data['doctor_id'])->where('is_active',true)->first();
if(!$doctor){
    return response()->json(
[
                'message' => 'Doctor not found or inactive.',
            ], 404);
}
$existingAppointment=$doctor->appointments()
->where('appointment_at',$data['appointment_at'])
->where('status','!=', AppointmentStatusEnum::CANCELLED->value)->first();
if ($existingAppointment) {
            return response()->json([
                'message' => 'The doctor is already booked for this time slot.',
            ], 409);
            }
$data['patient_id']=Auth::user()->id;
$data['status']=AppointmentStatusEnum::PENDING->value;
$appointment=Appointment::create($data);
return new AppointmentResource($appointment->load(['doctor.specialization', 'patient']));
    }
}
