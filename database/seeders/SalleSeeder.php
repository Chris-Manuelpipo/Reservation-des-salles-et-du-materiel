<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Salle::insert([
            ['nom' => 'A101', 'capacite' => 30, 'description' => 'Salle standard', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'B205', 'capacite' => 50, 'description' => 'Amphithéâtre', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'C310', 'capacite' => 20, 'description' => 'Salle informatique', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'D112', 'capacite' => 25, 'description' => 'Salle de TP', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
