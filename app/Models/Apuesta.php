<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apuesta extends Model
{
    use HasFactory;
    protected $table = 'apuestas';
    protected $fillable = [
        'usuario_id',
        'evento_id',
        'tipo_apuesta',
        'monto',
        'cuota',
        'estado',
        'ganancia'
    ];

    //Cada apuesta pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    //Cada apuesta pertenece a un evento
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

}
