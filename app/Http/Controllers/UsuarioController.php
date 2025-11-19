<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsuarioController extends Controller
{
    public function usuarios(){
    $titulo_pagina = 'Administración de Usuarios';
    $usuarios = User::all();
    return view('modules.usuarios.index', compact('titulo_pagina','usuarios'));
}


public function edit($id) {
    $titulo_pagina = 'Editar Usuario';
    $usuario = User::findOrFail($id);
    return view('modules.usuarios.edit', compact('titulo_pagina','usuario'));
}

public function passwordForm($id) {
    $titulo_pagina = 'Cambiar Contraseña';
    $usuario = User::findOrFail($id);
    return view('modules.usuarios.password', compact('titulo_pagina','usuario'));
}
public function update(Request $request, $id) {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email'
        ]);

        $usuario->update($request->all());

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

   
}
