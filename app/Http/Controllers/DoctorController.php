<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentNotesRequest;
use App\Http\Requests\UpdateAppointmentStatusRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function todayAppointments(): JsonResponse
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [now()->startOfDay(), now()->endOfDay()])
            ->with(['patient', 'doctor.user', 'doctor.specialty'])
            ->orderBy('appointment_date')
            ->get();

        return response()->json([
            'data' => AppointmentResource::collection($appointments),
        ]);
    }

    public function updateStatus(Appointment $appointment, UpdateAppointmentStatusRequest $request): JsonResponse
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'This appointment does not belong to you.');
        }

        $appointment->update([
            'status' => $request->input('status'),
        ]);

        return response()->json([
            'message' => 'Appointment status updated successfully.',
            'data' => new AppointmentResource($appointment->load(['patient', 'doctor.user', 'doctor.specialty'])),
        ]);
    }

    public function storeNotes(Appointment $appointment, StoreAppointmentNotesRequest $request): JsonResponse
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'This appointment does not belong to you.');
        }

        $appointment->update([
            'doctor_notes' => $request->input('doctor_notes'),
        ]);

        return response()->json([
            'message' => 'Appointment notes saved successfully.',
            'data' => new AppointmentResource($appointment->load(['patient', 'doctor.user', 'doctor.specialty'])),
        ]);
    }
}
