<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obra extends Model
{
    protected $fillable = ['nombre', 'cliente', 'direccion'];

    public function pisos()
    {
        return $this->hasMany(Piso::class);
    }
}
