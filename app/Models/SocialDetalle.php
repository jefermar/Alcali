<?php

namespace App\Models;

use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Model;

class SocialDetalle extends Model
{
    use HasSmartScopes;
    public function estudiante(){
        return $this->belongsTo(Estudiante::class);
    }
    public function municipio(){
        return $this->belongsTo(Municipio::class);
    }
}
