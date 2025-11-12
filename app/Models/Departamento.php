<?php

namespace App\Models;

use App\Models\Municipio;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'departamentos';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con Municipio
     * Foreign key: departamento_id
     */
    public function municipios()
    {
        return $this->hasMany(Municipio::class, 'departamento_id');
    }
}
