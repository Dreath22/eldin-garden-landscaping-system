<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Since there are 6 distinct services in your array, we generate exactly 6 records
        Service::factory(6)->create();
    }
}