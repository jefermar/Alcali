<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'grados';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: grado_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'grado_id');
    }
}
