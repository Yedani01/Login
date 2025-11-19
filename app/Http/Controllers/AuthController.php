<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        $titulo_pagina = 'Inicio Sesion Usuario';
        return view('modules.login.index', compact('titulo_pagina'));
    }

    public function home()
    {
        $titulo_pagina = 'inicio';
        return view('modules.home.home', compact('titulo_pagina'));
    }

    public function loginvalidar(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->with('error', 'Correo o contraseña inválida.');
    }
    public function usuarios()
    {
        $titulo_pagina = 'Lista';
        $usuarios = User::all(); 

        return view('modules.usuarios.index', compact('titulo_pagina','usuarios'));
    }
    //cambia estado usuario
    public function cambiarEstado($id)
{
    $usuario = User::find($id);

    $usuario->activo = !$usuario->activo; 
    $usuario->save();

    return back()->with('success', 'Estado actualizado correctamente');
}
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
}
public function editar($id)
{
    $usuario = User::findOrFail($id);
    $titulo_pagina = "Editar Usuario";

    return view('modules.editar', compact('usuario', 'titulo_pagina'));
}
public function eliminar($id)
{
    $usuario = User::findOrFail($id);
    $usuario->delete();

    return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
}





   
}
