<?php

namespace App\Models;

use App\Models\Departamento;
use App\Models\Estudiante;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'municipios';

    protected $fillable = [
        'nombre',
        'departamento_id'
    ];

    /**
     * Relación belongsTo con Departamento
     * Foreign key: departamento_id
     */
    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }


    /**
     * Relación hasMany con Estudiante
     * Foreign key: municipio_id
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'municipio_id');
    }

}
