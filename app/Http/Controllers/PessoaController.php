<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pessoa;
use DB;

class PessoaController extends Controller
{
    public function lista(){
        return Pessoa::all();
    }
    public function criar(Request $dados){
        DB::beginTransaction();
        //dd($dados->all());
        $pessoa = Pessoa::create($dados->all());
        if($dados->telefones){
            foreach ($dados->telefones as $i){
                $pessoa->telefones()->create($i);
            }
        }
        DB::commit();
        //DB::rollbeck();  - Caso for para desfazer
    }
    public function pegar_um($id){
        return Pessoa::find($id);
    }
    public function atualizar_pessoa(Request $dados){
        $pessoa = Pessoa::find($dados->id);
        $pessoa_atualizada = $pessoa->update($dados->all());
        return $pessoa_atualizada;
    }
    public function deletar_pessoa($id){
        $pessoa = Pessoa::find($id);
        $pessoa->delete();
        return true;
    }
}