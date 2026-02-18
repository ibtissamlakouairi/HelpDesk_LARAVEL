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
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->dropColumn('issue_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->text('issue_description')->nullable(); // adapte le type si nécessaire
        });
    }
};
