# Smart Clinic API

Smart Clinic is a Laravel + Sanctum backend for a medical appointment system. It supports patient booking, doctor appointment management, and role-based API access.

## Features

- User registration and login with Laravel Sanctum
- Role-based access for patients and doctors
- Doctor directory with specialty and consultation fee
- Appointment booking and tracking
- Doctor appointment status updates and note management
- Database seeding for a doctor, a patient, and sample specialties

## Database schema

The API uses these tables:

- users
- specialties
- doctors
- appointments

## Installation

1. Clone the project and install dependencies:
   - composer install
2. Create a MySQL database named smart_clinic.
3. Copy the environment file:
   - cp .env.example .env
4. Update the database settings in .env:
   - DB_CONNECTION=mysql
   - DB_HOST=127.0.0.1
   - DB_PORT=3306
   - DB_DATABASE=smart_clinic
   - DB_USERNAME=root
   - DB_PASSWORD=
5. Generate the application key:
   - php artisan key:generate
6. Run the migrations and seed the database:
   - php artisan migrate --seed
7. Serve the app:
   - php artisan serve

## Sanctum setup

Laravel Sanctum is already included in this project. If your environment does not publish the config file, run:

- php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"

## API endpoints

### Authentication

- POST /api/register
- POST /api/login
- POST /api/logout

### Patient routes

- GET /api/doctors
- POST /api/appointments
- GET /api/my-appointments

### Doctor routes

- GET /api/doctor/today
- PATCH /api/appointments/{id}/status
- POST /api/appointments/{id}/notes

## Example JSON requests

### Register

Request:

```json
{
  "full_name": "John Patient",
  "email": "patient@example.com",
  "password": "password123",
  "role": "patient"
}
```

Response:

```json
{
  "message": "User registered successfully.",
  "user": {
    "id": 1,
    "full_name": "John Patient",
    "email": "patient@example.com",
    "role": "patient"
  },
  "token": "<sanctum-token>"
}
```

### Login

Request:

```json
{
  "email": "patient@example.com",
  "password": "password123"
}
```

Response:

```json
{
  "message": "Logged in successfully.",
  "user": {
    "id": 1,
    "full_name": "John Patient",
    "email": "patient@example.com",
    "role": "patient"
  },
  "token": "<sanctum-token>"
}
```

### Book an appointment

Request:

```json
{
  "doctor_id": 1,
  "date": "2026-08-01",
  "time": "10:30"
}
```

Response:

```json
{
  "message": "Appointment booked successfully.",
  "data": {
    "id": 1,
    "appointment_date": "2026-08-01T10:30:00+00:00",
    "status": "pending",
    "doctor_notes": null,
    "patient": {
      "id": 1,
      "full_name": "John Patient"
    },
    "doctor": {
      "id": 1,
      "full_name": "Dr. Amina Hassan",
      "specialty": "Cardiology"
    }
  }
}
```

## Testing

Run the feature tests with:

- php artisan test

## Postman collection

A Postman collection is available at [smartclinic.postman_collection.json](smartclinic.postman_collection.json).
