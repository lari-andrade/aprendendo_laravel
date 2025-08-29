<?php

namespace App\Http\Repositories;

use App\Models\Autor;

class AutorRepository{

    public $modelo = Autor::class;

    public function lista(){
        return $this->modelo::all();
    }

    public function pegar_autor($id){
        return $this->modelo::find($id);
    }

    public function criar(Request $dados){
        return $this->modelo::create($dados);
    }

    // public function atualizar_autor(Request $dados){
    //     return $this->modelo::
    // }

    public function deletar_autor($id){
        $autor = $this->modelo::find($id);
        return true;
    }
}
