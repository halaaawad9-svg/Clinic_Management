<?php

namespace App\Http\Controllers\Api\Patient\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Patient\Auth\RegisterRequest as AuthRegisterRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(AuthRegisterRequest $request){
$data=$request->validated();
$patient=Patient::create($data);
$token=$patient->createToken('patient')->plainTextToken;
return response()->json([
'user'=>new PatientResource($patient),
'access_token'=>$token

]);
    }
}
