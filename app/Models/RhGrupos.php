<?php

namespace App\Models;

use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Model;

class RhGrupos extends Model
{
    use HasSmartScopes;
    public function estudiantes(){
        return $this->hasMany(Estudiante::class);
    }
}
