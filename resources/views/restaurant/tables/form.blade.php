@extends('layouts.app')

@section('title', $table->exists ? 'Modifier la table' : 'Nouvelle table')

@section('content')
    <div class="card" style="max-width: 420px;">
        <form method="POST" action="{{ $table->exists ? route('tables-restaurant.update', $table) : route('tables-restaurant.store') }}">
            @csrf
            @if ($table->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="numero">Numéro</label>
                <input type="text" name="numero" id="numero" value="{{ old('numero', $table->numero) }}" required>
            </div>
            <div class="form-group">
                <label for="capacite">Capacité (personnes)</label>
                <input type="number" name="capacite" id="capacite" min="1" value="{{ old('capacite', $table->capacite ?? 2) }}" required>
            </div>
            <div class="form-group">
                <label for="statut">Statut</label>
                <select name="statut" id="statut">
                    <option value="libre" @selected(old('statut', $table->statut ?? 'libre') === 'libre')>Libre</option>
                    <option value="occupee" @selected(old('statut', $table->statut ?? 'libre') === 'occupee')>Occupée</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('tables-restaurant.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
