<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Método para añadir cambios a la base datos
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            // Campos para la tabla de la base de datos
            $table->id();
            $table->string('nombre');
            $table->string('autor');
            $table->string('editorial');
            $table->double('precio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    // Quitar los cambios de una migración
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
