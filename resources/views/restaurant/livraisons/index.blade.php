@extends('layouts.app')

@section('title', 'Livraisons')
@section('subtitle', 'Suivez les commandes en livraison : adresse, livreur assigné et statut jusqu\'à la remise au client.')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('livraisons.create') }}" class="btn btn-primary">+ Nouvelle livraison</a>
    </div>

    <div class="card">
        @if ($livraisons->isEmpty())
            <p class="empty">Aucune livraison.</p>
        @else
            <table>
                <thead>
                    <tr><th>Client</th><th>Adresse</th><th>Livreur</th><th>Total</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($livraisons as $l)
                        <tr>
                            <td>{{ $l->client?->nom_complet ?? '—' }}</td>
                            <td>{{ $l->adresse_livraison }}</td>
                            <td>{{ $l->livreur?->nom_complet ?? '—' }}</td>
                            <td>{{ number_format($l->total_general, 0, ',', ' ') }} F</td>
                            <td><span class="badge badge-{{ $l->statut }}">{{ $l->statut }}</span></td>
                            <td><a href="{{ route('commandes.show', $l) }}" class="btn btn-sm">Détail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $livraisons->links() }}</div>
        @endif
    </div>
@endsection
