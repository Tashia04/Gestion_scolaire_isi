<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "matricule" => fake()->unique()->numerify('2025####'),
            "prenom" => fake()->firstName(),
            "nom" => fake()->lastName(),
            "date_naissance" => fake()->date(),
            "filiere_id" => \App\Models\Filiere::factory(),
        ];
    }
}
