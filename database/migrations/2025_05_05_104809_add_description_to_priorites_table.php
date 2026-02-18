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
            $table->string('description')->nullable(); // Ajouter la colonne 'description'
        });
    }

    public function down()
    {
        Schema::table('priorites', function (Blueprint $table) {
            $table->dropColumn('description'); // Supprimer la colonne 'description' si on annule la migration
        });
    }
};
