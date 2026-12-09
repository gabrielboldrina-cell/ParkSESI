<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class Recuperar_senhaController extends Controller
{
    public function Recuperar_senha(Request $request){
       $usuario = $request->usuario;
        return view('Recuperar_senha')->with('usuario', $usuario);
    }
}
