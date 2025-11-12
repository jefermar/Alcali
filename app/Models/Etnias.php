<?php

namespace App\Models;

use App\Traits\HasSmartScopes;
use Illuminate\Database\Eloquent\Model;

class Etnias extends Model
{
    use HasSmartScopes;
    public function estudiantes(){
        return $this->hasMany(Estudiante::class);
    }
}
