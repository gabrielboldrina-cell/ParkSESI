<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class loginController extends Controller
{
    public function Login(Request $request){
        $usuario = $request->usuario;
        return view('Login');
    }
}
