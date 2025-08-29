<?php

namespace App\Http\Services;

use Illuminate\Http\Request;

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

    public function criar($dados){
        if(!$dados['nome']){
            return response(['mensagem'=>'Nome não encontrado.'], 404);
        }
        return $this->autorRepository->criar($dados);
    }

    public function atualizar_autor(Request $dados){
        return $this->autorRepository->atualizar_autor($dados);
    }

    public function deletar_autor($id){
        return $this->autorRepository->deletar_autor($id);
    }
}
