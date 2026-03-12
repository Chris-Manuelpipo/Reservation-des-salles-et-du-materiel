<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterielSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Materiel::insert([
            ['type' => 'ordinateur', 'nom' => 'Dell XPS 13', 'description' => 'Portable haute performance', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'ordinateur', 'nom' => 'MacBook Pro 16', 'description' => 'Apple', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'videoprojecteur', 'nom' => 'Epson EB-695Wi', 'description' => 'Vidéoprojecteur interactif', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'videoprojecteur', 'nom' => 'BenQ MH760', 'description' => '4K', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'ordinateur', 'nom' => 'Lenovo ThinkPad', 'description' => 'Pour développement', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
