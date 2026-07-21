<?php

namespace App\Http\Controllers;

use App\Models\Plat;
use Illuminate\Http\Request;

class PlatController extends Controller
{
    public function index()
    {
        $plats = Plat::orderBy('categorie')->orderBy('nom')->get();

        return view('restaurant.plats.index', compact('plats'));
    }

    public function create()
    {
        return view('restaurant.plats.form', ['plat' => new Plat()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['image'] = $this->handleImage($request);
        Plat::create($data);

        return redirect()->route('plats.index')->with('success', 'Plat ajouté au menu.');
    }

    public function edit(Plat $plat)
    {
        return view('restaurant.plats.form', compact('plat'));
    }

    public function update(Request $request, Plat $plat)
    {
        $data = $this->validateData($request);

        $image = $this->handleImage($request);
        if ($image) {
            $data['image'] = $image;
        }

        $plat->update($data);

        return redirect()->route('plats.index')->with('success', 'Plat mis à jour.');
    }

    public function destroy(Plat $plat)
    {
        $plat->delete();

        return redirect()->route('plats.index')->with('success', 'Plat supprimé.');
    }

    private function handleImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('plats', 'public');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'nom' => 'required|string|max:150',
            'categorie' => 'required|in:entree,plat,dessert,boisson',
            'prix' => 'required|integer|min:0',
            'disponible' => 'nullable|boolean',
            'image' => 'nullable|image|max:4096',
        ]) + ['disponible' => $request->boolean('disponible')];
    }
}
