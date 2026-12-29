<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Hôtel Golfe Lomé</title>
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
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
            </form>
            <p style="font-size: 12px; color: var(--text-secondary); margin-top: 16px;">
                Pas de compte ? Demandez à l'administrateur de l'hôtel de vous en créer un.
            </p>
            @if (app()->environment('local'))
                <p style="font-size: 12px; color: var(--text-secondary); margin-top: 8px;">
                    Comptes de démonstration (en local uniquement, mot de passe : password) :<br>
                    admin@hotel-lome.tg · gerant@hotel-lome.tg · reception@hotel-lome.tg · serveur@hotel-lome.tg
                </p>
            @endif
        </div>
    </div>
</body>
</html>
