<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    protected $fillable = [
        'compra_id',
        'item_id',
        'proveedor_id',
        'precio_final',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
}
