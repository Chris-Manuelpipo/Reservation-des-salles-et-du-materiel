<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::where('enseignant_id', Auth::id())
                            ->with('salle', 'materiels')
                            ->orderBy('date_debut', 'desc')
                            ->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $salles = Salle::all();
        $materiels = Materiel::all();
        return view('reservations.create', compact('salles', 'materiels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'salle_id' => 'nullable|exists:salles,id',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
            'commentaire' => 'nullable|string|max:500',
        ]);

        // Vérification disponibilité salle
        if ($request->salle_id) {
            $conflitSalle = Reservation::where('salle_id', $request->salle_id)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                          ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('date_debut', '<=', $request->date_debut)
                                ->where('date_fin', '>=', $request->date_fin);
                          });
                })->exists();
            if ($conflitSalle) {
                return back()->withErrors(['salle_id' => 'Cette salle est déjà réservée sur ce créneau.'])->withInput();
            }
        }

        // Vérification disponibilité matériel
        if ($request->materiels) {
            foreach ($request->materiels as $materiel_id) {
                $conflitMateriel = Reservation::whereHas('materiels', function ($q) use ($materiel_id) {
                        $q->where('materiel_id', $materiel_id);
                    })
                    ->where(function ($query) use ($request) {
                        $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                              ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                              ->orWhere(function ($q) use ($request) {
                                  $q->where('date_debut', '<=', $request->date_debut)
                                    ->where('date_fin', '>=', $request->date_fin);
                              });
                    })->exists();
                if ($conflitMateriel) {
                    return back()->withErrors(['materiels' => 'Le matériel sélectionné n\'est pas disponible sur ce créneau.'])->withInput();
                }
            }
        }

        $reservation = Reservation::create([
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'commentaire' => $request->commentaire,
            'enseignant_id' => Auth::id(),
            'salle_id' => $request->salle_id,
        ]);

        if ($request->materiels) {
            $reservation->materiels()->attach($request->materiels);
        }

        return redirect()->route('reservations.index')->with('success', 'Réservation créée avec succès.');
    }

    public function edit(Reservation $reservation)
    {
        // Vérifier que l'utilisateur est propriétaire ou responsable (on gérera responsable plus tard)
        if ($reservation->enseignant_id != Auth::id()) {
            abort(403);
        }
        $salles = Salle::all();
        $materiels = Materiel::all();
        $materielsReserves = $reservation->materiels->pluck('id')->toArray();
        return view('reservations.edit', compact('reservation', 'salles', 'materiels', 'materielsReserves'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        if ($reservation->enseignant_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'salle_id' => 'nullable|exists:salles,id',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
            'commentaire' => 'nullable|string|max:500',
        ]);

        // Vérifier disponibilité en excluant la réservation actuelle
        if ($request->salle_id) {
            $conflitSalle = Reservation::where('salle_id', $request->salle_id)
                ->where('id', '!=', $reservation->id)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                          ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('date_debut', '<=', $request->date_debut)
                                ->where('date_fin', '>=', $request->date_fin);
                          });
                })->exists();
            if ($conflitSalle) {
                return back()->withErrors(['salle_id' => 'Cette salle est déjà réservée sur ce créneau.'])->withInput();
            }
        }

        if ($request->materiels) {
            foreach ($request->materiels as $materiel_id) {
                $conflitMateriel = Reservation::whereHas('materiels', function ($q) use ($materiel_id) {
                        $q->where('materiel_id', $materiel_id);
                    })
                    ->where('id', '!=', $reservation->id)
                    ->where(function ($query) use ($request) {
                        $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                              ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                              ->orWhere(function ($q) use ($request) {
                                  $q->where('date_debut', '<=', $request->date_debut)
                                    ->where('date_fin', '>=', $request->date_fin);
                              });
                    })->exists();
                if ($conflitMateriel) {
                    return back()->withErrors(['materiels' => 'Le matériel sélectionné n\'est pas disponible sur ce créneau.'])->withInput();
                }
            }
        }

        $reservation->update([
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'commentaire' => $request->commentaire,
            'salle_id' => $request->salle_id,
        ]);

        $reservation->materiels()->sync($request->materiels ?? []);

        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->enseignant_id != Auth::id()) {
            abort(403);
        }
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
    }
}