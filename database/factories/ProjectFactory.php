<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Service;
use App\Models\File;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = ucwords($this->faker->unique()->words(3, true));

        return [
            'service_id'      => Service::inRandomOrder()->first()?->id ?? Service::factory(),
            'title'           => $title,
            'slug'            => Str::slug($title),
            'description'     => $this->faker->sentences(2, true),
            'location'        => $this->faker->city() . ', ' . $this->faker->stateAbbr(),
            'completion_date' => $this->faker->date(),
            'is_published'    => $this->faker->boolean(80),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Project $project) {
            // Automatically generate the related file record
            File::factory()->create([
                'parent_id' => $project->id,
                'category'  => 'project',
                'path'      => 'uploads/projects/' . Str::slug($project->title) . '.jpg',
                'filename'  => Str::slug($project->title) . '.jpg',
            ]);
        });
    }
}