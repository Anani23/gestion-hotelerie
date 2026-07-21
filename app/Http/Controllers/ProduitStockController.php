<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\ProduitStock;
use Illuminate\Http\Request;

class ProduitStockController extends Controller
{
    public function index()
    {
        $produits = ProduitStock::orderBy('nom')->get();

        return view('stocks.index', compact('produits'));
    }

    public function create()
    {
        return view('stocks.form', ['produit' => new ProduitStock()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        ProduitStock::create($data);

        return redirect()->route('stocks.index')->with('success', 'Produit ajouté au stock.');
    }

    public function edit(ProduitStock $stock)
    {
        return view('stocks.form', ['produit' => $stock]);
    }

    public function update(Request $request, ProduitStock $stock)
    {
        $data = $this->validateData($request);
        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(ProduitStock $stock)
    {
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Produit supprimé.');
    }

    public function show(ProduitStock $stock)
    {
        $stock->load(['mouvements' => fn ($q) => $q->latest(), 'mouvements.employe']);
        $employes = Employe::where('statut', 'actif')->orderBy('nom')->get();

        return view('stocks.show', ['produit' => $stock, 'employes' => $employes]);
    }

    public function ajouterMouvement(Request $request, ProduitStock $stock)
    {
        $data = $request->validate([
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
            'employe_id' => 'nullable|exists:employes,id',
            'motif' => 'nullable|string|max:200',
        ]);

        if ($data['type'] === 'sortie' && $data['quantite'] > $stock->quantite) {
            return back()->withErrors(['quantite' => 'Quantité en stock insuffisante.']);
        }

        $stock->mouvements()->create($data);

        $stock->update([
            'quantite' => $data['type'] === 'entree'
                ? $stock->quantite + $data['quantite']
                : $stock->quantite - $data['quantite'],
        ]);

        return back()->with('success', 'Mouvement de stock enregistré.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'nom' => 'required|string|max:150',
            'categorie' => 'required|in:alimentaire,boisson,linge,entretien,autre',
            'unite' => 'required|string|max:20',
            'quantite' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
        ]);
    }
}
