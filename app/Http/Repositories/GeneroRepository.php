<?php
namespace App\Http\Repositories;

use App\Models\Genero;

class GeneroRepository{
    public $modelo = Genero::class;
    
    public function lista(){
        return $this->modelo::all();
    }

    public function pegar_genero($id){
        return $this->modelo::find($id);
    }
}