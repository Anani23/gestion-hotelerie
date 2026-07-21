<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produits_stock', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('categorie', ['alimentaire', 'boisson', 'linge', 'entretien', 'autre'])->default('autre');
            $table->string('unite', 20)->default('unite');
            $table->unsignedInteger('quantite')->default(0);
            $table->unsignedInteger('seuil_alerte')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produits_stock');
    }
};
