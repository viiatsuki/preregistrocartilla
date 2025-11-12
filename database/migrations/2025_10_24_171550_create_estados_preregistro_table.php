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
        Schema::create('estados_preregistro', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preregistro_id')->constrained()->onDelete('cascade');
            $table->enum('estado', ['registrado', 'documentos_subidos', 'en_revision', 'aprobado', 'rechazado', 'citado', 'completado']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_revisor_id')->nullable()->constrained('users');
            $table->timestamp('fecha_cambio')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados_preregistro');
    }
};
