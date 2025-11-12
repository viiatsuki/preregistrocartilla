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
        Schema::create('preregistros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('curp', 18)->unique();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->date('fecha_nacimiento');
            $table->string('lugar_nacimiento');
            $table->enum('sexo', ['M', 'F']);
            $table->string('estado_civil');
            $table->string('ocupacion');
            $table->enum('sabe_leer_escribir', ['Si', 'No'])->default('Si');
            $table->string('grado_estudios');
            $table->string('telefono', 15);
            $table->string('email');
            $table->text('direccion');
            $table->string('colonia');
            $table->string('municipio');
            $table->string('estado');
            $table->string('codigo_postal', 5);
            $table->string('nacionalidad')->default('Mexicana');
            $table->string('estado_nacimiento');
            $table->string('municipio_nacimiento')->nullable();
            $table->string('nombre_padre');
            $table->string('apellido_paterno_padre');
            $table->string('apellido_materno_padre');
            $table->string('nombre_madre');
            $table->string('apellido_paterno_madre');
            $table->string('apellido_materno_madre');
            $table->enum('estatus', ['pendiente', 'en_revision', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preregistros');
    }
};
