<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('chambres', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });

        Schema::table('plats', function (Blueprint $table) {
            $table->string('image')->nullable()->after('prix');
        });
    }

    public function down()
    {
        Schema::table('chambres', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('plats', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
