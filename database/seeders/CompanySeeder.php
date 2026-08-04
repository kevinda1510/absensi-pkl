<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'PT Maju Jaya',
            'address' => 'Jl. Contoh No. 123, Bandung',
            'latitude' => -6.914744,
            'longitude' => 107.609810,
            'radius_meters' => 100,
        ]);
    }
}