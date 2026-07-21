<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — Hôtel Golfe Lomé</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="login-page">
        <div class="card login-card">
            <div class="brand" style="margin-bottom: 20px;">
                <span class="brand-dot"></span>
                <span class="brand-name">Hôtel Golfe Lomé</span>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.attempt') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="role">Poste</label>
                    <select name="role" id="role">
                        <option value="receptionniste" @selected(old('role') === 'receptionniste')>Réceptionniste</option>
                        <option value="serveur" @selected(old('role') === 'serveur')>Serveur</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Créer mon compte</button>
            </form>
            <p style="font-size: 12px; color: var(--text-secondary); margin-top: 16px;">
                Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>.<br>
                Les comptes admin et gérant sont créés directement par l'administration.
            </p>
        </div>
    </div>
</body>
</html>
