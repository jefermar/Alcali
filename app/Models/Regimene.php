<?php

namespace App\Models;

use App\Models\SaludDetalle;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regimene extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'regimenes';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con SaludDetalle
     * Foreign key: regimen_id
     */
    public function saludDetalles()
    {
        return $this->hasMany(SaludDetalle::class, 'regimen_id');
    }
}
