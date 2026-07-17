<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $specialties = [
            'Pediatrics',
            'Cardiology',
            'Dentistry',
        ];

        foreach ($specialties as $specialtyName) {
            Specialty::firstOrCreate(['name' => $specialtyName]);
        }

        $doctorUser = User::firstOrCreate(
            ['email' => 'doctor@smartclinic.local'],
            [
                'full_name' => 'Dr. Amina Hassan',
                'password' => 'password123',
                'role' => 'doctor',
            ]
        );

        $patientUser = User::firstOrCreate(
            ['email' => 'patient@smartclinic.local'],
            [
                'full_name' => 'John Patient',
                'password' => 'password123',
                'role' => 'patient',
            ]
        );

        if (! $doctorUser->doctor()->exists()) {
            Doctor::create([
                'user_id' => $doctorUser->id,
                'specialty_id' => Specialty::where('name', 'Cardiology')->value('id'),
                'consultation_fee' => 150.00,
            ]);
        }

        if (! $patientUser->appointments()->exists()) {
            // Seed does not create appointments by default.
        }
    }
}
