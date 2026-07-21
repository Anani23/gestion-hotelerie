<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index(Request $request)
    {
        $employes = Employe::when($request->poste, function ($query, $poste) {
            $query->where('poste', $poste);
        })->orderBy('nom')->paginate(12)->withQueryString();

        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        return view('employes.form', ['employe' => new Employe()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Employe::create($data);

        return redirect()->route('employes.index')->with('success', 'Employé ajouté.');
    }

    public function edit(Employe $employe)
    {
        return view('employes.form', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $data = $this->validateData($request);
        $employe->update($data);

        return redirect()->route('employes.index')->with('success', 'Employé mis à jour.');
    }

    public function destroy(Employe $employe)
    {
        $employe->delete();

        return redirect()->route('employes.index')->with('success', 'Employé supprimé.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'poste' => 'required|in:receptionniste,serveur,cuisinier,gardien,femme_de_chambre,gerant,livreur,autre',
            'telephone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'date_embauche' => 'nullable|date',
            'salaire' => 'nullable|integer|min:0',
            'statut' => 'required|in:actif,inactif',
        ]);
    }
}
