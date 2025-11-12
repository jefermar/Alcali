<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'generos';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: genero_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'genero_id');
    }
}
