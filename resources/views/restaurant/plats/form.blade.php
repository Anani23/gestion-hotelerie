@extends('layouts.app')

@section('title', $plat->exists ? 'Modifier le plat' : 'Nouveau plat')

@section('content')
    <div class="card" style="max-width: 420px;">
        <form method="POST" action="{{ $plat->exists ? route('plats.update', $plat) : route('plats.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($plat->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $plat->nom) }}" required>
            </div>
            <div class="form-group">
                <label for="categorie">Catégorie</label>
                <select name="categorie" id="categorie">
                    @foreach (['entree' => 'Entrée', 'plat' => 'Plat', 'dessert' => 'Dessert', 'boisson' => 'Boisson'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('categorie', $plat->categorie) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="prix">Prix (FCFA)</label>
                <input type="number" name="prix" id="prix" min="0" value="{{ old('prix', $plat->prix) }}" required>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="disponible" value="1" style="width:auto;" @checked(old('disponible', $plat->disponible ?? true))> Disponible</label>
            </div>
            <div class="form-group">
                <label for="image">Photo</label>
                @if ($plat->image)
                    <img src="{{ asset('storage/' . $plat->image) }}" alt="{{ $plat->nom }}" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:8px; display:block;">
                @endif
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('plats.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
