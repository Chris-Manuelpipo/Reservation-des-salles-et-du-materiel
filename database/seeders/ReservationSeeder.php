<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        $ens = \App\Models\Enseignant::all();
        $salles = \App\Models\Salle::all();
        $materiels = \App\Models\Materiel::all();

        // Réservation 1 : Sophie en A101 avec vidéoprojecteur
        $res1 = \App\Models\Reservation::create([
            'date_debut' => now()->addDays(1)->setTime(8, 0),
            'date_fin' => now()->addDays(1)->setTime(10, 0),
            'commentaire' => 'Cours de bases de données',
            'enseignant_id' => $ens->first()->id,
            'salle_id' => $salles->first()->id,
        ]);
        $res1->materiels()->attach($materiels->where('type', 'videoprojecteur')->first()->id);

        // Réservation 2 : Pierre sans salle mais avec deux ordinateurs
        $res2 = \App\Models\Reservation::create([
            'date_debut' => now()->addDays(2)->setTime(14, 0),
            'date_fin' => now()->addDays(2)->setTime(16, 0),
            'commentaire' => 'Préparation projet',
            'enseignant_id' => $ens->skip(1)->first()->id,
            'salle_id' => null,
        ]);
        $res2->materiels()->attach($materiels->where('type', 'ordinateur')->take(2)->pluck('id'));

        // Réservation 3 : Claire en B205 avec vidéoprojecteur
        $res3 = \App\Models\Reservation::create([
            'date_debut' => now()->addDays(3)->setTime(9, 0),
            'date_fin' => now()->addDays(3)->setTime(12, 0),
            'commentaire' => 'Atelier Data',
            'enseignant_id' => $ens->skip(2)->first()->id,
            'salle_id' => $salles->skip(1)->first()->id,
        ]);
        $res3->materiels()->attach($materiels->where('type', 'videoprojecteur')->first()->id);
    }
}
