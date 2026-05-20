<?php

namespace Database\Factories;

use App\Models\File;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $serviceNames = [
            'Lawn Maintenance',
            'Garden Design',
            'Hardscaping',
            'Irrigation Systems',
            'Tree Trimming & Removal',
            'Seasonal Clean-up',
        ];

        // Pulls a unique name from the array every time.
        // If called more than 6 times, Faker will nicely throw an error before the DB does.
        $name = $this->faker->unique()->randomElement($serviceNames);

        return [
            'name'        => $name,
            'slug'        => Str::slug($name),
            'description' => $this->faker->paragraph(4),
            'features'    => null,
            'base_price'  => $this->faker->randomFloat(2, 50, 500),
            'is_active'   => true,
        ];
    }

    /**
     * Configure the model factory hooks.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Service $service) {
            // Automatically creates the connected File data using the Service context
            File::factory()->create([
                'parent_id' => $service->id,
                'category'  => 'service',
                'path'      => 'uploads/services/' . $service->slug . '.jpg',
                'filename'  => $service->slug . '.jpg',
                'mime_type' => 'image/jpeg',
            ]);
        });
    }
}