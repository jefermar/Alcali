<?php

namespace App\Models;

use App\Models\SaludDetalle;
use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ep extends Model
{
    use HasFactory, HasSmartScopes;

    protected $table = 'eps';

    protected $fillable = [
        'nombre'
    ];

    /**
     * Relación hasMany con SaludDetalle
     * Foreign key: eps_id
     */
    public function saludDetalles()
    {
        return $this->hasMany(SaludDetalle::class, 'eps_id');
    }
}
