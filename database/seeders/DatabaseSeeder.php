<?php

namespace Database\Seeders;

use App\Models\ClinicHour;
use App\Models\Dentist;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'full_name' => 'Clinic Admin',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        $defaultHours = [
            [1, '09:00:00', '17:00:00'],
            [2, '09:00:00', '17:00:00'],
            [3, '09:00:00', '17:00:00'],
            [4, '09:00:00', '17:00:00'],
            [5, '09:00:00', '17:00:00'],
            [6, '09:00:00', '13:00:00'],
        ];
        foreach ($defaultHours as [$day, $open, $close]) {
            ClinicHour::updateOrCreate(
                ['day_of_week' => $day],
                ['open_time' => $open, 'close_time' => $close]
            );
        }

        if (Dentist::count() === 0) {
            Dentist::insert([
                ['name' => 'Dr. Sarah Chen', 'specialization' => 'General Dentistry', 'bio' => 'Over 10 years of experience in general and preventive care.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Dr. James Wilson', 'specialization' => 'Orthodontics', 'bio' => 'Specialist in braces and alignment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Dr. Maria Garcia', 'specialization' => 'Cosmetic Dentistry', 'bio' => 'Expert in whitening, veneers, and smile design.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Service::count() === 0) {
            Service::insert([
                ['name' => 'Check-up & Cleaning', 'description' => 'Routine examination and professional cleaning', 'price' => 80.00, 'duration_minutes' => 45, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Filling', 'description' => 'Cavity filling (composite)', 'price' => 120.00, 'duration_minutes' => 45, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Root Canal', 'description' => 'Root canal treatment', 'price' => 350.00, 'duration_minutes' => 90, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Teeth Whitening', 'description' => 'In-office whitening session', 'price' => 200.00, 'duration_minutes' => 60, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Emergency Visit', 'description' => 'Urgent dental care', 'price' => 100.00, 'duration_minutes' => 30, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
