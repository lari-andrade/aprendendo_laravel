<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\GeneroService;

class GeneroController extends Controller
{

    public $generoService;

    public function __construct(GeneroService $generoService){
        $this->generoService = $generoService;
    }

    public function lista(){
        return response($this->generoService->lista(), 200);
    }
    
    public function criar(Request $dados){
    }

    public function pegar_genero($id){
    }

    public function atualizar_genero(Request $dados){
        
    }

    public function deletar_genero($id){
    }
}
