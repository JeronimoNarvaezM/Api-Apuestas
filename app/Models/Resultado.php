<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;

    protected $table = 'resultados';
    protected $fillable = [
        'evento_id',
        'resultado'
    ];

    //Cada resultado pertenece a un evento
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }
}
