<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApuestaController;
use App\Http\Controllers\EventoController;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/test-mail', function () {

    Mail::raw('Correo de prueba desde Laravel', function ($message) {
        $message->to('jeronimo322607220@gmail.com')
        ->subject('Test SMTP');
    });

        return "Correo enviado";
    });
    
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/verify-otp',[AuthController::class,'verifyOtp']);

Route::get('/eventos',[EventoController::class,'index']);

Route::middleware('jwt.auth')->group(function(){

    Route::get('/saldo',[AuthController::class,'saldo']);

    Route::post('/apuestas',[ApuestaController::class,'apostar']);
    Route::get('/mis-apuestas',[ApuestaController::class,'misApuestas']);
    Route::post('/cobrar-apuesta/{id}',[ApuestaController::class,'cobrar']);

    Route::post('/eventos',[EventoController::class,'store'])
    ->middleware('rol:admin');

    Route::post('/eventos/{id}/cuota',[EventoController::class,'agregarCuota'])
    ->middleware('rol:admin');

    Route::post('/admin/eventos/{id}/resultado',
    [AdminController::class,'simularResultado'])
    ->middleware('rol:admin');

    Route::get('/admin/apuestas',
    [AdminController::class,'verApuestas'])
    ->middleware('rol:admin');

    Route::put('/admin/usuarios/{id}/saldo',
    [AdminController::class,'ajustarSaldo'])
    ->middleware('rol:admin');


    Route::get('/profile',[AuthController::class,'profile']);
    Route::post('/logout',[AuthController::class,'logout']);

});
