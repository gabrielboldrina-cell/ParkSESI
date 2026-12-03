@extends('layouts.principal')
@section('title', 'config')

@section('content')
@vite('resources/js/editar_veiculo.js')

<table class="table table-striped rounded-3 border overflow-hidden" data-bs-theme="dark" >
        <thead>
            <tr>    
                <th scope="col">marca</th>
                <th scope="col">modelo</th>
                <th scope="col">ano</th>
                <th scope="col">cor</th>
                <th scope="col">placa</th>
                <th scope="col">Ações</th>
                <th scope="col">colaborador</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($veiculos as $v)
                <tr>
                    <td>{{ $v['marca'] }}</td>
                    <td>{{ $v['modelo'] }}</td>
                    <td>{{ $v['ano'] }}</td>
                    <td>{{ $v['cor'] }}</td>
                    <td>{{ $v['placa'] }}</td>
                    <td>{{ $v['colaborador_id'] }}</td>
                    <td>
                        <a href="{{ route('editar_veiculo',['id' => $v['id']]) }}" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_veiculo({{ $v['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

