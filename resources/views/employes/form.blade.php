@extends('layouts.app')

@section('title', $employe->exists ? 'Modifier l\'employé' : 'Nouvel employé')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ $employe->exists ? route('employes.update', $employe) : route('employes.store') }}">
            @csrf
            @if ($employe->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $employe->nom) }}" required>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $employe->prenom) }}" required>
            </div>
            <div class="form-group">
                <label for="poste">Poste</label>
                <select name="poste" id="poste">
                    @foreach (['receptionniste' => 'Réceptionniste', 'serveur' => 'Serveur', 'cuisinier' => 'Cuisinier', 'gardien' => 'Gardien', 'femme_de_chambre' => 'Femme de chambre', 'gerant' => 'Gérant', 'livreur' => 'Livreur', 'autre' => 'Autre'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('poste', $employe->poste) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $employe->telephone) }}" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email', $employe->email) }}">
            </div>
            <div class="form-group">
                <label for="date_embauche">Date d'embauche</label>
                <input type="date" name="date_embauche" id="date_embauche" value="{{ old('date_embauche', $employe->date_embauche?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label for="salaire">Salaire mensuel (FCFA)</label>
                <input type="number" name="salaire" id="salaire" min="0" value="{{ old('salaire', $employe->salaire) }}">
            </div>
            <div class="form-group">
                <label for="statut">Statut</label>
                <select name="statut" id="statut">
                    <option value="actif" @selected(old('statut', $employe->statut ?? 'actif') === 'actif')>Actif</option>
                    <option value="inactif" @selected(old('statut', $employe->statut ?? 'actif') === 'inactif')>Inactif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('employes.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
