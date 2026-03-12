<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salle;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponsableController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $formations = $user->formationsResponsable;

        if ($formations->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes responsable d\'aucune formation.');
        }

        // Pour simplifier, on prend la première formation (un enseignant peut être responsable de plusieurs)
        $formation = $formations->first();
        $enseignantsIds = $formation->enseignants->pluck('id');

        $reservations = Reservation::whereIn('enseignant_id', $enseignantsIds)
                            ->with('enseignant', 'salle', 'materiels')
                            ->orderBy('date_debut')
                            ->get();

        return view('responsable.index', compact('formation', 'reservations'));
    }

    public function edit(Reservation $reservation)
    {
        $this->authorizeResponsable($reservation);
        $salles = Salle::all();
        $materiels = Materiel::all();
        $materielsReserves = $reservation->materiels->pluck('id')->toArray();
        return view('responsable.edit', compact('reservation', 'salles', 'materiels', 'materielsReserves'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $this->authorizeResponsable($reservation);

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'salle_id' => 'nullable|exists:salles,id',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
            'commentaire' => 'nullable|string|max:500',
        ]);

        // Vérifier disponibilité (même logique que dans ReservationController, en excluant la réservation actuelle)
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

        return redirect()->route('responsable.index')->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorizeResponsable($reservation);
        $reservation->delete();
        return redirect()->route('responsable.index')->with('success', 'Réservation supprimée.');
    }

    private function authorizeResponsable(Reservation $reservation)
    {
        $user = Auth::user();
        $formations = $user->formationsResponsable;
        if ($formations->isEmpty()) {
            abort(403);
        }
        $enseignant = $reservation->enseignant;
        $enseignantFormations = $enseignant->formations->pluck('id');
        $intersection = $formations->pluck('id')->intersect($enseignantFormations);
        if ($intersection->isEmpty()) {
            abort(403);
        }
    }
}