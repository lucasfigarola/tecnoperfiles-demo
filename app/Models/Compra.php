<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $fillable = [
        'piso_id',
        'fecha',
        'total',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function piso()
    {
        return $this->belongsTo(Piso::class);
    }

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }
}
