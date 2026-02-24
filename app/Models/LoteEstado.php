<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoteEstado extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'color'];

    public function lotes()
    {
        return $this->hasMany(Lote::class);
    }
}
