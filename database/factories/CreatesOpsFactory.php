<?php

namespace Database\Factories;

use App\Models\creates_ops;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CreatesOps>
 */
class CreatesOpsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Type' => $this->faker->word(),
            'Description' => $this->faker->sentence(),
        ];
    }
}
