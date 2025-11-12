<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discapacidade extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'discapacidades';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: discapacidad_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'discapacidad_id');
    }
}
