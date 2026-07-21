<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with(['reservation.client', 'reservation.chambre'])
            ->latest()
            ->paginate(12);

        return view('factures.index', compact('factures'));
    }

    public function paiement(Request $request, Facture $facture)
    {
        $data = $request->validate([
            'montant' => 'required|integer|min:1',
            'mode_paiement' => 'required|in:especes,mobile_money,carte',
        ]);

        $nouveauMontantPaye = min($facture->montant_total, $facture->montant_paye + $data['montant']);

        $statut = 'partielle';
        if ($nouveauMontantPaye >= $facture->montant_total) {
            $statut = 'payee';
        } elseif ($nouveauMontantPaye <= 0) {
            $statut = 'impayee';
        }

        $facture->update([
            'montant_paye' => $nouveauMontantPaye,
            'mode_paiement' => $data['mode_paiement'],
            'statut' => $statut,
        ]);

        return back()->with('success', 'Paiement enregistré.');
    }
}
