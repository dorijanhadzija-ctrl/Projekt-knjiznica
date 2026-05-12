<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AutorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ime'     => fake()->firstName(),
            'prezime' => fake()->lastName(),
            'drzava'  => fake()->country(),
            'bio'     => fake()->optional()->paragraph(),
        ];
    }
}