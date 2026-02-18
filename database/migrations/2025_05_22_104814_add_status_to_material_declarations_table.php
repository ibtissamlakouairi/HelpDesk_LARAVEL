<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->enum('status', ['en attente', 'validée', 'rejetée'])->default('en attente');

        });
    }

    public function down(): void
    {
        Schema::table('material_declarations', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
