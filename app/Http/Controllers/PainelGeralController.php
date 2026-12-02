<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaborador;


class PainelGeralController extends Controller
{
    public function PainelGeral(Request $request){
        return view('painel_geral');
    }

    public function editar_colaborador(Request $request,$id){
        $colaborador = Colaborador::find($id);
        if($colaborador){
            $colaborador = Colaborador::all();
            return view('editar_colaborador')->with('colaborador', $colaborador)
            ->with('colaborador', $colaborador);
        }
        return view('editar_colaborador');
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
        

}
