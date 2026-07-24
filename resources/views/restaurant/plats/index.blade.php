@extends('layouts.app')

@section('title', 'Menu du restaurant')
@section('subtitle', 'Composez le menu : catégorie, prix et disponibilité de chaque plat.')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('plats.create') }}" class="btn btn-primary">+ Ajouter un plat</a>
    </div>

    <div class="card">
        @if ($plats->isEmpty())
            <p class="empty">Aucun plat au menu.</p>
        @else
            <table>
                <thead>
                    <tr><th></th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Disponible</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($plats as $plat)
                        <tr>
                            <td>
                                @if ($plat->image)
                                    <img src="{{ asset('storage/' . $plat->image) }}" alt="{{ $plat->nom }}" style="width:48px; height:48px; object-fit:cover; border-radius:6px;">
                                @endif
                            </td>
                            <td>{{ $plat->nom }}</td>
                            <td>{{ ucfirst($plat->categorie) }}</td>
                            <td>{{ number_format($plat->prix, 0, ',', ' ') }} F</td>
                            <td><span class="badge {{ $plat->disponible ? 'badge-libre' : 'badge-maintenance' }}">{{ $plat->disponible ? 'Oui' : 'Non' }}</span></td>
                            <td>
                                <a href="{{ route('plats.edit', $plat) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('plats.destroy', $plat) }}" style="display:inline" onsubmit="return confirm('Supprimer ce plat ?');">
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
