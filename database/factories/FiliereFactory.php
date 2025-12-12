<?php

namespace Database\Factories;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

class FiliereFactory extends Factory
{
  protected $model = Filiere::class;

  public function definition()
  {
    return [
      'code' => strtoupper($this->faker->unique()->bothify('FILIERE-##')),
      'nom' => $this->faker->word(),
      'description' => $this->faker->optional()->sentence(),
    ];
  }
}
