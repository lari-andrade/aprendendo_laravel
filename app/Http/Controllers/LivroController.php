<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livro;
use DB;

class LivroController extends Controller
{
    public function lista(){
        return Livro::all();
    }
    
    public function criar(Request $dados){
        return Livro::create($dados->all());
    }

    public function pegar_livro($id){
        return Livro::find($id);
    }

    public function atualizar_livro(Request $dados){
        $livro = Livro::find($dados->id);
        $livro_atualizado = $livro->update($dados->all());
        return $livro_atualizado;
    }

    public function deletar_livro($id){
        $livro = Livro::find($id);
        $livro->delete();
        return true;
    }
}
