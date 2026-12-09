<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class configController extends Controller
{
    public function configuracoes(request $request){
        $usuarios = Usuario::all();
        return view('config')->with('usuarios',$usuarios);
    }
}
