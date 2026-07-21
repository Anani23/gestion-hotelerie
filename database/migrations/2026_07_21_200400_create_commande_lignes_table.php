<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('commande_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plat_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantite')->default(1);
            $table->unsignedInteger('prix_unitaire');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('commande_lignes');
    }
};
