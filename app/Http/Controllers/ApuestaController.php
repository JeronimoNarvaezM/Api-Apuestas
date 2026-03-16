<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apuesta;
use App\Models\Evento;
use App\Models\Cuota;
use Illuminate\Support\Facades\DB;

class ApuestaController extends Controller
{
    public function apostar(Request $request)
    {
        $user = auth()->user();
        $evento = Evento::find($request->evento_id);
        if(!$evento){
            return response()->json(['mensaje' => 'Evento no encontrado'], 404);
        }

        if($evento->estado != 'pendiente'){
            return response()->json(['mensaje' => 'Evento cerrado'], 400);
        }

        if($user -> saldo < $request-> monto){

            return response()->json(['mensaje' => 'Saldo insuficiente'], 400);

        }

        $cuota = Cuota::where('evento_id', $request->evento_id)
                ->where('tipo_apuesta', $request->tipo_apuesta)
                ->first();
        if(!$cuota){
            return response()->json(['mensaje' => 'Tipo de apuesta no válido'], 400);
        }

        $ganancia = $request->monto * $cuota->cuota;

    
        DB::transaction(function() use ($user, $request, $evento, $cuota, $ganancia) {
        Apuesta::create([
            'usuario_id' => $user->id,
            'evento_id' => $request->evento_id,
            'tipo_apuesta' => $request->tipo_apuesta,
            'monto' => $request->monto,
            'cuota' => $cuota->cuota,
            'estado' => 'pendiente',
            'ganancia' => null
        ]);

        $user->saldo -= $request->monto;
        $user->save();
        });
        return response()->json(['mensaje' => 'Apuesta realizada'], 200);
    }

    public function misApuestas()
    {
        $user = auth()->user();
        
        return Apuesta::where('usuario_id', $user->id)
        ->with('evento')
        ->get();
    }

    public function cobrar($id){

        $user = auth()->user();
        $apuesta = apuesta::where('id', $id)
        ->where('usuario_id', $user->id)
        ->first();

        if(!$apuesta){
            return response()->json(['mensaje' => 'Apuesta no encontrada'], 400);
        }

        if($apuesta->estado!='ganada'){
            return response()->json(['mensaje' => 'Apuesta no ganada'], 400);
        }

        $user->saldo += $apuesta->ganancia;
        $user->save();

        $apuesta->estado = 'cobrada';
        $apuesta->save();
        return response()->json([

        'mensaje' => 'Ganancia cobrada',
        'Saldo_Actual' => $user->saldo

        ]);
    }
}