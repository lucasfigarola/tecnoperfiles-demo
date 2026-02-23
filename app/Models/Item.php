<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'piso_id', 'tipologia_id', 'cantidad', 'ancho', 'alto', 'peso'
    ];

    public function piso()
    {
        return $this->belongsTo(Piso::class);
    }

    public function tipologia()
    {
        return $this->belongsTo(Tipologia::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }
}
