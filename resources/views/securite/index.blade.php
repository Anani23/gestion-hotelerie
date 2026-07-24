@extends('layouts.app')

@section('title', 'Registre des visiteurs')
@section('subtitle', "Enregistrez les entrées et sorties des visiteurs, sous la responsabilité d'un gardien.")

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('securite.create') }}" class="btn btn-primary">+ Enregistrer une entrée</a>
    </div>

    <div class="card">
        @if ($visites->isEmpty())
            <p class="empty">Aucune visite enregistrée.</p>
        @else
            <table>
                <thead>
                    <tr><th>Visiteur</th><th>Motif</th><th>Chambre</th><th>Gardien</th><th>Entrée</th><th>Sortie</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($visites as $v)
                        <tr>
                            <td>{{ $v->nom_visiteur }}</td>
                            <td>{{ $v->motif ?? '—' }}</td>
                            <td>{{ $v->chambre ? 'N° ' . $v->chambre->numero : '—' }}</td>
                            <td>{{ $v->gardien?->nom_complet ?? '—' }}</td>
                            <td>{{ $v->heure_entree->format('d/m/Y H:i') }}</td>
                            <td>
                                @if ($v->heure_sortie)
                                    {{ $v->heure_sortie->format('d/m/Y H:i') }}
                                @else
                                    <span class="badge badge-en_cours">présent</span>
                                @endif
                            </td>
                            <td>
                                @if (!$v->heure_sortie)
                                    <form method="POST" action="{{ route('securite.sortie', $v) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm">Enregistrer la sortie</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $visites->links() }}</div>
        @endif
    </div>
@endsection
