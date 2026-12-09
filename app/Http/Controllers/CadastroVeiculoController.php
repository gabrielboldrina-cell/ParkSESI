<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Veiculo;
use App\Models\Usuario;

class CadastroVeiculoController extends Controller
{
    public function CadastroVeiculoController(Request $request){
        $usuario = $request->usuario;
        return view('CadastroVeiculo')->with('usuario',$usuario);
    }

    public function salvar_veiculo(Request $request){
        $request->validate([
            'placa' => 'required|string|max:8|unique:veiculos',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'cor' => 'required|string|max:255',
            'ano' => 'required|integer|min:1900|max:' . (date('Y')),
        ]);

        try{
            $veiculo = new Veiculo();
            $veiculo->placa = $request->placa;
            $veiculo->marca = $request->marca;
            $veiculo->modelo = $request->modelo;
            $veiculo->cor = $request->cor;
            $veiculo->ano = $request->ano;

            $veiculo->save();

            return response()->json(['message' => 'Veículo cadastrado com sucesso!', 'erro' => 'n'], 200);
        }
        catch(\Throwable $th){
            return response()->json(['message' => 'Erro ao cadastrar veículo.', 'erro'  => $th->getMessage()], 200);
        }
    }


    public function listar_veiculos(Request $request){
        $veiculo=Veiculo::all();
        return response()->json(['veiculo' => $veiculo], 200);
    }

    public function alterar_veiculo(Request $request){

        $request->validate([
        'id' => 'required|integer|exists:veiculos,id',
        'placa' => 'required|string|max:8|unique:veiculos,placa,' . $request->id,
        'marca' => 'required|string|max:255',
        'modelo' => 'required|string|max:255',
        'cor' => 'required|string|max:255',
        'ano' => 'required|integer|min:1900|max:' . (date('Y')),
        ]);

        try{
            $veiculo = Veiculo::find($request->id);
            $veiculo->placa = $request->placa;
            $veiculo->marca = $request->marca;
            $veiculo->modelo = $request->modelo;
            $veiculo->cor = $request->cor;
            $veiculo->ano = $request->ano;

            $veiculo->save();

            return response()->json(['message' => 'Veículo alterado com sucesso!', 'erro' => 'n'], 200);
        }
        catch(\Throwable $th){
            return response()->json(['message' => 'Erro ao alterar veículo.', 'erro'  => $th->getMessage()], 200);
        }
    }

    public function ver_veiculo(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);
        $veiculo = Veiculo::find($request->id);
        if ($veiculo) {
            return response()->json(['veiculo' => $veiculo, 'erro' => 'n'], 200);
        } else {
            return response()->json(['message' => 'Veículo não encontrado!', 'erro' => 's'], 200);
        }
    }

    public function deletar_veiculo(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:veiculos,id',
        ]);

        try {
            $veiculo = Veiculo::find($request->id);
            $veiculo->delete();

            return response()->json(['message' => 'Veículo deletado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao deletar veículo.', 'erro'  => $th->getMessage()], 200);
        }
    }

    public function listar_veiculos_simples(Request $request)
    {
        $veiculos = Veiculo::select('id', 'placa')->get();
        return response()->json(['veiculos' => $veiculos], 200);
    }

    public function editar_veiculo(Request $request,$id){
        $veiculo = Veiculo::find($id);
        $usuario = $request->usuario;
        if($veiculo){
            $veiculos = Veiculo::all();
            return view('editar_veiculo')->with('v', $veiculo)
            ->with('veiculos', $veiculos)->with('usuario',$usuario);
        }
        return redirect()->route('editar_veiculo');
    }

    public function Tabela(Request $request)
    { $usuario = $request->usuario;
        $veiculos = Veiculo::query()
         
            ->leftJoin('carro_colaborador', 'veiculos.id', '=', 'carro_colaborador.veiculos_id')
            ->select(
                'veiculos.id',
                'veiculos.marca',
                'veiculos.modelo',
                'veiculos.ano',
                'veiculos.cor',
                'veiculos.placa',
                'carro_colaborador.colaborador_id'
                )->get();
            return view('Tabela_veiculo')->with('veiculos', $veiculos)->with('usuario',$usuario);
    }

    public function Tabela_veiculo(Request $request){
        $usuario = $request->usuario;
        return view('Tabela_veiculo')->with('usuario',$usuario);
    }

    
}
