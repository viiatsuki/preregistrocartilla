<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Preregistro extends Model
{
    protected $fillable = [
        'user_id',
        'curp',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'sexo',
        'estado_civil',
        'ocupacion',
        'sabe_leer_escribir',
        'grado_estudios',
        'telefono',
        'email',
        'direccion',
        'colonia',
        'municipio',
        'estado',
        'codigo_postal',
        'nacionalidad',
        'estado_nacimiento',
        'municipio_nacimiento',
        'nombre_padre',
        'apellido_paterno_padre',
        'apellido_materno_padre',
        'nombre_madre',
        'apellido_paterno_madre',
        'apellido_materno_madre',
        'estatus',
        'observaciones',
        'fecha_registro'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_registro' => 'datetime',
    ];

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con los documentos
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    /**
     * Relación con las citas
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Relación con la cita activa (la más reciente)
     */
    public function citaActiva()
    {
        return $this->hasOne(Cita::class)->latest();
    }

    /**
     * Obtener el nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}";
    }

    /**
     * Obtener la dirección completa
     */
    public function getDireccionCompletaAttribute(): string
    {
        return "{$this->direccion}, {$this->colonia}, {$this->municipio}, {$this->estado} CP {$this->codigo_postal}";
    }
}
