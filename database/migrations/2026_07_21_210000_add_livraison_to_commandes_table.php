<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->enum('type', ['sur_place', 'emporter', 'livraison'])->default('sur_place')->after('client_id');
            $table->string('adresse_livraison')->nullable()->after('type');
            $table->string('telephone_livraison')->nullable()->after('adresse_livraison');
            $table->foreignId('livreur_id')->nullable()->after('telephone_livraison')->constrained('employes')->nullOnDelete();
            $table->unsignedInteger('frais_livraison')->default(0)->after('livreur_id');
        });

        // MODIFY n'existe qu'en MySQL : on l'ignore sur SQLite (tests automatiques).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE commandes MODIFY statut ENUM('en_cours', 'en_livraison', 'servie', 'payee', 'annulee') NOT NULL DEFAULT 'en_cours'");

            DB::statement("ALTER TABLE employes MODIFY poste ENUM('receptionniste', 'serveur', 'cuisinier', 'gardien', 'femme_de_chambre', 'gerant', 'livreur', 'autre') NOT NULL DEFAULT 'autre'");
        }
    }

    public function down()
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('livreur_id');
            $table->dropColumn(['type', 'adresse_livraison', 'telephone_livraison', 'frais_livraison']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE commandes MODIFY statut ENUM('en_cours', 'servie', 'payee', 'annulee') NOT NULL DEFAULT 'en_cours'");
            DB::statement("ALTER TABLE employes MODIFY poste ENUM('receptionniste', 'serveur', 'cuisinier', 'gardien', 'femme_de_chambre', 'gerant', 'autre') NOT NULL DEFAULT 'autre'");
        }
    }
};
