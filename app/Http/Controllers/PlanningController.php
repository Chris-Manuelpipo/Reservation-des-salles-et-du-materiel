<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlanningController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $reservations = Reservation::with('salle', 'enseignant', 'materiels')
                            ->whereNotNull('salle_id')
                            ->orderBy('date_debut')
                            ->get();

        $reservationsMois = Reservation::whereBetween('date_debut', [$monthStart, $monthEnd])->count();
        $totalSalles = Salle::count();
        $sallesOccupees = Reservation::whereNotNull('salle_id')
            ->where('date_debut', '<=', $now)
            ->where('date_fin', '>=', $now)
            ->distinct('salle_id')
            ->count('salle_id');
        $sallesDisponibles = max($totalSalles - $sallesOccupees, 0);

        return view('planning', compact(
            'reservations',
            'reservationsMois',
            'sallesDisponibles',
            'totalSalles'
        ));
    }
}
