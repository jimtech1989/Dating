<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\Orientation;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@loveconnect.example.com'],
            [
                'name' => 'TrustHeart Admin',
                'password' => 'ChangeMe!2026#Secure',
                'gender' => Gender::NonBinary,
                'orientation' => Orientation::Queer,
                'dob' => now()->subYears(30),
                'country' => 'KE',
                'city' => 'Nairobi',
                'timezone' => 'Africa/Nairobi',
                'locale' => 'en',
                'currency' => 'KES',
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('super-admin');
    }
}
