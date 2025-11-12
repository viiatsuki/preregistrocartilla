<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $fillable = [
        'preregistro_id',
        'tipo_documento',
        'nombre_archivo',
        'ruta_archivo',
        'mime_type',
        'tamano_archivo',
        'estatus',
        'observaciones',
        'fecha_subida',
    ];

    protected $casts = [
        'tamano_archivo' => 'integer',
        'fecha_subida' => 'datetime',
    ];

    /**
     * Relación con el preregistro
     */
    public function preregistro(): BelongsTo
    {
        return $this->belongsTo(Preregistro::class);
    }

    /**
     * Obtener el tamaño del archivo formateado
     */
    public function getTamanoFormateadoAttribute(): string
    {
        $bytes = $this->tamano_archivo;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Verificar si el documento está aprobado
     */
    public function isAprobado(): bool
    {
        return $this->estatus === 'aprobado';
    }

    /**
     * Verificar si el documento está rechazado
     */
    public function isRechazado(): bool
    {
        return $this->estatus === 'rechazado';
    }
}
