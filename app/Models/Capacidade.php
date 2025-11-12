<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capacidade extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'capacidades';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: capacidad_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'capacidad_id');
    }
}
