<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class loginController extends Controller
{
    public function Login(Request $request){
        $usuarios = Usuario::all();
        return view('Login')->with('usuarios',$usuarios);
    }
}
