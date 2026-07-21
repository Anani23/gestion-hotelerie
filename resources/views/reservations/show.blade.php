@extends('layouts.app')

@section('title', 'Réservation #' . $reservation->id)

@section('content')
    <div class="card" style="max-width: 560px; margin-bottom: 20px;">
        <h3 style="margin-top:0;">{{ $reservation->client->nom_complet }}</h3>
        <table>
            <tr><td style="color:var(--text-secondary);">Chambre</td><td>N° {{ $reservation->chambre->numero }} ({{ ucfirst($reservation->chambre->type) }})</td></tr>
            <tr><td style="color:var(--text-secondary);">Arrivée</td><td>{{ $reservation->date_arrivee->format('d/m/Y') }}</td></tr>
            <tr><td style="color:var(--text-secondary);">Départ</td><td>{{ $reservation->date_depart->format('d/m/Y') }}</td></tr>
            <tr><td style="color:var(--text-secondary);">Nuits</td><td>{{ $reservation->nombre_nuits }}</td></tr>
            <tr><td style="color:var(--text-secondary);">Personnes</td><td>{{ $reservation->nombre_personnes }}</td></tr>
            <tr><td style="color:var(--text-secondary);">Statut</td><td><span class="badge badge-{{ $reservation->statut }}">{{ $reservation->statut }}</span></td></tr>
            @if ($reservation->notes)
            <tr><td style="color:var(--text-secondary);">Notes</td><td>{{ $reservation->notes }}</td></tr>
            @endif
        </table>

        <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
            @if ($reservation->statut === 'confirmee')
                <form method="POST" action="{{ route('reservations.statut', $reservation) }}">
                    @csrf
                    <input type="hidden" name="statut" value="en_cours">
                    <button type="submit" class="btn btn-teal">Check-in</button>
                </form>
                <form method="POST" action="{{ route('reservations.statut', $reservation) }}">
                    @csrf
                    <input type="hidden" name="statut" value="annulee">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Annuler cette réservation ?');">Annuler</button>
                </form>
            @elseif ($reservation->statut === 'en_cours')
                <form method="POST" action="{{ route('reservations.statut', $reservation) }}">
                    @csrf
                    <input type="hidden" name="statut" value="terminee">
                    <button type="submit" class="btn btn-primary">Check-out</button>
                </form>
            @endif
        </div>
    </div>

    @if ($reservation->facture)
        <div class="card" style="max-width: 560px;">
            <h3 style="margin-top:0;">Facture</h3>
            <table>
                <tr><td style="color:var(--text-secondary);">Total</td><td>{{ number_format($reservation->facture->montant_total, 0, ',', ' ') }} F</td></tr>
                <tr><td style="color:var(--text-secondary);">Payé</td><td>{{ number_format($reservation->facture->montant_paye, 0, ',', ' ') }} F</td></tr>
                <tr><td style="color:var(--text-secondary);">Restant</td><td>{{ number_format($reservation->facture->montant_restant, 0, ',', ' ') }} F</td></tr>
                <tr><td style="color:var(--text-secondary);">Statut</td><td><span class="badge badge-{{ $reservation->facture->statut }}">{{ $reservation->facture->statut }}</span></td></tr>
            </table>

            @if ($reservation->facture->statut !== 'payee')
                <form method="POST" action="{{ route('factures.paiement', $reservation->facture) }}" style="margin-top:16px; display:flex; gap:8px; align-items:end;">
                    @csrf
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="montant">Montant reçu (F)</label>
                        <input type="number" name="montant" id="montant" min="1" required style="width:140px;">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="mode_paiement">Mode</label>
                        <select name="mode_paiement" id="mode_paiement">
                            <option value="especes">Espèces</option>
                            <option value="mobile_money">Mobile money</option>
                            <option value="carte">Carte</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Enregistrer le paiement</button>
                </form>
            @endif
        </div>
    @endif
@endsection
