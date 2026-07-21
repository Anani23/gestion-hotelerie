@extends('layouts.app')

@section('title', $chambre->exists ? 'Modifier la chambre' : 'Nouvelle chambre')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ $chambre->exists ? route('chambres.update', $chambre) : route('chambres.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($chambre->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="numero">Numéro</label>
                <input type="text" name="numero" id="numero" value="{{ old('numero', $chambre->numero) }}" required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select name="type" id="type">
                    @foreach (['standard' => 'Standard', 'deluxe' => 'Deluxe', 'suite' => 'Suite'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $chambre->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="etage">Étage</label>
                <input type="number" name="etage" id="etage" min="0" value="{{ old('etage', $chambre->etage ?? 1) }}" required>
            </div>
            <div class="form-group">
                <label for="prix_nuit">Prix par nuit (FCFA)</label>
                <input type="number" name="prix_nuit" id="prix_nuit" min="0" value="{{ old('prix_nuit', $chambre->prix_nuit) }}" required>
            </div>
            <div class="form-group">
                <label for="statut">Statut</label>
                <select name="statut" id="statut">
                    @foreach (['libre' => 'Libre', 'occupee' => 'Occupée', 'maintenance' => 'Maintenance'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('statut', $chambre->statut ?? 'libre') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3">{{ old('description', $chambre->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="image">Photo</label>
                @if ($chambre->image)
                    <img src="{{ asset('storage/' . $chambre->image) }}" alt="Chambre {{ $chambre->numero }}" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:8px; display:block;">
                @endif
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('chambres.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
