<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Filiere::create([
        //     'code' => 'CS101',
        //     'nom' => 'Informatique',
        //     'description' => 'Filière dédiée à l\'étude de l\'informatique et des technologies de l\'information.'
        // ]);

        // Filiere::create([
        //     'code' => 'EE202',
        //     'nom' => 'Génie Électrique',
        //     'description' => 'Filière axée sur l\'électricité, l\'électronique et les systèmes électriques.'
        // ]);

        // Générer 8 filières aléatoires avec la factory
        Filiere::factory()->count(8)->create();
    }
}
