@extends('layouts.app')

@section('title', 'Enregistrer une entrée')

@section('content')
    <div class="card" style="max-width: 460px;">
        <form method="POST" action="{{ route('securite.store') }}">
            @csrf

            <div class="form-group">
                <label for="nom_visiteur">Nom du visiteur</label>
                <input type="text" name="nom_visiteur" id="nom_visiteur" value="{{ old('nom_visiteur') }}" required>
            </div>
            <div class="form-group">
                <label for="motif">Motif de la visite</label>
                <input type="text" name="motif" id="motif" value="{{ old('motif') }}" placeholder="Visite client, livraison, technicien...">
            </div>
            <div class="form-group">
                <label for="chambre_id">Chambre visitée (optionnel)</label>
                <select name="chambre_id" id="chambre_id">
                    <option value="">—</option>
                    @foreach ($chambres as $chambre)
                        <option value="{{ $chambre->id }}" @selected(old('chambre_id') == $chambre->id)>N° {{ $chambre->numero }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="gardien_id">Gardien responsable</label>
                <select name="gardien_id" id="gardien_id">
                    <option value="">—</option>
                    @foreach ($gardiens as $gardien)
                        <option value="{{ $gardien->id }}" @selected(old('gardien_id') == $gardien->id)>{{ $gardien->nom_complet }}</option>
                    @endforeach
                </select>
                @if ($gardiens->isEmpty())
                    <p style="font-size:12px; color: var(--text-secondary); margin-top:6px;">Aucun gardien actif. <a href="{{ route('employes.create') }}">En ajouter un</a>.</p>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer l'entrée</button>
            <a href="{{ route('securite.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
