<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resultado;
use App\Models\Evento;
use App\Models\Apuesta;
use App\Models\Usuario;

class AdminController extends Controller
{
    public function simularResultado(Request $request, $eventoId)
    {
       $resultado = Resultado::create([
            'evento_id'=> $eventoId,
            'resultado'=> $request->resultado
       ]);

       $apuestas = Apuesta::where('evento_id', $eventoId)->get();

       foreach($apuestas as $apuesta){
            if($apuesta->tipo_apuesta == $request->resultado){
                $apuesta->estado = 'ganada';
            } else {
                $apuesta->estado = 'perdida';
            }
            $apuesta->save();
       }
        Evento::where('id', $eventoId)->update([
            'estado' => 'Finalizado']);

        return response()->json([
            'mensaje' => 'Resultado registrado',
            'resultado' => $resultado
        ], 200);
    }
    
    public function verApuestas(){

        return Apuesta::with(['usuario','evento'])->get();

    }

    public function ajustarSaldo(Request $request,$id)
    {

        $usuario = Usuario::find($id);

        if(!$usuario){
            return response()->json([
                'mensaje'=>'Usuario no encontrado'
            ],404);
        }

        $usuario->saldo = $request->saldo;
        $usuario->save();

        return response()->json([
            'mensaje'=>'Saldo actualizado',
            'usuario'=>$usuario
        ]);
    }
}
