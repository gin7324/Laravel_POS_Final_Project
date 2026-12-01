<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isLocal() || app()->runningUnitTests() || env('AETHERWORKZ_CREATE_ADMIN', false)) {
            User::firstOrCreate(
                ['username' => env('AETHERWORKZ_ADMIN_USERNAME', 'admin')],
                [
                    'full_name' => env('AETHERWORKZ_ADMIN_NAME', 'AetherWorkz Administrator'),
                    'password' => env('AETHERWORKZ_ADMIN_PASSWORD', 'ChangeMe123!'),
                ]
            );
        }
    }
}
