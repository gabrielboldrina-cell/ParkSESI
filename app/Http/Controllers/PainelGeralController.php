<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaborador;
use App\Models\Usuario;


class PainelGeralController extends Controller
{
    public function PainelGeral(Request $request){
        $usuario = $request->usuario;
        return view('painel_geral')->with('usuario',$usuario);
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
        $usuario = $request->usuario;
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
        return view('painel_geral')->with('colaborador', $colaborador)->with('usuario',$usuario);
    }

    
}