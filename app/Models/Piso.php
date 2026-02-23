<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piso extends Model
{
    protected $fillable = ['numero', 'obra_id'];

    public function obra()
    {
        return $this->belongsTo(Obra::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function compra()
    {
        return $this->hasOne(Compra::class);
    }

    /*
    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
    */
}
