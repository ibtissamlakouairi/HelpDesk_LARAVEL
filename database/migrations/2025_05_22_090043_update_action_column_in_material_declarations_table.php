<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->dropColumn('action'); // supprimer le champ "action"
            $table->unsignedInteger('quantite')->default(1); // ajouter le champ "quantite"
        });
    }

    public function down(): void
    {
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->dropColumn('quantite'); // en cas de rollback
            $table->enum('action', ['envoyé', 'perdu', 'réparé'])->default('envoyé'); // remettre le champ "action"
        });
    }
};
