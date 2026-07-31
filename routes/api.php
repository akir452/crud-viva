<?php
use Illuminate\Suppoty\Facades\Routes;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\UsuarioController;

Route::apiResource("evento", EventoController::class);
Route::apiResource("inscricao",InscricaoController::class);
Route::apiResource("usuario",UsuarioController::class);


