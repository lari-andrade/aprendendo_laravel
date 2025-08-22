<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Editora;
use DB;

class EditoraController extends Controller
{
    public function lista(){
        return Editora::all();
    }
    
    public function criar(Request $dados){
        return Editora::create($dados->all());
    }

    public function pegar_editora($id){
        return Editora::find($id);
    }

    public function atualizar_editora(Request $dados){
        $editora = Editora::find($dados->id);
        $editora_atualizado = $editora->update($dados->all());
        return $editora_atualizado;
    }

    public function deletar_editora($id){
        $editora = Editora::find($id);
        $editora->delete();
        return true;
    }
}
