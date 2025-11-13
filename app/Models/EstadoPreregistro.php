<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstadoPreregistro extends Model
{
    protected $table = 'estados_preregistro';

    /**
     * Permitir asignación masiva para los campos utilizados.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'preregistro_id',
        'estado',
        'observaciones',
        'usuario_revisor_id',
        'fecha_cambio',
    ];

    /**
     * Relación con el usuario revisor
     */
    public function usuarioRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_revisor_id');
    }
}
