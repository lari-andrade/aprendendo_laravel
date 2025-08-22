<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autor;
use DB;

class AutorController extends Controller
{
    public function lista(){
        return Autor::all();
    }

    public function criar(Request $dados){
        //dd($dados->all());
        return Autor::create($dados->all());
    }

    public function pegar_autor($id){
        return Autor::find($id);
    }

    public function atualizar_autor(Request $dados){
        $autor = Autor::find($dados->id);
        $autor_atualizado = $autor->update($dados->all());
        return $autor_atualizado;
    }

    public function deletar_autor($id){
        $autor = Autor::find($id);
        $autor->delete();
        return true;
    }
}
