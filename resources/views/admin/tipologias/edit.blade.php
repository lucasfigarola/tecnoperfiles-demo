@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Editar Tipología</h2>

    <form action="{{ route('admin.tipologias.update', $tipologia) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="codigo" class="form-label">Código</label>
            <input type="text" name="codigo" id="codigo" class="form-control" value="{{ old('codigo', $tipologia->codigo) }}" required>
        </div>

        <div class="mb-3">
            <label for="tipo_vidrio" class="form-label">Tipo de Vidrio</label>
            <input type="text" name="tipo_vidrio" id="tipo_vidrio" class="form-control" value="{{ old('tipo_vidrio', $tipologia->tipo_vidrio) }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion', $tipologia->descripcion) }}" required>
        </div>

        <div class="mb-3">
            <label for="peso_m2" class="form-label">Peso (kg/m²)</label>
            <input type="number" step="0.01" name="peso_m2" id="peso_m2" class="form-control" value="{{ old('peso_m2', $tipologia->peso_m2) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.tipologias.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection