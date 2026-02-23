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
        Schema::create('tipologias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');        // Ej: "LAM 3+3 / CAM 9 / LAM 3+3"
            $table->string('tipo_vidrio');   // Ej: "Doble laminado"
            $table->string('descripcion')->nullable();
            $table->decimal('peso_m2', 8, 2)->nullable(); // opcional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipologias');
    }
};
