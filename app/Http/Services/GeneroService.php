<?php
namespace App\Http\Services;

use App\Http\Repositories\GeneroRepository;

class GeneroService{

    public $generoRepository;

    public function __construct(GeneroRepository $generoRepository){
        $this->generoRepository = $generoRepository;
    }

    public function lista(){
        return $this->generoRepository->lista();
    }

    public function pegar_genero($id){
        return $this->generoRepository->pegar_genero($id);
    }
}