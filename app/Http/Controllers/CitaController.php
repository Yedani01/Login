<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Cliente;

class CitaController extends Controller
{
    public function index() {
        $titulo_pagina = 'Listado de Citas';
        $citas = Cita::all();
        $clientes = Cliente::all();
        return view('modules.citas.index', compact('titulo_pagina','citas','clientes'));
    }

    public function create() {
        $titulo_pagina = 'Agendar Cita';
        $clientes = Cliente::all();
        return view('modules.citas.create', compact('titulo_pagina','clientes'));
    }

    public function store(Request $request) {
        $request->validate([
            'fecha_hora' => 'required',
            'motivo' => 'required',
            'cliente_id' => 'required',
            'mascota' => 'required',
            'telefono' => 'required'
        ]);

        Cita::create($request->all());

        return redirect()->route('citas.index')->with('success','Cita agendada correctamente.');
    }
}
