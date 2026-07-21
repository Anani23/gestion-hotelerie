<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chambre_id')->constrained()->cascadeOnDelete();
            $table->date('date_arrivee');
            $table->date('date_depart');
            $table->unsignedInteger('nombre_personnes')->default(1);
            $table->enum('statut', ['confirmee', 'en_cours', 'terminee', 'annulee'])->default('confirmee');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};
