@extends('layouts.app')

@section('title', 'Comptes')
@section('subtitle', "Comptes de connexion du personnel. Seul un administrateur peut en créer.")

@section('content')
    <div style="display:flex; justify-content: flex-end; margin-bottom: 16px;">
        <a href="{{ route('comptes.create') }}" class="btn btn-primary">+ Créer un compte</a>
    </div>

    <div class="card">
        @if ($comptes->isEmpty())
            <p class="empty">Aucun compte.</p>
        @else
            <table>
                <thead>
                    <tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Créé le</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($comptes as $compte)
                        <tr>
                            <td>{{ $compte->name }}</td>
                            <td>{{ $compte->email }}</td>
                            <td>{{ $roles[$compte->role] ?? $compte->role }}</td>
                            <td>{{ $compte->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>
                                <a href="{{ route('comptes.edit', $compte) }}" class="btn btn-sm">Modifier</a>
                                @unless ($compte->is(auth()->user()))
                                    <form method="POST" action="{{ route('comptes.destroy', $compte) }}" style="display:inline" onsubmit="return confirm('Supprimer ce compte ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $comptes->links() }}</div>
        @endif
    </div>
@endsection
