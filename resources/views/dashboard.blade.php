@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('subtitle', "Vue d'ensemble de l'activité de l'hôtel : occupation, arrivées du jour et revenus.")

@section('content')
    @include('partials.image-strip')

    @if (! $voitReception)
        <div class="card">
            <p>Bienvenue {{ auth()->user()->name }}. Utilisez le menu ci-dessus pour accéder à votre espace.</p>
        </div>
    @else
    <div class="stat-grid">
        <div class="stat-card stat-coral">
            <div class="label">Taux d'occupation</div>
            <div class="value">{{ $tauxOccupation }}%</div>
        </div>
        <div class="stat-card stat-teal">
            <div class="label">Chambres libres</div>
            <div class="value">{{ $chambresLibres }} / {{ $totalChambres }}</div>
        </div>
        <div class="stat-card stat-neutral">
            <div class="label">Arrivées aujourd'hui</div>
            <div class="value">{{ $arriveesAujourdhui->count() }}</div>
        </div>
        <div class="stat-card stat-gold">
            <div class="label">Revenu du jour</div>
            <div class="value">{{ number_format($revenuJour, 0, ',', ' ') }} F</div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <h3 style="margin-top: 0;">Arrivées attendues aujourd'hui</h3>
        @if ($arriveesAujourdhui->isEmpty())
            <p class="empty">Aucune arrivée prévue aujourd'hui.</p>
        @else
            <table>
                <thead>
                    <tr><th>Client</th><th>Chambre</th><th>Personnes</th><th>Statut</th></tr>
                </thead>
                <tbody>
                    @foreach ($arriveesAujourdhui as $r)
                        <tr>
                            <td>{{ $r->client->nom_complet }}</td>
                            <td>N° {{ $r->chambre->numero }}</td>
                            <td>{{ $r->nombre_personnes }}</td>
                            <td><span class="badge badge-{{ $r->statut }}">{{ $r->statut }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h3 style="margin-top: 0;">Dernières réservations</h3>
        @if ($dernieresReservations->isEmpty())
            <p class="empty">Aucune réservation pour l'instant. <a href="{{ route('reservations.create') }}">Créer la première</a>.</p>
        @else
            <table>
                <thead>
                    <tr><th>Client</th><th>Chambre</th><th>Arrivée</th><th>Départ</th><th>Statut</th></tr>
                </thead>
                <tbody>
                    @foreach ($dernieresReservations as $r)
                        <tr>
                            <td>{{ $r->client->nom_complet }}</td>
                            <td>N° {{ $r->chambre->numero }}</td>
                            <td>{{ $r->date_arrivee->format('d/m/Y') }}</td>
                            <td>{{ $r->date_depart->format('d/m/Y') }}</td>
                            <td><span class="badge badge-{{ $r->statut }}">{{ $r->statut }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @endif
@endsection
