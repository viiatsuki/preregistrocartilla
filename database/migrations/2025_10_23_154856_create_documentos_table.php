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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preregistro_id')->constrained()->onDelete('cascade');
            $table->string('tipo_documento'); // acta_nacimiento, comprobante_domicilio, fotografia, etc.
            $table->string('nombre_archivo');
            $table->string('ruta_archivo');
            $table->string('mime_type');
            $table->unsignedBigInteger('tamano_archivo');
            $table->enum('estatus', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_subida')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
