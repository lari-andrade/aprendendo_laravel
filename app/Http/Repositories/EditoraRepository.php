<?php

namespace App\Http\Repositoties;

use App\Models\Editora;

class EditoraRepository{

    public $modelo = Editora::class;

    public function lista(){
        return $this->modelo::all();
    }

    public function pegar_editora($id){
        return $this->modelo::find($id);
    }
}