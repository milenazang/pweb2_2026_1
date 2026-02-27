@extends('main')
@section('titulo', 'Listagem de alunos')
@section('conteudo')

    <h4>Listagem de Alunos</h4>

    <div class="row">
        <div class="col">
            <form action="" method="post">
                <div class="row"></div>

                <div class="col-mds-3">
                    <label class="form-label">tipo</label>
                    <select name="tipo">
                        <option value="nome">nome</option>
                        <option value="cpf">cpf</option>
                        <option value="telefone">telefone</option>

                    </select>
                </div>
                <div class="col-mds-4">
                    <label class="form-label">valor</label>
                    <input type="text" class="form-control" name="valor" placeholder="pesquisar...">
                </div>
                <div class="cold-md-3">
                    <button type="submit" class="btn btn-primary">buscar</button>
                </div>
                <div class="cold-md-3">
                    <a href="{{ url('aluno/create') }}" class="btn btn-success">novo</a>
                </div>
        </div>

        </form>
    </div>
    </div>

    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">CPF</th>
                <th scope="col">Telefone</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dados as $item)
                <tr>
                    <th scope="row">{{ $item->id }}</th>
                    <td>{{ $item->nome }}</td>
                    <td>{{ $item->cpf }}</td>
                    <td>{{ $item->telefone }}</td>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop
