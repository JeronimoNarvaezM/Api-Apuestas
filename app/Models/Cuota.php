<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    use HasFactory;
    protected $table = 'cuotas';

    protected $fillable = [
        'evento_id',
        'tipo_apuesta',
        'cuota'
    ];

    //Cuota pertenece a un evento
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }
}
