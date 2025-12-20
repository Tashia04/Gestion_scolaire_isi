<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EtablissementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Etablissement::create(['nom' => 'ISI']);
        Etablissement::create(['nom' => 'FST']);
        Etablissement::create(['nom' => 'ENSA']);
    }
}
