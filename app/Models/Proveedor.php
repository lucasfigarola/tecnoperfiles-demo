<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $fillable = ['nombre', 'alias'];

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
}
