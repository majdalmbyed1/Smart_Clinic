<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\DoctorResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function indexDoctors(): JsonResponse
    {
        $doctors = Doctor::with(['user', 'specialty'])->get();

        return response()->json([
            'data' => DoctorResource::collection($doctors),
        ]);
    }

    public function storeAppointment(BookAppointmentRequest $request): JsonResponse
    {
        $doctor = Doctor::findOrFail($request->input('doctor_id'));
        $appointmentDate = Carbon::parse($request->input('date') . ' ' . $request->input('time'));

        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $doctor->id,
            'appointment_date' => $appointmentDate,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Appointment booked successfully.',
            'data' => new AppointmentResource($appointment->load(['patient', 'doctor.user', 'doctor.specialty'])),
        ], 201);
    }

    public function myAppointments(): JsonResponse
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with(['patient', 'doctor.user', 'doctor.specialty'])
            ->latest('appointment_date')
            ->get();

        return response()->json([
            'data' => AppointmentResource::collection($appointments),
        ]);
    }
}
