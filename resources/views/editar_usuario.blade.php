@extends('layouts.principal')
@section('title', 'editar Usuario')

@vite('resources/js/editar_usuario.js')
@section('content')

 <h3 class="text-center">Editar Dados do Usuario</h3>
 <p class="">Aqui voce pode editar dados dos Usuarios do Sistema.</p>
    <div class="row mt-3 justify-content-center d-flex">
        <div class="col-6 row">
            <div class="mb-3 col-6">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" value="{{ $usuario->nome }}" class="form-control form-control-sm" id="nome">
            </div>
            <div class="mb-3 col-6">
                <label for="email" class="form-label">Email</label>
                <input type="text" value="{{ $usuario['email'] }}" class="form-control form-control-sm" id="email">
            </div>a
            <div class="mb-3 col-6">
                <label for="tipo" class="form-label">Tipo</label>
                <input type="text" value="{{ $usuario['tipo'] }}"class="form-control form-control-sm" id="tipo">
            </div>
            <div class="mb-3 col-6">
                <label for="tipo" class="form-label">Usuario</label>
                <select class="form-select  form-select-sm" id="usuario">
                    @foreach ($usuarios as $u)
                    @if($u['id'] == $u['usuarios_id'])
                        <option value="{{ $u['id'] }}" selected>{{ $u['nome'] }}</option>
                    @else
                        <option value="{{ $u['id'] }}">{{ $u['nome'] }}</option>
                    @endif
                    @endforeach
                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="formFile" class="form-label">Default file input example</label>
                <input class="form-control" type="file" id="imagem">
            </div>
            <button type="button" id="cadastrar" class="btn btn-primary btn-sm mt-2">Alterar</button>
        </div>
        <input type="hidden" id="id_usuario" name="id_usuario" value="{{ $usuario['id'] }}">
        <img src="{{ Storage::url($usuario ['imagem']) }}" alt="Imagem do Usuario" style="max-width: 250px; max-height: 250px;">
    </div>

@endsection

