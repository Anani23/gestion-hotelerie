<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Employe;
use App\Models\RegistreVisiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RegistreVisiteurController extends Controller
{
    public function index()
    {
        $visites = RegistreVisiteur::with(['chambre', 'gardien'])
            ->latest('heure_entree')
            ->paginate(15);

        return view('securite.index', compact('visites'));
    }

    public function create()
    {
        $chambres = Chambre::orderBy('numero')->get();
        $gardiens = Employe::where('poste', 'gardien')->where('statut', 'actif')->orderBy('nom')->get();

        return view('securite.form', compact('chambres', 'gardiens'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_visiteur' => 'required|string|max:150',
            'motif' => 'nullable|string|max:200',
            'chambre_id' => 'nullable|exists:chambres,id',
            'gardien_id' => 'nullable|exists:employes,id',
        ]);

        RegistreVisiteur::create($data + ['heure_entree' => Carbon::now()]);

        return redirect()->route('securite.index')->with('success', 'Entrée enregistrée.');
    }

    public function marquerSortie(RegistreVisiteur $securite)
    {
        $securite->update(['heure_sortie' => Carbon::now()]);

        return back()->with('success', 'Sortie enregistrée.');
    }
}
