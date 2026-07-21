<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Employe;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Commande::where('type', 'livraison')
            ->with(['client', 'livreur', 'lignes'])
            ->latest()
            ->paginate(12);

        return view('restaurant.livraisons.index', compact('livraisons'));
    }

    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        $livreurs = Employe::where('poste', 'livreur')->where('statut', 'actif')->orderBy('nom')->get();

        return view('restaurant.livraisons.form', compact('clients', 'livreurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'adresse_livraison' => 'required|string|max:200',
            'telephone_livraison' => 'required|string|max:30',
            'livreur_id' => 'nullable|exists:employes,id',
            'frais_livraison' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $commande = Commande::create($data + [
            'type' => 'livraison',
            'statut' => 'en_cours',
            'frais_livraison' => $data['frais_livraison'] ?? 0,
        ]);

        return redirect()->route('commandes.show', $commande)->with('success', 'Livraison créée.');
    }
}
