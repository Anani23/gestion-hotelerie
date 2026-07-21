<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalChambres = Chambre::count();
        $chambresOccupees = Chambre::where('statut', 'occupee')->count();
        $chambresLibres = Chambre::where('statut', 'libre')->count();

        $tauxOccupation = $totalChambres > 0
            ? round($chambresOccupees / $totalChambres * 100)
            : 0;

        $arriveesAujourdhui = Reservation::whereDate('date_arrivee', Carbon::today())
            ->whereIn('statut', ['confirmee', 'en_cours'])
            ->with(['client', 'chambre'])
            ->get();

        $revenuJour = Facture::whereDate('updated_at', Carbon::today())->sum('montant_paye');

        $dernieresReservations = Reservation::with(['client', 'chambre'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalChambres',
            'chambresOccupees',
            'chambresLibres',
            'tauxOccupation',
            'arriveesAujourdhui',
            'revenuJour',
            'dernieresReservations'
        ));
    }
}
