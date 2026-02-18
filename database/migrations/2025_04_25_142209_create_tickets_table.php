<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('type_panne');

            $table->foreignId('departement_id')
                ->constrained('departements')
                ->onDelete('cascade');

            $table->foreignId('priorite_id')
                ->constrained('priorites')
                ->onDelete('cascade');

            $table->unsignedBigInteger('statut_id')->default(1)->after('agent_id');

            $table->foreignId('agent_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->foreignId('technicien_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->string('fichier_joint')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
