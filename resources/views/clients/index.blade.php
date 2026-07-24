@extends('layouts.app')

@section('title', 'Clients')
@section('subtitle', 'Retrouvez et gérez la liste de vos clients : coordonnées et pièce d\'identité.')

@section('content')
    <div style="display:flex; justify-content: space-between; margin-bottom: 16px;">
        <form method="GET" style="max-width: 320px;">
            <input type="text" name="q" placeholder="Rechercher un client..." value="{{ request('q') }}">
        </form>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Ajouter un client</a>
    </div>

    <div class="card">
        @if ($clients->isEmpty())
            <p class="empty">Aucun client trouvé.</p>
        @else
            <table>
                <thead>
                    <tr><th>Nom</th><th>Téléphone</th><th>E-mail</th><th>Adresse</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr>
                            <td>{{ $client->nom_complet }}</td>
                            <td>{{ $client->telephone }}</td>
                            <td>{{ $client->email ?? '—' }}</td>
                            <td>{{ $client->adresse ?? '—' }}</td>
                            <td>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('clients.destroy', $client) }}" style="display:inline" onsubmit="return confirm('Supprimer ce client ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection
