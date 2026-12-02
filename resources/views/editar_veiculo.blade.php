@extends('layouts.principal')
@section('title', 'editar Veiculo')

@vite('resources/js/editar_veiculo.js')
@vite('resources/css/editar_veiculo.css')
@section('content')

<div class="container-cadastro">
    <h3>Cadastro de Veículo</h3>
    <p>Preencha os dados abaixo para editar os dados do veículo.</p>
    <div class="row mt-4">

        <div class="mb-3 col-md-6">
            <label for="placa">Placa</label>
            <input type="text" value="{{ $v->placa }}"class="form-control" id="placa">
        </div>

        <div class="mb-3 col-md-6">
            <label for="marca">Marca</label>
            <input type="text" value="{{ $v->marca }}"class="form-control" id="marca">
        </div>

        <div class="mb-3 col-md-6">
            <label for="modelo">Modelo</label>
            <input type="text" value="{{ $v->modelo }}" class="form-control" id="modelo">
        </div>

        <div class="mb-3 col-md-6">
            <label for="telefone">Cor</label>
            <input type="text" value="{{ $v->cor }}"class="form-control" id="cor">
        </div>

        <div class="mb-3 col-md-6">
            <label for="departamento">Ano</label>
            <input type="text" value="{{ $v->ano }}"class="form-control" id="ano">
        </div>


    </div>
     <input type="hidden" id="id_veiculo" name="id_veiculo" value="{{ $v->id }}">
    <button type="button" id="alterar" class="btn btn-primary btn-sm mt-2">Alterar</button>

</div>


            

@endsection

