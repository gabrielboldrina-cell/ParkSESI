<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class configController extends Controller
{
    public function configuracoes(request $request){
       $usuario = $request->usuario;
        return view('config')->with('usuario',$usuario);
    }
}
