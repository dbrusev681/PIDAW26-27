<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->foreignUuid('id_taller')->nullable()->constrained('talleres')->cascadeOnUpdate();
        });

        Schema::table('citas', function (Blueprint $table) {
            $table->foreignUuid('id_usuario')->constrained('usuarios')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignUuid('id_taller')->constrained('talleres')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
