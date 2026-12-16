<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'specialization_id'=>$this->specialization_id,
'first_name'=>$this->first_name,
'last_name'=>$this->last_name,
'phone'=>$this->phone,
'email'=>$this->email,
'password'=>$this->password,
'is_active'=>$this->is_active
        ];
    }
}
