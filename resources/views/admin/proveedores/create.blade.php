@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Agregar Nuevo Proveedor</h2>

    <form action="{{ route('admin.proveedores.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del proveedor</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="alias" class="form-label">Alias (opcional)</label>
            <input type="text" name="alias" id="alias" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection