@extends('layouts.principal')
@section('title', 'Tabela Testes')

@vite('resources/js/cadastroUsuario.js')
@vite('resources/js/tabela.js')

@section('content')


    <h2 class='text-center'> tabela </h2>

    <table class="table table-striped rounded-3 border overflow-hidden" data-bs-theme="dark" >
        <thead>
            <tr>    
                <th scope="col">Nome</th>
                <th scope="col">Email</th>
                <th scope="col">Tipo</th>
                <th scope="col">Imagem</th>
                <th scope="col">Ações</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($dados as $d)
                <tr>
                    <td>{{ $d['nome'] }}</td>
                    <td>{{ $d['email'] }}</td>
                    <td>{{ $d['tipo'] }}</td>
                    <td>
                        @if (isset($d['imagem']))
                            <img src="{{ Storage::url($d['imagem']) }}" alt="imagem"
                                sytle="max-width: 50px; max-height: 50px;">
                        @endif
                    </td>
                    <td>
                        <a href="#" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_usuario({{ $d['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </td>
                    
                </tr>
            @endforeach

        </tbody>
    </table>
    <div class="row mt-3 justify-content-center d-flex rounded" data-bs-theme="dark">
        @foreach ($dados as $d)
            <div class="col-3 mb-3">
                <section class="card" style="max-width: 320px">
                    <img src="{{ Storage::url($d['imagem']) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4 class="card-title">{{ $d['nome'] }} </h4>
                        <p class="card-text">
                            <td>{{ $d['nome'] }}</td>
                            <td>{{ $d['email'] }}</td>
                            <td>{{ $d['tipo'] }}</td>
                            
                        </p>
                        <a href="{{ route('editar_usuario',['id' => $d['id']]) }}" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_usuario({{ $d['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </div>
                </section>
            </div>
        @endforeach
    </div>

    


@endsection
