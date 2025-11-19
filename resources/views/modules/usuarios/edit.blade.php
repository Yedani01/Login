@extends('layouts.main')

@section('contenido')

<div class="container d-flex justify-content-center mt-5">

    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%; border-radius: 15px;">

        <h3 class="text-center mb-4">Editar Usuario</h3>

        <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control form-control-lg" name="name" 
                       value="{{ $usuario->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control form-control-lg" name="email" 
                       value="{{ $usuario->email }}" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-lg">Cancelar</a>
                <button class="btn btn-primary btn-lg">Guardar Cambios</button>
            </div>

        </form>

    </div>

</div>

@endsection
