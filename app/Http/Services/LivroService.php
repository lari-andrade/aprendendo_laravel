<?php

namespace App\Http\Service;

use App\Http\Repositories\LivroRepository;

class LivroService{

    public $livroRepository;

    public function __construct(LivroRepository $livroRepository){
        $this->livroRepository = $livroRepository;
    }

    public function lista(){
        return $this->livroRepository->lista();
    }

    public function pegar_livro($id){
        return $this->livroRepository->pegar_livro($id);
    }
}