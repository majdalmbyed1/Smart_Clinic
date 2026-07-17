<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class BookAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $dateTime = Carbon::createFromFormat('Y-m-d H:i', $this->date . ' ' . $this->time);

            if ($dateTime->isPast()) {
                $validator->errors()->add('appointment_date', 'The appointment date must be in the future.');
            }
        });
    }
}
