<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use Illuminate\Http\Request;

class ChambreController extends Controller
{
    public function index()
    {
        $chambres = Chambre::orderBy('numero')->paginate(12);

        return view('chambres.index', compact('chambres'));
    }

    public function create()
    {
        return view('chambres.form', ['chambre' => new Chambre()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['image'] = $this->handleImage($request);
        Chambre::create($data);

        return redirect()->route('chambres.index')->with('success', 'Chambre ajoutée.');
    }

    public function edit(Chambre $chambre)
    {
        return view('chambres.form', compact('chambre'));
    }

    public function update(Request $request, Chambre $chambre)
    {
        $data = $this->validateData($request, $chambre->id);

        $image = $this->handleImage($request);
        if ($image) {
            $data['image'] = $image;
        }

        $chambre->update($data);

        return redirect()->route('chambres.index')->with('success', 'Chambre mise à jour.');
    }

    public function destroy(Chambre $chambre)
    {
        $chambre->delete();

        return redirect()->route('chambres.index')->with('success', 'Chambre supprimée.');
    }

    private function handleImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('chambres', 'public');
    }

    private function validateData(Request $request, $ignoreId = null)
    {
        return $request->validate([
            'numero' => 'required|string|max:20|unique:chambres,numero,' . ($ignoreId ?? 'NULL') . ',id',
            'type' => 'required|in:standard,deluxe,suite',
            'etage' => 'required|integer|min:0',
            'prix_nuit' => 'required|integer|min:0',
            'statut' => 'required|in:libre,occupee,maintenance',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
    }
}
