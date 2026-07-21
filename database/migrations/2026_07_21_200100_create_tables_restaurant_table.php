<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tables_restaurant', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->unsignedInteger('capacite')->default(2);
            $table->enum('statut', ['libre', 'occupee'])->default('libre');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tables_restaurant');
    }
};
