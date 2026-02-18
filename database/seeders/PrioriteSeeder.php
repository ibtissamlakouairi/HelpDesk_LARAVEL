<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Priorite;

class PrioriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Priorite::create(['nom' => 'Faible', 'level' => '1', 'couleur' => 'vert']);
        Priorite::create(['nom' => 'Moyenne', 'level' => '2', 'couleur' => 'orange']);
        Priorite::create(['nom' => 'Élevée',  'level' => '3', 'couleur' => 'rouge']);
        Priorite::create(['nom' => 'Critique',  'level' => '4', 'couleur' => 'noir']);
    }

}
