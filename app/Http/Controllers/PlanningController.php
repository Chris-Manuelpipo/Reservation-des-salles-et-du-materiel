<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class PlanningController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('salle', 'enseignant', 'materiels')
                            ->whereNotNull('salle_id')
                            ->orderBy('date_debut')
                            ->get();
        return view('planning', compact('reservations'));
    }
}