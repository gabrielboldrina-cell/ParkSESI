@extends('layouts.principal')
@section('title', 'Painel Geral Administrativo')

@section('content')
@vite('resources/js/editar_colaborador.js')
@vite('resources/js/painelgeral.js')



    <div class="mt-4 mb-4">
        <h2 class="fw-bold mb-0">Painel Geral Administrativo</h2>
        <small>veja informações detalhadas sobre colaboradores, usuarios e veículos</small>
    </div>

    <table class="table table-striped rounded-3 border overflow-hidden" data-bs-theme="dark" >
        <thead>
            <tr>    
                <th scope="col">Nome</th>
                <th scope="col">NIF</th>
                <th scope="col">Email</th>
                <th scope="col">Telefone</th>
                <th scope="col">departamento</th>
                <th scope="col">situacao</th>
                <th scope="col">saida_almoco</th>
                <th scope="col">volta_almoco</th>
                <th scope="col">Ações</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($colaborador as $c)
                <tr>
                    <td>{{ $c['nome'] }}</td>
                    <td>{{ $c['nif'] }}</td>
                    <td>{{ $c['email'] }}</td>
                    <td>{{ $c['telefone'] }}</td>
                    <td>{{ $c['departamento'] }}</td>
                    <td>{{ $c['situacao'] }}</td>
                    <td>{{ $c['saida_almoco'] }}</td>
                    <td>{{ $c['volta_almoco'] }}</td>

                    <td>
                        <a href="{{ route('editar_colaborador',['id' => $c['id']]) }}" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_colaborador({{ $c['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </td>
                    
                </tr>
            @endforeach

        </tbody>
    </table>


    <table class="table table-striped rounded-3 border overflow-hidden" data-bs-theme="dark" >
        <thead>
            <tr>    
                <th scope="col">marca</th>
                <th scope="col">modelo</th>
                <th scope="col">ano</th>
                <th scope="col">cor</th>
                <th scope="col">placa</th>
                <th scope="col">Ações</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($veiculos as $c)
                <tr>
                    <td>{{ $c['marca'] }}</td>
                    <td>{{ $c['modelo'] }}</td>
                    <td>{{ $c['ano'] }}</td>
                    <td>{{ $c['cor'] }}</td>
                    <td>{{ $c['placa'] }}</td>
                    <td>
                        <a href="{{ route('editar_veiculo',['id' => $v['id']]) }}" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_veiculo({{ $c['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

        

@endsection
                    <td>{{ $c['departamento'] }}</td>
                    <td>{{ $c['situacao'] }}</td>
                    <td>{{ $c['saida_almoco'] }}</td>
                    <td>{{ $c['volta_almoco'] }}</td>

                    <td>
                        <a href="{{ route('editar_colaborador',['id' => $c['id']]) }}" class="btn btn-primary theme-primary">Editar</a>
                        <a onclick="deletar_colaborador({{ $c['id'] }})" class="btn btn-danger theme-primary">Excluir</a>
                    </td>
                    
                </tr>
            @endforeach

        </tbody>
    </table>


    


        

@endsection