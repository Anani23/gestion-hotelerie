@extends('layouts.app')

@section('title', 'Commandes restaurant')
@section('subtitle', "Gérez les commandes en salle ou à emporter, du premier article jusqu'au paiement.")

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('commandes.create') }}" class="btn btn-primary">+ Nouvelle commande</a>
    </div>

    <div class="card">
        @if ($commandes->isEmpty())
            <p class="empty">Aucune commande.</p>
        @else
            <table>
                <thead>
                    <tr><th>Table</th><th>Serveur</th><th>Client</th><th>Total</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($commandes as $commande)
                        <tr>
                            <td>
                                @if ($commande->table?->numero)
                                    N° {{ $commande->table->numero }}
                                @elseif ($commande->type === 'livraison')
                                    Livraison
                                @else
                                    À emporter
                                @endif
                            </td>
                            <td>{{ $commande->employe?->nom_complet ?? '—' }}</td>
                            <td>{{ $commande->client?->nom_complet ?? '—' }}</td>
                            <td>{{ number_format($commande->total, 0, ',', ' ') }} F</td>
                            <td><span class="badge badge-{{ $commande->statut }}">{{ $commande->statut }}</span></td>
                            <td><a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm">Détail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $commandes->links() }}</div>
        @endif
    </div>
@endsection
