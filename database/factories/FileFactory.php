<?php

namespace Database\Factories;

use App\Models\File;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        // Keep the bare minimum defaults here
        return [
            'mime_type' => 'image/jpeg',
            'filename'  => 'placeholder.jpg',
        ];
    }

    /**
     * State for Project Files
     */
    public function forProject(int $projectId, string $slug): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $projectId,
            'category'  => 'project',
            'path'      => 'uploads/projects/' . $slug . '-' . $this->faker->numberBetween(1, 5) . '.jpg',
            'filename'  => $slug . '-placeholder.jpg',
        ]);
    }

    /**
     * State for Service Files
     */
    public function forService(int $serviceId, string $slug): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => Service::inRandomOrder()->first()?->id ?? Service::factory(),
            'category'  => 'service',
            'path'      => 'uploads/services/' . $slug . '.jpg',
            'filename'  => $slug . '.jpg',
        ]);
    }
}