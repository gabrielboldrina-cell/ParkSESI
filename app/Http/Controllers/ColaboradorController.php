<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaborador;
use App\Models\Usuario;


class ColaboradorController extends Controller
{
    public function CadastroController(Request $request){
        $usuarios = Usuario::all();
        return view('CadastroColaborador')->with('usuarios',$usuarios);
    }

    


    public function salvar_colaborador(Request $request){
        $request->validate([
            'nome' => 'required|string|max:255',
            'nif' => 'required|string|',
            'email' => 'required|string|email|max:255',
            'telefone' => 'required|string|max:15',
            'departamento' => 'required|string|max:255',
            'situacao' => 'required|string|',
            'saida_almoco' => '|string|max:255',
            'volta_almoco' => '|string|max:255',
            
        ]);

        try{
            $colaborador = new Colaborador();

            
            $colaborador->nome = $request->nome;
            $colaborador->nif = $request->nif;
            $colaborador->email = $request->email;
            $colaborador->telefone = $request->telefone;
            $colaborador->departamento = $request->departamento;
            $colaborador->situacao = $request->situacao;
            $colaborador->saida_almoco = $request->saida_almoco;
            $colaborador->volta_almoco = $request->volta_almoco;

            $colaborador->save();   

            return response ()->json(['message' => 'Colaborador cadastrado com sucesso!', 'erro' => 'n'], 200);
        }
        catch(\Throwable $th){
            return response ()->json(['message' => 'Erro ao cadastrar colaborador', 'erro'  => $th->getMessage()], 200);
        }
    }

    public function listar_colaboradores(Request $request){
        $colaborador=Colaborador::all();
        return response()->json(['colaborador' => $colaborador], 200);
    } 
    
    public function listar_colaboradores_simples(Request $request){
        $colaborador=Colaborador::select('id', 'nome')->get();
        return response()->json(['colaborador' => $colaborador], 200);
    }

    public function alterar_colaborador(Request $request){

        $request->validate([
        'id' => 'required',
        'nome' => 'required|string|max:255',
        'nif' => 'required|string|',
        'email' => 'required|string|email|max:255|',
        'telefone' => 'required|string|max:15',
        'departamento' => 'required|string|max:255',
        'situacao' => 'required|string|',
        'saida_almoco' => 'required|string|',
        'volta_almoco' => 'required|string|'
    ]);
    
        try { 

        $colaborador = Colaborador::find($request->id);

        if($colaborador->email != $request->cpf){
             $colaborador_email_igual = Colaborador::where('email', $request->email)->first();
            if($colaborador_email_igual){
                return response()->json(['message' => 'Email já cadastrado!', 'erro' => 's'], 200);
                }
            }
            $colaborador->nome = $request->nome;
            $colaborador->nif = $request->nif;
            $colaborador->email = $request->email;
            $colaborador->telefone = $request->telefone;
            $colaborador->departamento = $request->departamento;
            $colaborador->situacao = $request->situacao;
            $colaborador->saida_almoco = $request->saida_almoco;
            $colaborador->volta_almoco = $request->volta_almoco;

            $colaborador->save();

            return response()->json(['message' => 'Colaborador alterado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao alterar colaborador!', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }
    
    public function deletar_colaborador(Request $request){
        $request->validate([
            'id_colaborador' => 'required|integer|exists:colaborador,id',
        ]);
    
        try {
            $colaborador = Colaborador::find($request->id_colaborador);
            $colaborador->delete();
    
            return response()->json(['message' => 'Colaborador deletado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao deletar colaborador!','erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }   

   

}
