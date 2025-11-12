<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etnia extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'etnias';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: etnia_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'etnia_id');
    }
}
