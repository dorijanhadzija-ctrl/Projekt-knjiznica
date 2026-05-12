<?php

namespace Database\Factories;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Factories\Factory;

class KnjigaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'autor_id' => Autor::factory(),
            'naslov'   => fake()->sentence(4, true),
            'godina'   => fake()->numberBetween(1800, 2024),
            'zanr'     => fake()->randomElement([
                'Roman', 'Poezija', 'Drama', 'Fantastika',
                'Krimić', 'Znanstvena fantastika', 'Biografija'
            ]),
            'opis'     => fake()->optional()->paragraph(3),
        ];
    }
}