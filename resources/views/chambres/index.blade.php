@extends('layouts.app')

@section('title', 'Chambres')
@section('subtitle', "Gérez les chambres de l'hôtel : numéro, type, tarif par nuit et statut (libre, occupée, maintenance).")

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('chambres.create') }}" class="btn btn-primary">+ Ajouter une chambre</a>
    </div>

    <div class="card">
        @if ($chambres->isEmpty())
            <p class="empty">Aucune chambre enregistrée.</p>
        @else
            <table>
                <thead>
                    <tr><th></th><th>N°</th><th>Type</th><th>Étage</th><th>Prix/nuit</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($chambres as $chambre)
                        <tr>
                            <td>
                                @if ($chambre->image)
                                    <img src="{{ asset('storage/' . $chambre->image) }}" alt="Chambre {{ $chambre->numero }}" style="width:48px; height:48px; object-fit:cover; border-radius:6px;">
                                @endif
                            </td>
                            <td>{{ $chambre->numero }}</td>
                            <td>{{ ucfirst($chambre->type) }}</td>
                            <td>{{ $chambre->etage }}</td>
                            <td>{{ number_format($chambre->prix_nuit, 0, ',', ' ') }} F</td>
                            <td><span class="badge badge-{{ $chambre->statut }}">{{ $chambre->statut }}</span></td>
                            <td>
                                <a href="{{ route('chambres.edit', $chambre) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('chambres.destroy', $chambre) }}" style="display:inline" onsubmit="return confirm('Supprimer cette chambre ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $chambres->links() }}</div>
        @endif
    </div>
@endsection
