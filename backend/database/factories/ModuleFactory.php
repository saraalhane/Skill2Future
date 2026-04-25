<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'instructor_id'    => User::factory()->instructor(),
            'title'            => fake()->sentence(4),
            'description'      => fake()->paragraph(2),
            'content'          => fake()->paragraphs(5, true),
            'level'            => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'duration_minutes' => fake()->numberBetween(30, 480),
            'is_published'     => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function beginner(): static
    {
        return $this->state(fn () => ['level' => 'beginner']);
    }

    public function intermediate(): static
    {
        return $this->state(fn () => ['level' => 'intermediate']);
    }

    public function advanced(): static
    {
        return $this->state(fn () => ['level' => 'advanced']);
    }
}
