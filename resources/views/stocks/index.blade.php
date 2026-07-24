@extends('layouts.app')

@section('title', 'Stocks')
@section('subtitle', 'Suivez les quantités en stock et soyez alerté avant une rupture.')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('stocks.create') }}" class="btn btn-primary">+ Ajouter un produit</a>
    </div>

    <div class="card">
        @if ($produits->isEmpty())
            <p class="empty">Aucun produit en stock.</p>
        @else
            <table>
                <thead>
                    <tr><th>Nom</th><th>Catégorie</th><th>Quantité</th><th>Seuil d'alerte</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <td>{{ $produit->nom }}</td>
                            <td>{{ ucfirst($produit->categorie) }}</td>
                            <td>
                                {{ $produit->quantite }} {{ $produit->unite }}
                                @if ($produit->stock_bas)
                                    <span class="badge badge-annulee">Stock bas</span>
                                @endif
                            </td>
                            <td>{{ $produit->seuil_alerte }} {{ $produit->unite }}</td>
                            <td>
                                <a href="{{ route('stocks.show', $produit) }}" class="btn btn-sm">Mouvements</a>
                                <a href="{{ route('stocks.edit', $produit) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('stocks.destroy', $produit) }}" style="display:inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
