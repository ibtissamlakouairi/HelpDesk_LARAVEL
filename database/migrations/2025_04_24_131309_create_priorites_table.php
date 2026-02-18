<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('priorites', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // Exemple : Faible, Moyenne, Élevée
            $table->string('level')->nullable(); //
            $table->string('couleur')->nullable(); // Pour les icônes/statuts (ex: rouge, vert)
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('priorites');
    }
};
