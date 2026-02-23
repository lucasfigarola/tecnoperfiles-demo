<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipologia extends Model
{
    protected $fillable = ['codigo', 'tipo_vidrio', 'descripcion', 'peso_m2'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
