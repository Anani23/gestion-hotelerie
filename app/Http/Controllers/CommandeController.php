<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Employe;
use App\Models\Plat;
use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['table', 'employe', 'client', 'lignes'])
            ->latest()
            ->paginate(12);

        return view('restaurant.commandes.index', compact('commandes'));
    }

    public function create()
    {
        $tables = TableRestaurant::orderBy('numero')->get();
        $serveurs = Employe::where('poste', 'serveur')->where('statut', 'actif')->orderBy('nom')->get();
        $clients = Client::orderBy('nom')->get();

        return view('restaurant.commandes.form', compact('tables', 'serveurs', 'clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_restaurant_id' => 'nullable|exists:tables_restaurant,id',
            'employe_id' => 'nullable|exists:employes,id',
            'client_id' => 'nullable|exists:clients,id',
            'notes' => 'nullable|string',
        ]);

        $commande = Commande::create($data + ['statut' => 'en_cours']);

        if ($commande->table_restaurant_id) {
            $commande->table->update(['statut' => 'occupee']);
        }

        return redirect()->route('commandes.show', $commande)->with('success', 'Commande créée.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['table', 'employe', 'client', 'lignes.plat']);
        $plats = Plat::where('disponible', true)->orderBy('categorie')->orderBy('nom')->get();

        return view('restaurant.commandes.show', compact('commande', 'plats'));
    }

    public function ajouterLigne(Request $request, Commande $commande)
    {
        $data = $request->validate([
            'plat_id' => 'required|exists:plats,id',
            'quantite' => 'required|integer|min:1',
        ]);

        $plat = Plat::findOrFail($data['plat_id']);

        $commande->lignes()->create([
            'plat_id' => $plat->id,
            'quantite' => $data['quantite'],
            'prix_unitaire' => $plat->prix,
        ]);

        return back()->with('success', 'Article ajouté à la commande.');
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        $request->validate(['statut' => 'required|in:en_cours,en_livraison,servie,payee,annulee']);

        $commande->update(['statut' => $request->statut]);

        if (in_array($request->statut, ['payee', 'annulee']) && $commande->table_restaurant_id) {
            $commande->table->update(['statut' => 'libre']);
        }

        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();

        return redirect()->route('commandes.index')->with('success', 'Commande supprimée.');
    }
}
