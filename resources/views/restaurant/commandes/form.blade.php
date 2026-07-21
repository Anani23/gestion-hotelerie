@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ route('commandes.store') }}">
            @csrf

            <div class="form-group">
                <label for="table_restaurant_id">Table</label>
                <select name="table_restaurant_id" id="table_restaurant_id">
                    <option value="">À emporter / sans table</option>
                    @foreach ($tables as $t)
                        <option value="{{ $t->id }}" @selected(old('table_restaurant_id') == $t->id)>N° {{ $t->numero }} ({{ $t->capacite }} pers.) — {{ $t->statut }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="employe_id">Serveur</label>
                <select name="employe_id" id="employe_id">
                    <option value="">— Choisir —</option>
                    @foreach ($serveurs as $serveur)
                        <option value="{{ $serveur->id }}" @selected(old('employe_id') == $serveur->id)>{{ $serveur->nom_complet }}</option>
                    @endforeach
                </select>
                @if ($serveurs->isEmpty())
                    <p style="font-size:12px; color: var(--text-secondary); margin-top:6px;">Aucun serveur actif. <a href="{{ route('employes.create') }}">En ajouter un</a>.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="client_id">Client (optionnel)</label>
                <select name="client_id" id="client_id">
                    <option value="">—</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->nom_complet }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" rows="2">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Créer la commande</button>
            <a href="{{ route('commandes.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
