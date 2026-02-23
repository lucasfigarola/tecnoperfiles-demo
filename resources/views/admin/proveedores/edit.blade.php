@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Editar Proveedor</h2>

    <form action="{{ route('admin.proveedores.update', $proveedor) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del proveedor</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $proveedor->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label for="alias" class="form-label">Alias (opcional)</label>
            <input type="text" name="alias" id="alias" class="form-control" value="{{ old('alias', $proveedor->alias) }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection