<?php

namespace App\Models;

use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subsidio extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'subsidios';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Estudiante
     * Foreign key: subsidio_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'subsidio_id');
    }
}
