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
    public function tabela_teste(Request $request)
    {
        $colaborador = Colaborador::select(
            'colaboradores.nome',
            'colaboradores.nif',
            'colaboradores.email',
            'colaboradores.telefone',
            'colaboradores.departamento',
            'colaboradores.situacao',
            'colaboradores.saida_almoco',
            'colaboradores.volta_almoco'
        )->get()->all();
        return view('painel_geral')->with('colaborador', $colaborador);
    }
        

}
