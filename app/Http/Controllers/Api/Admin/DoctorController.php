<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Resources\DoctorResource;
use App\Models\Admin;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors=Doctor::all();
return response()->json(DoctorResource::collection($doctors));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDoctorRequest $request)
    {
        $data = $request->validated();
      //  $data['password'] = Hash::make($data['password']);
        $doctor = Doctor::create($data);
        return response()->json(new DoctorResource($doctor), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return response()->json(new DoctorResource($doctor));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreDoctorRequest $request, string $id)
    {
        $data = $request->validated();
       // $data['password'] = Hash::make($data['password']);
        $doctor = Doctor::findOrFail($id);
        $doctor->update($data);
        return response()->json(new DoctorResource($doctor));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return response()->json(['message' => 'doctor deleted successfully']);
    }
    
}

