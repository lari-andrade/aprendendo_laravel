@extends('principal')
@section('conteudo')
    <div class='d-flex justify-content-between'>
        <h5>Formulário</h5>
    </div>

    {{-- <form method="@if($autor->id) PUT @else POST @endif" action="/api/autores" class='col-12'> --}}
    <form method="PUT" action="/api/autores" class='col-12'>
        <div class="d-flex flex-column">
            <label for="nome" class="form-label">Nome</label>
            @if($autor->nome)
            <input name="nome" type="text" class="form-control" id="nome" value="{{$autor->nome}}">
            @endif
        </div>

        <div class="d-flex flex-column">
            <label for="idade" class="form-label">Idade</label>
            @if($autor->idade)
            <input name="idade" type="text" class="form-control" id="idade" value="{{$autor->idade}}">
            @endif
        </div>

        @if($autor->id)
        <input name="id" type="hidden" id="id" value="{{$autor->id}}">
        @endif

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
@endsection
