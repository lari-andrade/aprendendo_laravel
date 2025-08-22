<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\EditoraController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\GeneroController;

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



Route::prefix('livros')->group(function(){
    
    Route::get('/', [LivroController::class, 'lista']);

    Route::post('/', [LivroController::class, 'criar']);

    Route::get('{id}', [LivroController::class, 'pegar_livro']);

    Route::put('/', [LivroController::class, 'atualizar_livro']);

    Route::delete('{id}', [LivroController::class, 'deletar_livro']);

});

Route::prefix('editoras')->group(function(){

    Route::get('/', [EditoraController::class, 'lista']);

    Route::post('/', [EditoraController::class, 'criar']);

    Route::get('{id}', [EditoraController::class, 'pegar_editora']);

    Route::put('/', [EditoraController::class, 'atualizar_editora']);

    Route::delete('{id}', [EditoraController::class, 'deletar_editora']);

});

Route::prefix('autores')->group(function(){

    Route::get('/', [AutorController::class, 'lista']);

    Route::post('/', [AutorController::class, 'criar']);

    Route::get('{id}', [AutorController::class, 'pegar_autor']);

    Route::put('/', [AutorController::class, 'atualizar_autor']);

    Route::delete('{id}', [AutorController::class, 'deletar_autor']);

});

Route::prefix('generos')->group(function(){

    Route::get('/', [GeneroController::class, 'lista']);

    Route::post('/', [GeneroController::class, 'criar']);

    Route::get('{id}', [GeneroController::class, 'pegar_genero']);

    Route::put('/', [GeneroController::class, 'atualizar_genero']);

    Route::delete('{id}', [GeneroController::class, 'deletar_genero']);

});
