<?php

namespace Database\Seeders;

use App\Models\File;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Disable foreign key checks
        Schema::disableForeignKeyConstraints();

        // 2. Wipe specific tables
        File::truncate();
        Project::truncate();
        Service::truncate();

        // 3. Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();

        // 4. Seed Services and create their corresponding Files
        $this->call([
            ServiceSeeder::class,
        ]);
        
        \Faker\Factory::create()->unique(true);

        // 5. Seed Projects and create their corresponding Files dynamically
        Project::factory(17)->create()->each(function ($project) {
            // Creates 1 to 3 project images for every project generated
            File::factory()
                ->count(rand(1, 3)) 
                ->forProject($project->id, $project->slug)
                ->create();
        });
    }
}