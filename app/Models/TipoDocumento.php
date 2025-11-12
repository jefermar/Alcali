<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'tipo_documentos';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: documento_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'documento_id');
    }
}
