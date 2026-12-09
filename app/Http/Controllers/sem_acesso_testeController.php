<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class sem_acesso_testeController extends Controller
{
     public function sem_acesso_teste(Request $request){
        $usuarios = Usuario::all();
        return view('sem_acesso')->with('usuarios',$usuarios);
    } 
}
