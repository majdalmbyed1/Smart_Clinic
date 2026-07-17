<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appointment_date' => $this->appointment_date?->toIso8601String(),
            'status' => $this->status,
            'doctor_notes' => $this->doctor_notes,
            'patient' => $this->patient ? [
                'id' => $this->patient->id,
                'full_name' => $this->patient->full_name,
            ] : null,
            'doctor' => $this->doctor ? [
                'id' => $this->doctor->id,
                'full_name' => $this->doctor->user?->full_name,
                'specialty' => $this->doctor->specialty ? $this->doctor->specialty->name : null,
            ] : null,
        ];
    }
}
