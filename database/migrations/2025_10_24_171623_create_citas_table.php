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
            $table->id();
            $table->foreignId('preregistro_id')->constrained()->onDelete('cascade');
            $table->date('fecha_cita');
            $table->time('hora_cita');
            $table->string('lugar_cita'); // Dirección del módulo militar
            $table->string('municipio_cita');
            $table->string('estado_cita');
            $table->enum('estatus', ['programada', 'confirmada', 'realizada', 'cancelada', 'reprogramada'])->default('programada');
            $table->text('instrucciones')->nullable();
            $table->text('documentos_requeridos')->nullable();
            $table->foreignId('usuario_asignado_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
