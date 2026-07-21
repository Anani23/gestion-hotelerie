@extends('layouts.app')

@section('title', 'Nouvelle réservation')

@section('content')
    <div class="card" style="max-width: 520px;">
        <form method="POST" action="{{ route('reservations.store') }}">
            @csrf

            <div class="form-group">
                <label for="client_id">Client</label>
                <select name="client_id" id="client_id" required>
                    <option value="">— Choisir —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->nom_complet }} ({{ $client->telephone }})</option>
                    @endforeach
                </select>
                @if ($clients->isEmpty())
                    <p style="font-size:12px; color: var(--text-secondary); margin-top:6px;">Aucun client enregistré. <a href="{{ route('clients.create') }}">En créer un</a>.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="chambre_id">Chambre</label>
                <select name="chambre_id" id="chambre_id" required>
                    <option value="">— Choisir —</option>
                    @foreach ($chambres as $chambre)
                        <option value="{{ $chambre->id }}" @selected(old('chambre_id') == $chambre->id)>
                            N° {{ $chambre->numero }} — {{ ucfirst($chambre->type) }} ({{ number_format($chambre->prix_nuit, 0, ',', ' ') }} F/nuit) — {{ $chambre->statut }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:1;">
                    <label for="date_arrivee">Date d'arrivée</label>
                    <input type="date" name="date_arrivee" id="date_arrivee" value="{{ old('date_arrivee') }}" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label for="date_depart">Date de départ</label>
                    <input type="date" name="date_depart" id="date_depart" value="{{ old('date_depart') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="nombre_personnes">Nombre de personnes</label>
                <input type="number" name="nombre_personnes" id="nombre_personnes" min="1" value="{{ old('nombre_personnes', 1) }}" required>
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Créer la réservation</button>
            <a href="{{ route('reservations.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
