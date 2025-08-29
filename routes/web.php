<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutorController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('principal');
});

Route::prefix('autores')->group(function(){

    Route::get('/', [AutorController::class, 'lista_web']);

    Route::post('/', [AutorController::class, 'criar_web']);

    Route::get('/form/{id?}', [AutorController::class, 'form_web']);

});


Route::get('/editoras', function(){
    return view('editoras.index');
});

Route::get('/generos', function(){
    return view('generos.index');
});

Route::get('/livros', function(){
    return view('livros.index');
});

