@extends('layouts.app')

@section('title', 'Tables du restaurant')
@section('subtitle', 'Gérez la capacité et la disponibilité des tables du restaurant.')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('tables-restaurant.create') }}" class="btn btn-primary">+ Ajouter une table</a>
    </div>

    <div class="card">
        @if ($tables->isEmpty())
            <p class="empty">Aucune table enregistrée.</p>
        @else
            <table>
                <thead>
                    <tr><th>N°</th><th>Capacité</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($tables as $t)
                        <tr>
                            <td>{{ $t->numero }}</td>
                            <td>{{ $t->capacite }} pers.</td>
                            <td><span class="badge badge-{{ $t->statut }}">{{ $t->statut }}</span></td>
                            <td>
                                <a href="{{ route('tables-restaurant.edit', $t) }}" class="btn btn-sm">Modifier</a>
                                <form method="POST" action="{{ route('tables-restaurant.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Supprimer cette table ?');">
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
