<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estrato extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'estratos';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: estrato_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'estrato_id');
    }
}
