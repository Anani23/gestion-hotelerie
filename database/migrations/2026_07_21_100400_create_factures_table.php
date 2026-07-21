<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('montant_total');
            $table->unsignedBigInteger('montant_paye')->default(0);
            $table->enum('mode_paiement', ['especes', 'mobile_money', 'carte'])->nullable();
            $table->enum('statut', ['impayee', 'partielle', 'payee'])->default('impayee');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('factures');
    }
};
