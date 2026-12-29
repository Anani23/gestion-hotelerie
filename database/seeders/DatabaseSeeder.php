<?php

namespace Database\Seeders;

use App\Models\Chambre;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Employe;
use App\Models\Facture;
use App\Models\Plat;
use App\Models\ProduitStock;
use App\Models\Reservation;
use App\Models\TableRestaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Données de démonstration : jamais en production, où elles créeraient
        // des comptes avec un mot de passe connu de tous.
        if (app()->environment('production')) {
            $this->command?->warn("Seeder de démonstration ignoré en production. Créez l'administrateur avec : php artisan hotel:creer-admin");

            return;
        }

        $comptes = [
            ['email' => 'admin@hotel-lome.tg', 'name' => 'Admin Hôtel', 'role' => 'admin'],
            ['email' => 'gerant@hotel-lome.tg', 'name' => 'Gérant Hôtel', 'role' => 'gerant'],
            ['email' => 'reception@hotel-lome.tg', 'name' => 'Réception', 'role' => 'receptionniste'],
            ['email' => 'serveur@hotel-lome.tg', 'name' => 'Serveur Restaurant', 'role' => 'serveur'],
        ];

        foreach ($comptes as $compte) {
            $user = User::firstOrCreate(
                ['email' => $compte['email']],
                ['name' => $compte['name'], 'password' => bcrypt('password'), 'role' => $compte['role']]
            );
            $user->update(['role' => $compte['role']]);
        }

        $chambres = [
            ['numero' => '101', 'type' => 'standard', 'etage' => 1, 'prix_nuit' => 25000, 'statut' => 'libre', 'description' => 'Chambre standard avec vue sur cour.'],
            ['numero' => '102', 'type' => 'standard', 'etage' => 1, 'prix_nuit' => 25000, 'statut' => 'occupee', 'description' => 'Chambre standard, lit double.'],
            ['numero' => '103', 'type' => 'standard', 'etage' => 1, 'prix_nuit' => 25000, 'statut' => 'maintenance', 'description' => 'Climatisation en réparation.'],
            ['numero' => '201', 'type' => 'deluxe', 'etage' => 2, 'prix_nuit' => 45000, 'statut' => 'libre', 'description' => 'Chambre deluxe avec balcon vue mer.'],
            ['numero' => '202', 'type' => 'deluxe', 'etage' => 2, 'prix_nuit' => 45000, 'statut' => 'occupee', 'description' => 'Chambre deluxe, vue mer.'],
            ['numero' => '203', 'type' => 'deluxe', 'etage' => 2, 'prix_nuit' => 45000, 'statut' => 'libre', 'description' => 'Chambre deluxe, vue jardin.'],
            ['numero' => '301', 'type' => 'suite', 'etage' => 3, 'prix_nuit' => 85000, 'statut' => 'libre', 'description' => 'Suite avec salon séparé et vue sur le golfe.'],
            ['numero' => '302', 'type' => 'suite', 'etage' => 3, 'prix_nuit' => 95000, 'statut' => 'occupee', 'description' => 'Suite présidentielle, jacuzzi privé.'],
        ];

        foreach ($chambres as $data) {
            Chambre::firstOrCreate(['numero' => $data['numero']], $data);
        }

        $clients = [
            ['nom' => 'Amouzou', 'prenom' => 'Koffi', 'telephone' => '+228 90 12 34 56', 'email' => 'koffi.amouzou@example.tg', 'adresse' => 'Quartier Bè, Lomé', 'piece_identite' => 'CNI 0021458796'],
            ['nom' => 'Adjovi', 'prenom' => 'Akossiwa', 'telephone' => '+228 91 23 45 67', 'email' => 'akossiwa.adjovi@example.tg', 'adresse' => 'Tokoin, Lomé', 'piece_identite' => 'CNI 0034521879'],
            ['nom' => 'Kponton', 'prenom' => 'Yao', 'telephone' => '+228 92 34 56 78', 'email' => null, 'adresse' => 'Agoè, Lomé', 'piece_identite' => 'Passeport TG0219873'],
            ['nom' => 'Mensah', 'prenom' => 'Afi', 'telephone' => '+228 93 45 67 89', 'email' => 'afi.mensah@example.tg', 'adresse' => 'Adidogomé, Lomé', 'piece_identite' => 'CNI 0056321478'],
        ];

        foreach ($clients as $data) {
            Client::firstOrCreate(['telephone' => $data['telephone']], $data);
        }

        if (Reservation::count() === 0) {
            $client1 = Client::where('telephone', '+228 91 23 45 67')->first();
            $chambre1 = Chambre::where('numero', '102')->first();
            $r1 = Reservation::create([
                'client_id' => $client1->id,
                'chambre_id' => $chambre1->id,
                'date_arrivee' => Carbon::today()->subDays(1),
                'date_depart' => Carbon::today()->addDays(2),
                'nombre_personnes' => 2,
                'statut' => 'en_cours',
                'notes' => 'Voyage d\'affaires.',
            ]);
            Facture::create([
                'reservation_id' => $r1->id,
                'montant_total' => 3 * $chambre1->prix_nuit,
                'montant_paye' => $chambre1->prix_nuit,
                'mode_paiement' => 'mobile_money',
                'statut' => 'partielle',
            ]);

            $client2 = Client::where('telephone', '+228 90 12 34 56')->first();
            $chambre2 = Chambre::where('numero', '301')->first();
            $r2 = Reservation::create([
                'client_id' => $client2->id,
                'chambre_id' => $chambre2->id,
                'date_arrivee' => Carbon::today(),
                'date_depart' => Carbon::today()->addDays(3),
                'nombre_personnes' => 1,
                'statut' => 'confirmee',
            ]);
            Facture::create([
                'reservation_id' => $r2->id,
                'montant_total' => 3 * $chambre2->prix_nuit,
                'montant_paye' => 0,
                'statut' => 'impayee',
            ]);
        }

        $employes = [
            ['nom' => 'Doe', 'prenom' => 'Esther', 'poste' => 'receptionniste', 'telephone' => '+228 96 11 22 33', 'email' => 'esther.doe@hotel-lome.tg', 'date_embauche' => '2024-03-01', 'salaire' => 120000, 'statut' => 'actif'],
            ['nom' => 'Agbeko', 'prenom' => 'Sena', 'poste' => 'serveur', 'telephone' => '+228 96 22 33 44', 'email' => null, 'date_embauche' => '2024-06-15', 'salaire' => 90000, 'statut' => 'actif'],
            ['nom' => 'Toklo', 'prenom' => 'Bakomè', 'poste' => 'serveur', 'telephone' => '+228 96 33 44 55', 'email' => null, 'date_embauche' => '2025-01-10', 'salaire' => 90000, 'statut' => 'actif'],
            ['nom' => 'Kokou', 'prenom' => 'Edem', 'poste' => 'cuisinier', 'telephone' => '+228 96 44 55 66', 'email' => null, 'date_embauche' => '2023-11-20', 'salaire' => 110000, 'statut' => 'actif'],
            ['nom' => 'Alowonou', 'prenom' => 'Kossi', 'poste' => 'gardien', 'telephone' => '+228 96 55 66 77', 'email' => null, 'date_embauche' => '2023-05-01', 'salaire' => 85000, 'statut' => 'actif'],
            ['nom' => 'Sika', 'prenom' => 'Abra', 'poste' => 'femme_de_chambre', 'telephone' => '+228 96 66 77 88', 'email' => null, 'date_embauche' => '2024-09-01', 'salaire' => 80000, 'statut' => 'actif'],
            ['nom' => 'Amah', 'prenom' => 'Fiawoo', 'poste' => 'livreur', 'telephone' => '+228 96 77 88 99', 'email' => null, 'date_embauche' => '2025-02-01', 'salaire' => 75000, 'statut' => 'actif'],
        ];

        foreach ($employes as $data) {
            Employe::firstOrCreate(['telephone' => $data['telephone']], $data);
        }

        $tables = [
            ['numero' => 'T1', 'capacite' => 2, 'statut' => 'libre'],
            ['numero' => 'T2', 'capacite' => 4, 'statut' => 'occupee'],
            ['numero' => 'T3', 'capacite' => 4, 'statut' => 'libre'],
            ['numero' => 'T4', 'capacite' => 6, 'statut' => 'libre'],
        ];

        foreach ($tables as $data) {
            TableRestaurant::firstOrCreate(['numero' => $data['numero']], $data);
        }

        $plats = [
            ['nom' => 'Jus de bissap', 'categorie' => 'boisson', 'prix' => 1500, 'disponible' => true],
            ['nom' => 'Jus de gingembre', 'categorie' => 'boisson', 'prix' => 1500, 'disponible' => true],
            ['nom' => 'Salade avocat crevettes', 'categorie' => 'entree', 'prix' => 3500, 'disponible' => true],
            ['nom' => 'Poulet braisé DTC', 'categorie' => 'plat', 'prix' => 6000, 'disponible' => true],
            ['nom' => 'Poisson braisé attiéké', 'categorie' => 'plat', 'prix' => 7000, 'disponible' => true],
            ['nom' => 'Riz sauce arachide', 'categorie' => 'plat', 'prix' => 4500, 'disponible' => true],
            ['nom' => 'Fondant au chocolat', 'categorie' => 'dessert', 'prix' => 2500, 'disponible' => true],
        ];

        foreach ($plats as $data) {
            Plat::firstOrCreate(['nom' => $data['nom']], $data);
        }

        if (Commande::count() === 0) {
            $tableOccupee = TableRestaurant::where('numero', 'T2')->first();
            $serveur = Employe::where('poste', 'serveur')->first();
            $commande = Commande::create([
                'table_restaurant_id' => $tableOccupee->id,
                'employe_id' => $serveur->id,
                'statut' => 'en_cours',
            ]);
            $pouletBraise = Plat::where('nom', 'Poulet braisé DTC')->first();
            $bissap = Plat::where('nom', 'Jus de bissap')->first();
            $commande->lignes()->create(['plat_id' => $pouletBraise->id, 'quantite' => 2, 'prix_unitaire' => $pouletBraise->prix]);
            $commande->lignes()->create(['plat_id' => $bissap->id, 'quantite' => 2, 'prix_unitaire' => $bissap->prix]);
        }

        if (Commande::where('type', 'livraison')->count() === 0) {
            $clientLivraison = Client::where('telephone', '+228 92 34 56 78')->first();
            $livreur = Employe::where('poste', 'livreur')->first();
            $riz = Plat::where('nom', 'Riz sauce arachide')->first();
            $livraison = Commande::create([
                'client_id' => $clientLivraison->id,
                'type' => 'livraison',
                'adresse_livraison' => $clientLivraison->adresse,
                'telephone_livraison' => $clientLivraison->telephone,
                'livreur_id' => $livreur->id,
                'frais_livraison' => 1000,
                'statut' => 'en_livraison',
            ]);
            $livraison->lignes()->create(['plat_id' => $riz->id, 'quantite' => 1, 'prix_unitaire' => $riz->prix]);
        }

        $produitsStock = [
            ['nom' => 'Riz', 'categorie' => 'alimentaire', 'unite' => 'kg', 'quantite' => 80, 'seuil_alerte' => 20],
            ['nom' => 'Poulet', 'categorie' => 'alimentaire', 'unite' => 'kg', 'quantite' => 15, 'seuil_alerte' => 20],
            ['nom' => 'Eau minérale', 'categorie' => 'boisson', 'unite' => 'carton', 'quantite' => 40, 'seuil_alerte' => 10],
            ['nom' => 'Draps de lit', 'categorie' => 'linge', 'unite' => 'unite', 'quantite' => 30, 'seuil_alerte' => 10],
            ['nom' => 'Savon / produits d\'entretien', 'categorie' => 'entretien', 'unite' => 'unite', 'quantite' => 8, 'seuil_alerte' => 15],
        ];

        foreach ($produitsStock as $data) {
            ProduitStock::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
