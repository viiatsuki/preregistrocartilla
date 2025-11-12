<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    protected $fillable = [
        'preregistro_id',
        'fecha_cita',
        'hora_cita',
        'lugar_cita',
        'municipio_cita',
        'estado_cita',
        'estatus',
        'instrucciones',
        'documentos_requeridos',
        'usuario_asignado_id',
    ];

    protected $casts = [
        'fecha_cita' => 'date',
        'hora_cita' => 'datetime:H:i',
    ];

    /**
     * Relación con el pre-registro
     */
    public function preregistro(): BelongsTo
    {
        return $this->belongsTo(Preregistro::class);
    }

    /**
     * Relación con el usuario asignado
     */
    public function usuarioAsignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }
}
