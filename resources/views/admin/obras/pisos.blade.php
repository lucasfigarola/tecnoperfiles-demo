@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Listado de Pisos de la obra: {{ $obra->nombre }}</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Pisos de la obra {{ $obra->nombre }}</h5>
        <!-- Botón para agregar un nuevo piso -->
        <a href="{{ route('admin.pisos.create', ['obra' => $obra->id]) }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Agregar piso
        </a>
    </div>

    @forelse($obra->pisos as $piso)
        <div class="card mb-5">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Piso {{ $piso->numero }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pisos.estadisticas', $piso->id) }}" class="btn btn-sm btn-outline-primary">
                        Ver precios
                    </a>
                    @if (!$piso->compra)
                        <a href="{{ route('admin.pisos.edit', $piso->id) }}" class="btn btn-sm btn-warning">
                            <i class="bx bx-pencil"></i> Editar
                        </a>
                    @else
                        <button class="btn btn-sm btn-outline-secondary" disabled>
                            <i class="bx bx-pencil"></i> Editar
                        </button>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                @if ($piso->items->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tipología</th>
                                    <th>Cant.</th>
                                    <th>Ancho</th>
                                    <th>Alto</th>
                                    <th>Peso</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($piso->items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->tipologia->descripcion }}</td>
                                        <td>{{ $item->cantidad }}</td>
                                        <td>{{ $item->ancho }} mm</td>
                                        <td>{{ $item->alto }} mm</td>
                                        <td>{{ $item->peso ? $item->peso.' kg' : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-3">Este piso aún no tiene ítems registrados.</p>
                @endif
            </div>
        </div>
    @empty
        <p>No hay pisos registrados para esta obra.</p>
    @endforelse
</div>
@endsection