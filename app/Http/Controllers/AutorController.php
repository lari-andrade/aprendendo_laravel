<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\AutorService;
use App\Models\Autor;


class AutorController extends Controller
{
    public function lista(){
        return Autor::all();
    }

    public function criar(Request $dados){
        //dd($dados->all());
        Autor::create($dados->all());
        return redirect("/autores");
    }

    public function pegar_autor($id){
        return Autor::find($id);
    }

    public function atualizar_autor(Request $dados){
        $autor = Autor::find($dados->id);
        $autor_atualizado = $autor->update($dados->all());
        return $autor_atualizado;
    }

    public function deletar_autor($id){
        $autor = Autor::find($id);
        $autor->delete();
        return true;
    }

    public function lista_web(){
        $autores = $this->lista();
        return view('autores.index', compact('autores'));
    }

    public function form(){
        return view('autores.form');
    }

    public function criar_web(Request $dados){
        dd($dados->all());
        Autor::create($dados->all());
        return redirect("/autores");
    }
}
