<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaborador;
use App\Models\Veiculo;


class PainelGeralController extends Controller
{
    public function PainelGeral(Request $request){
        return view('painel_geral');
    }

    public function editar_colaborador(Request $request,$id){
        $colaborador = Colaborador::find($id);
        if($colaborador){
            $colaboradores = Colaborador::all();
            return view('editar_colaborador')->with('c', $colaborador)
            ->with('colaboradores', $colaboradores);
        }
        return redirect()->route('editar_colaborador');
    }



    public function  Painel_Geral (Request $request)
    {
        $colaborador = Colaborador::select(
            'colaborador.id',
            'colaborador.nome',
            'colaborador.nif',
            'colaborador.email',
            'colaborador.telefone',
            'colaborador.departamento',
            'colaborador.situacao',
            'colaborador.saida_almoco',
            'colaborador.volta_almoco'
        )->get()->all();
        return view('painel_geral')->with('colaborador', $colaborador);
    }

    public function editar_veiculo(Request $reuquest, $id){
        $veiculo = Veiculo::find($id);
        if($veiculo){
            $veiculos = Veiculo::all();
            return view('editar_veiculo')->with('v', $veiculo)
            ->with('veiculos', $veiculos);
        }
        return redirect()->route('editar_veiculo');
    }

    public function Painel_Geral_Veiculo(Request $request)
    {
        $veiculos = Veiculo::select(
            'veiculo.id',
            'veiculo.marca',
            'veiculo.modelo',
            'veiculo.ano',
            'veiculo.cor',
            'veiculo.placa',
            'veiculo.colaborador_id'
        )->get()->all();
        return view('painel_geral')->with('veiculos', $veiculos);
    }
        

}
