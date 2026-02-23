@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">Crear Obra</div>
    <div class="card-body">
        <form action="{{ route('admin.obras.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre de la obra</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Crear y agregar piso</button>
        </form>
    </div>
</div>
@endsection