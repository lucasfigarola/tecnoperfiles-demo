<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $fillable = ['item_id', 'proveedor_id', 'precio_unitario', 'descuento'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
}
