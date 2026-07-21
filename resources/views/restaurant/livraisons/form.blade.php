@extends('layouts.app')

@section('title', 'Nouvelle livraison')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ route('livraisons.store') }}">
            @csrf

            <div class="form-group">
                <label for="client_id">Client</label>
                <select name="client_id" id="client_id" required>
                    <option value="">— Choisir —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id) data-adresse="{{ $client->adresse }}" data-telephone="{{ $client->telephone }}">{{ $client->nom_complet }}</option>
                    @endforeach
                </select>
                @if ($clients->isEmpty())
                    <p style="font-size:12px; color: var(--text-secondary); margin-top:6px;">Aucun client. <a href="{{ route('clients.create') }}">En créer un</a>.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="adresse_livraison">Adresse de livraison</label>
                <input type="text" name="adresse_livraison" id="adresse_livraison" value="{{ old('adresse_livraison') }}" placeholder="Quartier, repère..." required>
            </div>

            <div class="form-group">
                <label for="telephone_livraison">Téléphone</label>
                <input type="text" name="telephone_livraison" id="telephone_livraison" value="{{ old('telephone_livraison') }}" required>
            </div>

            <div class="form-group">
                <label for="livreur_id">Livreur</label>
                <select name="livreur_id" id="livreur_id">
                    <option value="">— À assigner —</option>
                    @foreach ($livreurs as $livreur)
                        <option value="{{ $livreur->id }}" @selected(old('livreur_id') == $livreur->id)>{{ $livreur->nom_complet }}</option>
                    @endforeach
                </select>
                @if ($livreurs->isEmpty())
                    <p style="font-size:12px; color: var(--text-secondary); margin-top:6px;">Aucun livreur actif. <a href="{{ route('employes.create') }}">En ajouter un</a>.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="frais_livraison">Frais de livraison (FCFA)</label>
                <input type="number" name="frais_livraison" id="frais_livraison" min="0" value="{{ old('frais_livraison', 0) }}">
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" rows="2">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Créer la livraison</button>
            <a href="{{ route('livraisons.index') }}" class="btn">Annuler</a>
        </form>
    </div>

    <script>
        document.getElementById('client_id').addEventListener('change', function () {
            var option = this.options[this.selectedIndex];
            var adresse = option.getAttribute('data-adresse');
            var telephone = option.getAttribute('data-telephone');
            if (adresse) document.getElementById('adresse_livraison').value = adresse;
            if (telephone) document.getElementById('telephone_livraison').value = telephone;
        });
    </script>
@endsection
