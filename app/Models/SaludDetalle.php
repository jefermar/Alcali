<?php

namespace App\Models;

use App\Models\Ep;
use App\Models\Estudiante;
use App\Models\Regimene;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaludDetalle extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'salud_detalles';

    protected $fillable = [
        'name',
        'eps_id',
        'regimen_id',
        'estudiante_id'
    ];

    /**
     * Relación belongsTo con Ep
     * Foreign key: eps_id
     */
    public function eps()
    {
        return $this->belongsTo(Ep::class, 'eps_id');
    }


    /**
     * Relación belongsTo con Regimene
     * Foreign key: regimen_id
     */
    public function regimen()
    {
        return $this->belongsTo(Regimene::class, 'regimen_id');
    }


    /**
     * Relación belongsTo con Estudiante
     * Foreign key: estudiante_id
     */
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'estudiante_id');
    }
}
