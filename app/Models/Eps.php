<?php

namespace App\Models;

use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Model;

class Eps extends Model
{
    use HasSmartScopes;
    public function saluddetalles(){
        return $this->hasMany(SaludDetalle::class);
    }
}
