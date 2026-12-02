@extends('layouts.principal')
@section('title', 'editar Colaborador')

@vite('resources/js/editar_colaborador.js')
@section('content')

 <h3 class="text-center">Cadastro de Colaborador</h3>
    <div class="row mt-3 justify-content-center d-flex">
        <div class="col-6 row">
            <div class="mb-3 col-6">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" value="{{ $colaborador->nome }}" class="form-control form-control-sm" id="nome">
            </div>
            <div class="mb-3 col-6">
                <label for="nif" class="form-label">Nif</label>
                <input type="text" value="{{ $colaborador->nif }}" class="form-control form-control-sm" id="nif">
            </div>
            <div class="mb-3 col-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" value="{{ $colaborador->email }}" class="form-control form-control-sm" id="email">
            </div>
            <div class="mb-3 col-6">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" value="{{ $colaborador->telefone }}" class="form-control form-control-sm" id="telefone">
            </div>
            <div class="mb-3 col-6">
                <label for="departamento" class="form-label">Departamento</label>
                <input type="text" value="{{ $colaborador->departamento }}" class="form-control form-control-sm" id="departamento">
            </div>
            <div class="mb-3 col-6">
                <label for="situacao" class="form-label">Situacao</label>
                <input type="text" value="{{ $colaborador->situacao }}" class="form-control form-control-sm" id="situacao">
            </div>
            <div class="mb-3 col-6">
                <label for="saida_almoco" class="form-label">Saida do Almoco</label>
                <input type="text" value="{{ $colaborador->saida_almoco }}" class="form-control form-control-sm" id="saida_almoco">
            </div>
            <div class="mb-3 col-6">
                <label for="volta_almoco" class="form-label">Volta do Almoco</label>
                <input type="text" value="{{ $colaborador->volta_almoco }}" class="form-control form-control-sm" id="volta_almoco">
            </div>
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

