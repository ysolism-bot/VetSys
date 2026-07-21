<?php

namespace Database\Factories;

use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id'  => \App\Models\Client::factory(),
            'name'       => fake()->firstName(),
            'species'    => fake()->randomElement(['Perro', 'Gato', 'Ave', 'Conejo']),
            'breed'      => fake()->word(),
            'birth_date' => fake()->date(),
            'weight'     => fake()->randomFloat(2, 0.5, 60),
            'gender'     => fake()->randomElement(['Macho', 'Hembra']),
        ];
    }
}