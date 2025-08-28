@extends('principal')
@section('conteudo')
    <div class='d-flex justify-content-between'>
        <h5>Autores</h5>
        <a href='/autores/form' class='btn btn-primary'>Adicionar</a>
    </div>

    <div class='col-12 mt-3'>
        <table class='table table-bordered'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOME</th>
                    <th>IDADE</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($autores as $autor )
                    <tr>
                        <td>
                            {{ $autor->id }}
                        </td>
                        <td>
                            {{ $autor->nome }}
                        </td>
                        <td>
                            {{ $autor->idade }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
