<?php

namespace App\Http\Services;

use App\Http\Repositories\AutorRepository;

class AutorService{

    public $autorRepository;

    public function __construct(AutorRepository $autorRepository){
        $this->autorRepository = $autorRepository;
    }

    public function lista(){
        return $this->autorRepository->lista();
    }

    public function pegar_autor($id){
        return $this->autorRepository->pegar_autor($id);
    }
}