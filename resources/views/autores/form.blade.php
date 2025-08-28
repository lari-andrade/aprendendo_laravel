@extends('principal')
@section('conteudo')
    <div class='d-flex justify-content-between'>
        <h5>Formulário</h5>
    </div>

    <form method="POST" action="/api/autores" class='col-12'>
        <div class="d-flex flex-column">
            <label for="nome" class="form-label">Nome</label>
            <input name="nome" type="text" class="form-control" id="nome">
        </div>

        <div class="d-flex flex-column">
            <label for="idade" class="form-label">Idade</label>
            <input name="idade" type="text" class="form-control" id="idade">
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
@endsection
