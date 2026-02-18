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
        Schema::create('material_declarations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // technicien
            $table->string('material_name');
            $table->string('serial_number')->nullable();
            $table->enum('action', ['envoyé', 'perdu', 'réparé'])->default('envoyé');
            $table->date('action_date');
            $table->text('comment')->nullable();
            $table->string('attachment_path')->nullable(); // fichier joint
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_declarations');
    }
};
