@extends('layouts.main')

@section('contenido')

<div class="container d-flex justify-content-center mt-5">

    <div class="card shadow-lg p-4" style="max-width: 600px; width: 100%; border-radius: 15px;">

        <h3 class="text-center mb-4">Agendar Cita</h3>

        <form action="{{ route('citas.store') }}" method="POST">
            @csrf

            <!-- FECHA Y HORA -->
            <div class="mb-3">
                <label class="form-label">Fecha y Hora</label>
                <input type="datetime-local" name="fecha_hora" class="form-control form-control-lg" required>
            </div>

            <!-- MOTIVO -->
            <div class="mb-3">
                <label class="form-label">Motivo de la Cita</label>
                <textarea name="motivo" class="form-control form-control-lg" rows="3" required></textarea>
            </div>

            <!-- CLIENTE -->
            <div class="mb-3">
                <label class="form-label">Cliente</label>
                <input type="text" name="cliente" class="form-control form-control-lg" placeholder="Nombre del cliente" required>
            </div>

            <!-- MASCOTA -->
            <div class="mb-3">
                <label class="form-label">Mascota</label>
                <input type="text" name="mascota" class="form-control form-control-lg" placeholder="Nombre de la mascota" required>
            </div>

            <!-- TELÉFONO -->
            <div class="mb-3">
                <label class="form-label">Número de Teléfono</label>
                <input type="tel" name="telefono" class="form-control form-control-lg" 
                       placeholder="Ej: 555-123-4567" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('citas.index') }}" class="btn btn-secondary btn-lg">Cancelar</a>
                <button class="btn btn-primary btn-lg">Guardar Cita</button>
            </div>

        </form>

    </div>

</div>

@endsection
