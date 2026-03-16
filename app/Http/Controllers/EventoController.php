<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\Cuota;

class EventoController extends Controller
{
    public function index()
    {
        return Evento::with('cuotas')->get();
    }

    public function store(Request $request)
    {
        $evento = Evento::create([
            'deporte'=>$request->deporte,
            'equipo_local'=>$request->equipo_local,
            'equipo_visitante'=>$request->equipo_visitante,
            'fecha'=>$request->fecha,
            'estado'=>'pendiente'
        ]);
        return response()->json([
            'mensaje' => 'Evento creado exitosamente',
            'evento' => $evento
        ], 201);
    }

    public function agregarCuota(Request $request, $eventoId)
    {

        $cuota = Cuota::create([
            'evento_id' => $eventoId,
            'tipo_apuesta' => $request->tipo_apuesta,
            'cuota' => $request->cuota
        ]);

        return response()->json([
            'mensaje' => 'Cuota agregada',
            'cuota' => $cuota
        ], 201);
    }
}
