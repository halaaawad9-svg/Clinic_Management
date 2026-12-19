<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with(['doctor', 'patient'])->get();
        return response()->json(AppointmentResource::collection($appointments));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAppointmentRequest $request)
    {
        $data = $request->validated();
        //$data['status'] = $data['status'] ?? 'pending';
        $appointment = Appointment::create($data);
        return response()->json(new AppointmentResource($appointment->load(['doctor', 'patient'])), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $appointment = Appointment::with(['doctor', 'patient'])->findOrFail($id);
        return response()->json(new AppointmentResource($appointment));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAppointmentRequest $request, string $id)
    {
        $data = $request->validated();
        $appointment = Appointment::findOrFail($id);
        $appointment->update($data);
        return response()->json(new AppointmentResource($appointment->load(['doctor', 'patient'])));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return response()->json(['message' => 'appointment deleted successfully']);
    }
}
