<?php

namespace App\Models;

use App\Models\Capacidade;
use App\Models\Discapacidade;
use App\Models\Estrato;
use App\Models\Etnia;
use App\Models\Genero;
use App\Models\Grado;
use App\Models\HogarDetalle;
use App\Models\Municipio;
use App\Models\Religione;
use App\Models\RhGrupo;
use App\Models\SaludDetalle;
use App\Models\Subsidio;
use App\Models\TipoDocumento;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'estudiantes';

    protected $fillable = [
        'name',
        'documento_id',
        'genero_id',
        'rh_grupo_id',
        'municipio_id',
        'estrato_id',
        'religione_id',
        'grado_id',
        'discapacidad_id',
        'capacidad_id',
        'etnia_id',
        'subsidio_id'
    ];

    /**
     * Relación belongsTo con TipoDocumento
     * Foreign key: documento_id
     */
    public function documento()
    {
        return $this->belongsTo(TipoDocumento::class, 'documento_id');
    }


    /**
     * Relación belongsTo con Genero
     * Foreign key: genero_id
     */
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }


    /**
     * Relación belongsTo con RhGrupo
     * Foreign key: rh_grupo_id
     */
    public function rhGrupo()
    {
        return $this->belongsTo(RhGrupo::class, 'rh_grupo_id');
    }


    /**
     * Relación belongsTo con Municipio
     * Foreign key: municipio_id
     */
    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }


    /**
     * Relación belongsTo con Estrato
     * Foreign key: estrato_id
     */
    public function estrato()
    {
        return $this->belongsTo(Estrato::class, 'estrato_id');
    }


    /**
     * Relación belongsTo con Religione
     * Foreign key: religione_id
     */
    public function religione()
    {
        return $this->belongsTo(Religione::class, 'religione_id');
    }


    /**
     * Relación belongsTo con Grado
     * Foreign key: grado_id
     */
    public function grado()
    {
        return $this->belongsTo(Grado::class, 'grado_id');
    }


    /**
     * Relación belongsTo con Discapacidade
     * Foreign key: discapacidad_id
     */
    public function discapacidad()
    {
        return $this->belongsTo(Discapacidade::class, 'discapacidad_id');
    }


    /**
     * Relación belongsTo con Capacidade
     * Foreign key: capacidad_id
     */
    public function capacidad()
    {
        return $this->belongsTo(Capacidade::class, 'capacidad_id');
    }


    /**
     * Relación belongsTo con Etnia
     * Foreign key: etnia_id
     */
    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'etnia_id');
    }


    /**
     * Relación belongsTo con Subsidio
     * Foreign key: subsidio_id
     */
    public function subsidio()
    {
        return $this->belongsTo(Subsidio::class, 'subsidio_id');
    }


    /**
     * Relación hasMany con HogarDetalle
     * Foreign key: estudiante_id
     */
    public function hogarDetalles()
    {
        return $this->hasMany(HogarDetalle::class, 'estudiante_id');
    }


    /**
     * Relación hasMany con SaludDetalle
     * Foreign key: estudiante_id
     */
    public function saludDetalles()
    {
        return $this->hasMany(SaludDetalle::class, 'estudiante_id');
    }


    /**
     * Relación belongsToMany con Municipio
     * Tabla pivot: social_detalles
     */
    public function municipios()
    {
        return $this->belongsToMany(Municipio::class, 'social_detalles');
    }
}
