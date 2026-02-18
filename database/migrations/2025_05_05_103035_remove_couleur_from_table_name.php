<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('priorites', function (Blueprint $table) {
            $table->dropColumn('couleur');
        });
    }

    public function down()
    {
        Schema::table('priorites', function (Blueprint $table) {
            $table->string('couleur'); // Recrée la colonne si la migration est annulée
        });
    }

};
