<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['client', 'chambre', 'facture'])
            ->latest()
            ->paginate(12);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        $chambres = Chambre::orderBy('numero')->get();

        return view('reservations.form', compact('clients', 'chambres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'chambre_id' => 'required|exists:chambres,id',
            'date_arrivee' => 'required|date',
            'date_depart' => 'required|date|after:date_arrivee',
            'nombre_personnes' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $reservation = Reservation::create($data + ['statut' => 'confirmee']);

        $chambre = Chambre::find($data['chambre_id']);
        $nuits = max(1, \Carbon\Carbon::parse($data['date_arrivee'])->diffInDays($data['date_depart']));

        Facture::create([
            'reservation_id' => $reservation->id,
            'montant_total' => $nuits * $chambre->prix_nuit,
            'montant_paye' => 0,
            'statut' => 'impayee',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Réservation créée.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['client', 'chambre', 'facture']);

        return view('reservations.show', compact('reservation'));
    }

    public function updateStatut(Request $request, Reservation $reservation)
    {
        $request->validate(['statut' => 'required|in:confirmee,en_cours,terminee,annulee']);

        $reservation->update(['statut' => $request->statut]);

        if ($request->statut === 'en_cours') {
            $reservation->chambre->update(['statut' => 'occupee']);
        } elseif (in_array($request->statut, ['terminee', 'annulee'])) {
            $reservation->chambre->update(['statut' => 'libre']);
        }

        return back()->with('success', 'Statut de la réservation mis à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
    }
}
