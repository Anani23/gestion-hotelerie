<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chambres', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->enum('type', ['standard', 'deluxe', 'suite'])->default('standard');
            $table->unsignedInteger('etage')->default(1);
            $table->unsignedBigInteger('prix_nuit');
            $table->enum('statut', ['libre', 'occupee', 'maintenance'])->default('libre');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chambres');
    }
};
