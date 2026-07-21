@extends('layouts.app')

@section('title', $produit->nom)

@section('content')
    <div class="card" style="max-width: 560px; margin-bottom: 20px;">
        <h3 style="margin-top:0;">{{ $produit->nom }}</h3>
        <p style="color:var(--text-secondary); margin-top:-8px;">
            En stock : <strong>{{ $produit->quantite }} {{ $produit->unite }}</strong>
            @if ($produit->stock_bas)
                <span class="badge badge-annulee">Stock bas</span>
            @endif
        </p>

        <form method="POST" action="{{ route('stocks.mouvements.store', $produit) }}" style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
            @csrf
            <div class="form-group" style="margin-bottom:0;">
                <label for="type">Type</label>
                <select name="type" id="type">
                    <option value="entree">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label for="quantite">Quantité</label>
                <input type="number" name="quantite" id="quantite" min="1" style="width:100px;" required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label for="employe_id">Employé</label>
                <select name="employe_id" id="employe_id">
                    <option value="">—</option>
                    @foreach ($employes as $employe)
                        <option value="{{ $employe->id }}">{{ $employe->nom_complet }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0; flex:1; min-width:140px;">
                <label for="motif">Motif</label>
                <input type="text" name="motif" id="motif" placeholder="Livraison, utilisation cuisine...">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Historique des mouvements</h3>
        @if ($produit->mouvements->isEmpty())
            <p class="empty">Aucun mouvement enregistré.</p>
        @else
            <table>
                <thead><tr><th>Date</th><th>Type</th><th>Quantité</th><th>Employé</th><th>Motif</th></tr></thead>
                <tbody>
                    @foreach ($produit->mouvements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge {{ $m->type === 'entree' ? 'badge-libre' : 'badge-annulee' }}">{{ $m->type }}</span></td>
                            <td>{{ $m->quantite }} {{ $produit->unite }}</td>
                            <td>{{ $m->employe?->nom_complet ?? '—' }}</td>
                            <td>{{ $m->motif ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
