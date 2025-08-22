<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genero;
use DB;

class GeneroController extends Controller
{
    public function lista(){
        return Genero::all();
    }
    
    public function criar(Request $dados){
        return Genero::create($dados->all());
    }

    public function pegar_genero($id){
        return Genero::find($id);
    }

    public function atualizar_genero(Request $dados){
        $genero = Genero::find($dados->id);
        $genero_atualizado = $genero->update($dados->all());
        return $genero_atualizado;
    }

    public function deletar_genero($id){
        $genero = Genero::find($id);
        $genero->delete();
        return true;
    }
}
