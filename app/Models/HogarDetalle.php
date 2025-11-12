<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HogarDetalle extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'hogar_detalles';

    protected $fillable = [
        'name',
        'estudiante_id'
    ];

    /**
     * Relación belongsTo con Estudiante
     * Foreign key: estudiante_id
     */
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'estudiante_id');
    }
}
