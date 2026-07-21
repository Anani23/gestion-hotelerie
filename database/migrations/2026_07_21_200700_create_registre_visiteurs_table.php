<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registre_visiteurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom_visiteur');
            $table->string('motif')->nullable();
            $table->foreignId('chambre_id')->nullable()->constrained('chambres')->nullOnDelete();
            $table->foreignId('gardien_id')->nullable()->constrained('employes')->nullOnDelete();
            $table->dateTime('heure_entree');
            $table->dateTime('heure_sortie')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registre_visiteurs');
    }
};
