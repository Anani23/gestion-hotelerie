<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Crée (ou promeut) un compte administrateur.
 * Le mot de passe est demandé à l'écran : il n'est jamais écrit dans le code.
 *
 *   php artisan hotel:creer-admin
 *   php artisan hotel:creer-admin --email=admin@exemple.tg --nom="Admin Hôtel"
 */
class CreerAdmin extends Command
{
    protected $signature = 'hotel:creer-admin {--email= : E-mail du compte} {--nom= : Nom affiché}';

    protected $description = "Créer un compte administrateur (mot de passe demandé à l'écran)";

    public function handle()
    {
        $email = $this->option('email') ?: $this->ask('E-mail de l\'administrateur');
        $nom = $this->option('nom') ?: $this->ask('Nom affiché', 'Administrateur');

        $existant = User::where('email', $email)->first();
        if ($existant) {
            if ($existant->role === 'admin') {
                $this->info("Ce compte est déjà administrateur.");
                if (! $this->confirm('Changer son mot de passe ?', false)) {
                    return self::SUCCESS;
                }
            } elseif (! $this->confirm("Un compte existe déjà avec cet e-mail (rôle : {$existant->role}). Le passer administrateur ?", false)) {
                return self::FAILURE;
            }
        }

        $motDePasse = $this->secret('Mot de passe (8 caractères minimum)');
        $confirmation = $this->secret('Confirmer le mot de passe');

        $validation = Validator::make(
            ['email' => $email, 'name' => $nom, 'password' => $motDePasse, 'password_confirmation' => $confirmation],
            ['email' => 'required|email|max:150', 'name' => 'required|string|max:100', 'password' => 'required|string|min:8|confirmed']
        );

        if ($validation->fails()) {
            foreach ($validation->errors()->all() as $erreur) {
                $this->error($erreur);
            }

            return self::FAILURE;
        }

        $user = $existant ?? new User(['email' => $email]);
        $user->name = $existant ? $user->name : $nom;
        $user->role = 'admin';
        $user->password = Hash::make($motDePasse);
        $user->save();

        $this->info("Administrateur prêt : {$user->email}");

        return self::SUCCESS;
    }
}
