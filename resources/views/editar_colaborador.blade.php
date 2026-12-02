@extends('layouts.principal')
@section('title', 'editar Colaborador')

@vite('resources/js/editar_colaborador.js')
@vite('resources/css/editar_colaborador.css')
@section('content')

<div class="container-cadastro">
    <h3>Cadastro de colaborador</h3>
    <p>Preencha os dados abaixo para editar os dados do colaborador.</p>
    <div class="row mt-4">

        <div class="mb-3 col-md-6">
            <label for="nome">Nome completo</label>
            <input type="text" value="{{ $c->nome }}"class="form-control" id="nome">
        </div>

        <div class="mb-3 col-md-6">
            <label for="nif">NIF</label>
            <input type="text" value="{{ $c->nif }}"class="form-control" id="nif">
        </div>

        <div class="mb-3 col-md-6">
            <label for="email">Email</label>
            <input type="email" value="{{ $c->email }}" class="form-control" id="email">
        </div>

        <div class="mb-3 col-md-6">
            <label for="telefone">Telefone</label>
            <input type="text" value="{{ $c->telefone }}"class="form-control" id="telefone">
        </div>

        <div class="mb-3 col-md-6">
            <label for="departamento">Departamento</label>
            <input type="text" value="{{ $c->departamento }}"class="form-control" id="departamento">
        </div>

        
            <div class="mb-3 col-6">
                <label for="situacao" class="form-label">Situacao</label>
                <input type="text" value="{{ $c->situacao }}" class="form-control form-control-sm" id="situacao">
            </div>

        <div class="mb-3 col-md-6">
            <label for="saida_almoco">Saída Almoço</label>
            <input type="text" value="{{ $c->saida_almoco }}"class="form-control" id="saida_almoco">
        </div>

        <div class="mb-3 col-md-6">
            <label for="volta_almoco">Volta Almoço</label>
            <input type="text" value="{{ $c->volta_almoco }}"class="form-control" id="volta_almoco">
        </div>

    </div>
     <input type="hidden" id="id_colaborador" name="id_colaborador" value="{{ $c->id }}">
    <button type="button" id="alterar" class="btn btn-primary btn-sm mt-2">Alterar</button>

</div>


            

@endsection

