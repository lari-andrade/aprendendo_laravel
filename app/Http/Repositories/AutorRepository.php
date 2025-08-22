<?php

namespace App\Http\Repositories;

class AutorRepository{

    public $modelo = Autor::class;

    public function lista(){
        return $this->modelo::all();
    }

    public function pegar_autor($id){
        return $this->modelo::find($id);
    }
}