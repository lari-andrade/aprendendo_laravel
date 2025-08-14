<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PessoaController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('lista_pessoa', [PessoaController::class, 'lista']);

Route::post('criar_pessoa', [PessoaController::class, 'criar']);

Route::get('pegar_um/{id}', [PessoaController::class, 'pegar_um']);

Route::put('atualizar_pessoa', [PessoaController::class, 'atualizar_pessoa']);

Route::delete('deletar_pessoa/{id}', [PessoaController::class, 'deletar_pessoa']);