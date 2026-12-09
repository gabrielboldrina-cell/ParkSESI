<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class CadastroUsuarioController extends Controller
{
    public function cadastrar_usuario(request $request){
    $usuario = $request->usuario;
        return view('CadastroUsuario_teste')->with('usuario',$usuario);
    }
    public function CadastroController(Request $request)
    {
        $usuario = $request->usuario;
        return view('CadastroUsuario')->with('usuario',$usuario);
    }
}
