<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Religione extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'religiones';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: religione_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'religione_id');
    }
}
