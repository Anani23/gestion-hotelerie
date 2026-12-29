<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Les informations clients et les revenus ne sont visibles que par la réception et la direction.
        $voitReception = $request->user()->hasRole('admin', 'gerant', 'receptionniste');

        if (! $voitReception) {
            return view('dashboard', ['voitReception' => false]);
        }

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
            'voitReception',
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
