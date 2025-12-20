<?php

namespace Database\Seeders;

use App\Models\Departement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Departement::factory(10)->create();
        Departement::create([
            'nom' => 'Genie Informatique',
            'domaine' => 'Ingenieur Logiciel',
            'etablissement_id' => 1, // Assurez-vous que cet ID correspond à un établissement existant
        ]);
    }
}
