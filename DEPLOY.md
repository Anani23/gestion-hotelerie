# Déploiement en ligne — Gestion Hôtel (Hôtel Golfe Lomé)

Ce guide vous emmène pas à pas jusqu'à une application accessible publiquement
sur **Railway**. Je ne peux pas créer de comptes ni entrer d'informations de
paiement à votre place : les étapes marquées **[VOUS]** sont à faire
vous-même. Le reste a déjà été préparé dans le code (Dockerfile, script de
démarrage, configuration).

## 0. État actuel du code

- Le dépôt Git a été initialisé localement dans `gestion-hotel` et un premier
  commit a été créé. **Aucun remote GitHub n'existe encore** — c'est à vous
  de créer le dépôt et de le relier (étape 1).
- `Dockerfile`, `docker-compose.yml` (pour tester en local) et
  `docker/entrypoint.sh` sont prêts. **Je n'ai pas pu tester le build Docker
  moi-même : Docker n'est pas installé sur cette machine.** Le Dockerfile
  suit les pratiques standard pour Laravel (PHP 8.0 + Apache + extensions
  pdo_mysql/gd/zip), mais faites un premier test avant de vous y fier
  aveuglément — voir étape 1bis ci-dessous si vous avez Docker Desktop.

## 1. [VOUS] Créer le dépôt GitHub et pousser le code

```bash
cd "C:\xampp\htdocs\gestion-hotel"
git remote add origin https://github.com/VOTRE-COMPTE/gestion-hotel.git
git push -u origin master
```

(Créez d'abord le dépôt vide sur github.com si ce n'est pas fait.)

## 1bis. [VOUS, optionnel] Tester le build Docker en local

Si vous avez Docker Desktop installé :

```bash
cd "C:\xampp\htdocs\gestion-hotel"
docker compose up --build
```

Ouvrez http://localhost:8080 — l'application doit répondre (page de
connexion). `docker compose down -v` pour tout arrêter et nettoyer.

## 2. [VOUS] Créer un compte Railway et déployer

1. Allez sur [railway.app](https://railway.app) et créez un compte (via
   GitHub, c'est le plus simple).
2. **New Project → Deploy from GitHub repo** → sélectionnez `gestion-hotel`.
3. Railway détecte automatiquement le `Dockerfile` à la racine et construit
   l'image.
4. Dans le même projet Railway, cliquez **+ New → Database → Add MySQL**
   pour provisionner une base.
5. Ouvrez le service de l'application → onglet **Variables** → ajoutez :

   | Variable | Valeur |
   |---|---|
   | `APP_NAME` | `Gestion Hotel` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | une clé générée (voir note ci-dessous) |
   | `APP_URL` | `https://votre-app.up.railway.app` (à ajuster après l'étape 6) |
   | `DB_CONNECTION` | `mysql` |
   | `DB_HOST` | `${{MySQL.MYSQLHOST}}` |
   | `DB_PORT` | `${{MySQL.MYSQLPORT}}` |
   | `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
   | `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
   | `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |

   (La syntaxe `${{MySQL.XXX}}` est la référence Railway vers les variables
   du plugin MySQL — Railway vous les propose en autocomplétion.)

   Pour générer `APP_KEY` : en local, `php artisan key:generate --show`
   affiche une clé `base64:...` que vous copiez-collez ici (ne réutilisez
   pas celle du `.env` local qui n'est pas versionnée).

6. Onglet **Settings → Networking → Generate Domain** pour obtenir une URL
   publique du type `https://gestion-hotel-xxxx.up.railway.app`. Revenez
   ensuite mettre à jour `APP_URL` avec cette adresse (étape 5).
7. Onglet **Settings → Volumes → New Volume**, montez-le sur
   `/var/www/html/storage/app/public`. Sans ça, les photos de chambres et de
   plats seront perdues à chaque redéploiement.
8. Attendez la fin du déploiement (le script `docker/entrypoint.sh` lance
   automatiquement les migrations), puis ouvrez l'URL Railway : la page de
   connexion doit s'afficher.

## 3. Vérification

Il n'y a pas d'inscription publique. Créez le premier administrateur depuis
l'onglet **Shell** de Railway :

```bash
php artisan hotel:creer-admin
```

La commande demande l'e-mail, le nom et le mot de passe (rien n'est écrit dans
le code). Connectez-vous ensuite avec ce compte : le menu **Comptes** permet à
l'administrateur de créer les comptes gérant, réceptionniste et serveur.

Le seeder de démonstration (`php artisan db:seed`) ne fait rien en
production, car ses comptes ont tous le mot de passe `password`.

## 4. Limitations connues à garder en tête

- **Emails** : `MAIL_MAILER` n'est pas configuré pour un vrai fournisseur —
  les fonctionnalités qui enverraient un e-mail (reset de mot de passe,
  notifications) échoueront tant que vous n'ajoutez pas un service SMTP
  (Mailgun, Resend, etc.) en variables Railway.
- **Photos uploadées** : nécessitent le volume Railway monté à l'étape 2.7.
  Sans lui, les images de chambres/plats disparaissent à chaque
  redéploiement.
- **Comptes** : seul un administrateur connecté crée les comptes (menu
  **Comptes**). Le premier administrateur se crée avec
  `php artisan hotel:creer-admin`.
- **Redéploiements automatiques** : Railway redéploie automatiquement à
  chaque `git push` sur `master` une fois connecté — pas besoin de repasser
  par ce guide pour les mises à jour suivantes.
