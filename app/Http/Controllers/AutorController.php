<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\AutorService;
use App\Models\Autor;


class AutorController extends Controller
{
    public AutorService $autorService;

    public function __construct(AutorService $autorService){
        $this->autorService = $autorService;
    }

    public function lista(){
        return response($this->autorService->lista(), 200);
    }

    public function criar(Request $dados){
        return $this->autorService->criar($dados->all());
    }

    public function pegar_autor($id){
        return response($this->autorService->pegar_autor($id), 200);
    }

    public function atualizar_autor(Request $dados){
        return response($this->autorService->atualizar_autor($dados->all()), 200);
    }

    public function deletar_autor($id){
        return response($this->autorService->deletar_autor($id), 200);
    }

    public function lista_web(){
        $autores = $this->lista();
        return view('autores.index', compact('autores'));
    }

    public function form_web($id){
        $autor = '';
        if($id){
            $autor = $this->pegar_autor($id);
        }
        return view('autores.form', compact('autor'));
    }

    // public function deletar_autor($id){
    //     $autor = Autor::find($id);
    //     $autor->delete();
    //     return true;
    // }
}
