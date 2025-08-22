<?php

namespace App\Http\Services;

use App\Http\Repositories\EditoraRepository;

class EditoraService{

    public $editoraRepository;

    public function __construct(EditoraRepository $editoraRepository){
        $this->editoraRepository = $editoraRepository;
    }

    public function lista(){
        return $this->editoraRepository->lista();
    }

    public function pegar_editora($id){
        return $this->editoraRepository->pegar_editora($id);
    }
}