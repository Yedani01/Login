@extends('layouts.main')

@section('contenido')
<div class="container mt-4">

    <h3 class="mb-4">Administración de Usuarios</h3>

    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Estado</th>
                <th>Editar</th>
                <th>Eliminar</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($usuarios as $usuario)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>

                {{-- Botón para activar/desactivar --}}
                <td>
                    <form action="{{ route('usuarios.estado', $usuario->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm 
                            {{ $usuario->activo ? 'btn-success' : 'btn-danger' }}">
                            <i class="bi {{ $usuario->activo ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                        </button>
                    </form>
                </td>

                {{-- Botón editar --}}
                <td>
                   <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square"></i>
</a>

                </td>

                {{-- Botón eliminar --}}
                <td>
                    <form action="#" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

                {{-- Actualizar password --}}
                <td>
                    <a href="#" class="btn btn-info btn-sm">
                        <i class="bi bi-key-fill"></i>
                    </a>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>

</div>
@endsection
