<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Knjiga;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kreiranje 5 autora
        $autori = Autor::factory()->count(5)->create();

        // Za svakog autora, kreiranje 3-6 knjiga
        $autori->each(function ($autor) {
            Knjiga::factory()
                ->count(fake()->numberBetween(3, 6))
                ->create(['autor_id' => $autor->id]);
        });
    }
}