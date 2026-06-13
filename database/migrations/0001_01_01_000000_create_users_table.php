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
    Schema::create('citas', function (Blueprint $table) {
        $table->id(); // Un número único para cada cita
        $table->string('nombre_cliente'); // Nombre del dueño del auto
        $table->string('telefono'); // Número para llamarlo
        $table->string('vehiculo'); // Marca y modelo (Ej. Toyota Hilux 2018)
        $table->dateTime('fecha_cita'); // Qué día y a qué hora viene
        $table->text('falla_descripcion'); // Qué le duele al carro
        $table->string('estado')->default('Pendiente'); // Pendiente, En Reparación, Listo
        $table->timestamps(); // Guarda automáticamente cuándo se creó el registro
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
