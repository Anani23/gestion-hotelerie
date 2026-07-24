@extends('layouts.app')

@section('title', 'Personnel')
@section('subtitle', "Gérez le personnel de l'hôtel par poste : réception, service, cuisine, sécurité, livraison...")

@php
$postes = ['receptionniste' => 'Réceptionniste', 'serveur' => 'Serveur', 'cuisinier' => 'Cuisinier', 'gardien' => 'Gardien', 'femme_de_chambre' => 'Femme de chambre', 'gerant' => 'Gérant', 'livreur' => 'Livreur', 'autre' => 'Autre'];
@endphp

@section('content')
    <div style="display:flex; justify-content: space-between; margin-bottom: 16px;">
        <form method="GET" style="display:flex; gap:8px;">
            <select name="poste" onchange="this.form.submit()">
                <option value="">Tous les postes</option>
                @foreach ($postes as $value => $label)
                    <option value="{{ $value }}" @selected(request('poste') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('employes.create') }}" class="btn btn-primary">+ Ajouter un employé</a>
    </div>

    <div class="card">
        @if ($employes->isEmpty())
            <p class="empty">Aucun employé trouvé.</p>
        @else
            <table>
                <thead>
                    <tr><th>Nom</th><th>Poste</th><th>Téléphone</th><th>Embauché le</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($employes as $employe)
                        <tr>
                            <td>{{ $employe->nom_complet }}</td>
                            <td>{{ $postes[$employe->poste] }}</td>
                            <td>{{ $employe->telephone }}</td>
                            <td>{{ $employe->date_embauche?->format('d/m/Y') ?? '—' }}</td>
                            <td><span class="badge {{ $employe->statut === 'actif' ? 'badge-libre' : 'badge-maintenance' }}">{{ $employe->statut }}</span></td>
                            <td>
                                <a href="{{ route('employes.edit', $employe) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('employes.destroy', $employe) }}" style="display:inline" onsubmit="return confirm('Supprimer cet employé ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $employes->links() }}</div>
        @endif
    </div>
@endsection
