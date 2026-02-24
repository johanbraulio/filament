<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Manzana extends Model
{
    use HasFactory;
    protected $fillable = ['proyecto_id', 'nombre'];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function lotes()
    {
        return $this->hasMany(Lote::class);
    }
}
