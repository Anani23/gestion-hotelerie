@extends('layouts.app')

@section('title', $produit->exists ? 'Modifier le produit' : 'Nouveau produit')

@section('content')
    <div class="card" style="max-width: 420px;">
        <form method="POST" action="{{ $produit->exists ? route('stocks.update', $produit) : route('stocks.store') }}">
            @csrf
            @if ($produit->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="nom">Nom du produit</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $produit->nom) }}" required>
            </div>
            <div class="form-group">
                <label for="categorie">Catégorie</label>
                <select name="categorie" id="categorie">
                    @foreach (['alimentaire' => 'Alimentaire', 'boisson' => 'Boisson', 'linge' => 'Linge', 'entretien' => 'Entretien', 'autre' => 'Autre'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('categorie', $produit->categorie) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="unite">Unité</label>
                <input type="text" name="unite" id="unite" value="{{ old('unite', $produit->unite ?? 'unite') }}" placeholder="kg, litre, unité, carton..." required>
            </div>
            <div class="form-group">
                <label for="quantite">Quantité actuelle</label>
                <input type="number" name="quantite" id="quantite" min="0" value="{{ old('quantite', $produit->quantite ?? 0) }}" required>
            </div>
            <div class="form-group">
                <label for="seuil_alerte">Seuil d'alerte</label>
                <input type="number" name="seuil_alerte" id="seuil_alerte" min="0" value="{{ old('seuil_alerte', $produit->seuil_alerte ?? 0) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('stocks.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
