<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->enum('poste', ['receptionniste', 'serveur', 'cuisinier', 'gardien', 'femme_de_chambre', 'gerant', 'autre'])->default('autre');
            $table->string('telephone');
            $table->string('email')->nullable();
            $table->date('date_embauche')->nullable();
            $table->unsignedBigInteger('salaire')->nullable();
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employes');
    }
};
