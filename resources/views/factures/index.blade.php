@extends('layouts.app')

@section('title', 'Facturation')
@section('subtitle', 'Consultez les factures liées aux réservations et enregistrez les paiements reçus.')

@section('content')
    <div class="card">
        @if ($factures->isEmpty())
            <p class="empty">Aucune facture.</p>
        @else
            <table>
                <thead>
                    <tr><th>Client</th><th>Chambre</th><th>Total</th><th>Payé</th><th>Restant</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($factures as $facture)
                        <tr>
                            <td>{{ $facture->reservation->client->nom_complet }}</td>
                            <td>N° {{ $facture->reservation->chambre->numero }}</td>
                            <td>{{ number_format($facture->montant_total, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($facture->montant_paye, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($facture->montant_restant, 0, ',', ' ') }} F</td>
                            <td><span class="badge badge-{{ $facture->statut }}">{{ $facture->statut }}</span></td>
                            <td><a href="{{ route('reservations.show', $facture->reservation) }}" class="btn btn-sm">Détail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $factures->links() }}</div>
        @endif
    </div>
@endsection
