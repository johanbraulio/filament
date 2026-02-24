<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lote extends Model
{
    use HasFactory;
    protected $fillable = [
        'manzana_id',
        'lote_estado_id',
        'nombre',
        'descripcion',
        'superficie',
        'precio',
    ];

    public function loteEstado()
    {
        return $this->belongsTo(LoteEstado::class);
    }

    public function manzana()
    {
        return $this->belongsTo(Manzana::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
