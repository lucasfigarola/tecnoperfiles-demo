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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piso_id')->constrained()->onDelete('cascade');
            $table->foreignId('tipologia_id')->constrained()->onDelete('cascade');
            $table->integer('cantidad');
            $table->integer('ancho'); // en mm
            $table->integer('alto');  // en mm
            $table->decimal('peso', 8, 2)->nullable(); // kg por unidad
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
