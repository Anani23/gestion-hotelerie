@extends('layouts.app')

@section('title', 'Réservations')
@section('subtitle', 'Suivez les réservations du check-in au check-out et gérez leur facturation associée.')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">+ Nouvelle réservation</a>
    </div>

    <div class="card">
        @if ($reservations->isEmpty())
            <p class="empty">Aucune réservation.</p>
        @else
            <table>
                <thead>
                    <tr><th>Client</th><th>Chambre</th><th>Arrivée</th><th>Départ</th><th>Statut</th><th>Facture</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $r)
                        <tr>
                            <td>{{ $r->client->nom_complet }}</td>
                            <td>N° {{ $r->chambre->numero }}</td>
                            <td>{{ $r->date_arrivee->format('d/m/Y') }}</td>
                            <td>{{ $r->date_depart->format('d/m/Y') }}</td>
                            <td><span class="badge badge-{{ $r->statut }}">{{ $r->statut }}</span></td>
                            <td>@if($r->facture)<span class="badge badge-{{ $r->facture->statut }}">{{ $r->facture->statut }}</span>@endif</td>
                            <td><a href="{{ route('reservations.show', $r) }}" class="btn btn-sm">Détail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $reservations->links() }}</div>
        @endif
    </div>
@endsection
