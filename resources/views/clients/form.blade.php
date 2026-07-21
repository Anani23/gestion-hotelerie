@extends('layouts.app')

@section('title', $client->exists ? 'Modifier le client' : 'Nouveau client')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
            @csrf
            @if ($client->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $client->nom) }}" required>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $client->prenom) }}" required>
            </div>
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $client->telephone) }}" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}">
            </div>
            <div class="form-group">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" value="{{ old('adresse', $client->adresse) }}" placeholder="Quartier, ville">
            </div>
            <div class="form-group">
                <label for="piece_identite">Pièce d'identité</label>
                <input type="text" name="piece_identite" id="piece_identite" value="{{ old('piece_identite', $client->piece_identite) }}" placeholder="N° CNI / Passeport">
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('clients.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
