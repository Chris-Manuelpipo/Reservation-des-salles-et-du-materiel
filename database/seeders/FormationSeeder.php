<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FormationSeeder extends Seeder
{
    public function run()
    {
        // Récupérer les enseignants existants (à créer d'abord)
        $ens1 = \App\Models\Enseignant::where('email', 'sophie@ecole.fr')->first();
        $ens2 = \App\Models\Enseignant::where('email', 'pierre@ecole.fr')->first();
        $ens3 = \App\Models\Enseignant::where('email', 'claire@ecole.fr')->first();

        if (!$ens1 || !$ens2 || !$ens3) {
            // Créer des enseignants si pas présents
            $ens1 = \App\Models\Enseignant::create([
                'nom' => 'Martin',
                'prenom' => 'Sophie',
                'email' => 'sophie@ecole.fr',
                'num_tel' => '0601020304',
                'mot_de_passe' => bcrypt('password'),
            ]);
            $ens2 = \App\Models\Enseignant::create([
                'nom' => 'Dubois',
                'prenom' => 'Pierre',
                'email' => 'pierre@ecole.fr',
                'num_tel' => '0605060708',
                'mot_de_passe' => bcrypt('password'),
            ]);
            $ens3 = \App\Models\Enseignant::create([
                'nom' => 'Leroy',
                'prenom' => 'Claire',
                'email' => 'claire@ecole.fr',
                'num_tel' => '0609101112',
                'mot_de_passe' => bcrypt('password'),
            ]);
        }

        $licence = \App\Models\Formation::create([
            'nom' => 'Licence Informatique',
            'description' => 'Formation en informatique',
            'responsable_id' => $ens1->id,
        ]);
        $master = \App\Models\Formation::create([
            'nom' => 'Master Data Science',
            'description' => 'Formation en data',
            'responsable_id' => $ens2->id,
        ]);

        // Participants
        $licence->enseignants()->attach([$ens1->id, $ens2->id]);
        $master->enseignants()->attach([$ens2->id, $ens3->id]);
    }
}
