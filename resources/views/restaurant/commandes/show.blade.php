@extends('layouts.app')

@section('title', 'Commande #' . $commande->id)

@section('content')
    <div class="card" style="max-width: 560px; margin-bottom: 20px;">
        <h3 style="margin-top:0;">
            @if ($commande->type === 'livraison')
                Livraison
            @else
                {{ $commande->table?->numero ? 'Table N° ' . $commande->table->numero : 'À emporter' }}
            @endif
        </h3>
        <table>
            @if ($commande->type === 'livraison')
                <tr><td style="color:var(--text-secondary);">Adresse</td><td>{{ $commande->adresse_livraison }}</td></tr>
                <tr><td style="color:var(--text-secondary);">Téléphone</td><td>{{ $commande->telephone_livraison }}</td></tr>
                <tr><td style="color:var(--text-secondary);">Livreur</td><td>{{ $commande->livreur?->nom_complet ?? 'À assigner' }}</td></tr>
                <tr><td style="color:var(--text-secondary);">Frais de livraison</td><td>{{ number_format($commande->frais_livraison, 0, ',', ' ') }} F</td></tr>
            @else
                <tr><td style="color:var(--text-secondary);">Serveur</td><td>{{ $commande->employe?->nom_complet ?? '—' }}</td></tr>
            @endif
            <tr><td style="color:var(--text-secondary);">Client</td><td>{{ $commande->client?->nom_complet ?? '—' }}</td></tr>
            <tr><td style="color:var(--text-secondary);">Statut</td><td><span class="badge badge-{{ $commande->statut }}">{{ $commande->statut }}</span></td></tr>
        </table>

        <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
            @if ($commande->type === 'livraison' && $commande->statut === 'en_cours')
                <form method="POST" action="{{ route('commandes.statut', $commande) }}">
                    @csrf<input type="hidden" name="statut" value="en_livraison">
                    <button type="submit" class="btn btn-teal">Marquer en livraison</button>
                </form>
            @endif
            @if ($commande->type === 'livraison' && in_array($commande->statut, ['en_cours', 'en_livraison']))
                <form method="POST" action="{{ route('commandes.statut', $commande) }}">
                    @csrf<input type="hidden" name="statut" value="servie">
                    <button type="submit" class="btn btn-teal">Marquer livrée</button>
                </form>
            @endif
            @if ($commande->type !== 'livraison' && $commande->statut === 'en_cours')
                <form method="POST" action="{{ route('commandes.statut', $commande) }}">
                    @csrf<input type="hidden" name="statut" value="servie">
                    <button type="submit" class="btn btn-teal">Marquer servie</button>
                </form>
            @endif
            @if (in_array($commande->statut, ['en_cours', 'en_livraison', 'servie']))
                <form method="POST" action="{{ route('commandes.statut', $commande) }}">
                    @csrf<input type="hidden" name="statut" value="payee">
                    <button type="submit" class="btn btn-primary">Marquer payée</button>
                </form>
                <form method="POST" action="{{ route('commandes.statut', $commande) }}">
                    @csrf<input type="hidden" name="statut" value="annulee">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Annuler cette commande ?');">Annuler</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card" style="max-width: 560px; margin-bottom: 20px;">
        <h3 style="margin-top:0;">Articles</h3>
        @if ($commande->lignes->isEmpty())
            <p class="empty">Aucun article pour l'instant.</p>
        @else
            <table>
                <thead><tr><th>Plat</th><th>Qté</th><th>Prix unitaire</th><th>Sous-total</th></tr></thead>
                <tbody>
                    @foreach ($commande->lignes as $ligne)
                        <tr>
                            <td>{{ $ligne->plat->nom }}</td>
                            <td>{{ $ligne->quantite }}</td>
                            <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($ligne->sous_total, 0, ',', ' ') }} F</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p style="text-align:right; font-weight:600; margin-top:12px;">
                @if ($commande->type === 'livraison')
                    Sous-total plats : {{ number_format($commande->total, 0, ',', ' ') }} F + livraison {{ number_format($commande->frais_livraison, 0, ',', ' ') }} F =
                @endif
                Total : {{ number_format($commande->total_general, 0, ',', ' ') }} F
            </p>
        @endif

        @if (in_array($commande->statut, ['en_cours', 'en_livraison']))
            <form method="POST" action="{{ route('commandes.lignes.store', $commande) }}" style="margin-top:16px; display:flex; gap:8px; align-items:end;">
                @csrf
                <div class="form-group" style="margin-bottom:0; flex:1;">
                    <label for="plat_id">Plat</label>
                    <select name="plat_id" id="plat_id" required>
                        <option value="">— Choisir —</option>
                        @foreach ($plats as $plat)
                            <option value="{{ $plat->id }}">{{ $plat->nom }} ({{ number_format($plat->prix, 0, ',', ' ') }} F)</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label for="quantite">Qté</label>
                    <input type="number" name="quantite" id="quantite" min="1" value="1" style="width:80px;" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>
        @endif
    </div>
@endsection
