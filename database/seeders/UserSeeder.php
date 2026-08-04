<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $company = Company::first();

        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'nisn' => null,
            'company_id' => null,
        ]);

        // Guru
        User::create([
            'name' => 'Guru Pembimbing',
            'email' => 'guru@example.com',
            'password' => 'password',
            'role' => 'guru',
            'nisn' => null,
            'company_id' => null,
        ]);

        // Siswa
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@example.com',
            'password' => 'password',
            'role' => 'siswa',
            'nisn' => '1234567890',
            'company_id' => $company?->id,
        ]);
    }
}