<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = ['fecha_hora','motivo','cliente_id','mascota','telefono'];

    // Relación con cliente
    public function cliente() {
        return $this->belongsTo(Cliente::class);
    }
}
