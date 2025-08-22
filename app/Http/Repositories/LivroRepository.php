<?php

namespace App\Http\Repositories;

use App\Models\Livro;

class LivroRepository{
    public $modelo = Livro::class;

    public function lista(){
        return $this->modelo::all();
    }

    public function pegar_livro($id){
        return $this->modelo::find($id);
    }
}