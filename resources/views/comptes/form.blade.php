@extends('layouts.app')

@section('title', $compte->exists ? 'Modifier le compte' : 'Nouveau compte')

@section('content')
    <div class="card" style="max-width: 480px;">
        <form method="POST" action="{{ $compte->exists ? route('comptes.update', $compte) : route('comptes.store') }}">
            @csrf
            @if ($compte->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="name">Nom</label>
                <input type="text" name="name" id="name" value="{{ old('name', $compte->name) }}" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email', $compte->email) }}" required>
            </div>
            <div class="form-group">
                <label for="role">Rôle</label>
                <select name="role" id="role">
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $compte->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe{{ $compte->exists ? ' (laisser vide pour ne pas le changer)' : '' }}</label>
                <input type="password" name="password" id="password" minlength="8" {{ $compte->exists ? '' : 'required' }} autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" minlength="8" {{ $compte->exists ? '' : 'required' }} autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('comptes.index') }}" class="btn">Annuler</a>
        </form>
    </div>
@endsection
