<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartClinicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_register_and_receive_a_token(): void
    {
        $response = $this->postJson('/api/register', [
            'full_name' => 'John Patient',
            'email' => 'patient@example.com',
            'password' => 'password123',
            'role' => 'patient',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'full_name', 'email', 'role'],
            ])
            ->assertJsonPath('user.role', 'patient');

        $this->assertDatabaseHas('users', ['email' => 'patient@example.com']);
    }

    public function test_patient_can_list_available_doctors(): void
    {
        $specialty = Specialty::create(['name' => 'Cardiology']);
        $doctorUser = User::create([
            'full_name' => 'Dr. Sara',
            'email' => 'doctor@example.com',
            'password' => 'password123',
            'role' => 'doctor',
        ]);
        Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $specialty->id,
            'consultation_fee' => 150.00,
        ]);

        $patientUser = User::create([
            'full_name' => 'Jane Patient',
            'email' => 'patient2@example.com',
            'password' => 'password123',
            'role' => 'patient',
        ]);

        $token = $patientUser->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/doctors');

        $response->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
