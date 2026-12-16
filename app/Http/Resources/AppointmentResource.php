<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'patient_id' => $this->patient_id,
            'doctor' => $this->whenLoaded('doctor', fn () => $this->doctor->first_name . ' ' . $this->doctor->last_name),
            'patient' => $this->whenLoaded('patient', fn () => $this->patient->first_name . ' ' . $this->patient->last_name),
            'appointment_at' => $this->appointment_at,
            'status' => $this->status,
            'notes' => $this->notes,
        ];
    }
}
