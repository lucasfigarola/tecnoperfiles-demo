@extends('layouts.admin')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bx bx-check-circle me-2 fs-4"></i>
            <div class="flex-grow-1">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Listado de Tipologías</h2>
        <a href="{{ route('admin.tipologias.create') }}" class="btn btn-primary">+ Nueva Tipología</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered" id="tabla-tipologias">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Tipo de Vidrio</th>
                    <th>Descripción</th>
                    <th>Peso (kg/m²)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tipologias as $tipologia)
                    <tr>
                        <td>{{ $tipologia->id }}</td>
                        <td>{{ $tipologia->codigo }}</td>
                        <td>{{ $tipologia->tipo_vidrio }}</td>
                        <td>{{ $tipologia->descripcion }}</td>
                        <td>{{ number_format($tipologia->peso_m2, 2) }}</td>
                        <td>
                            <a href="{{ route('admin.tipologias.edit', $tipologia) }}" class="btn btn-sm btn-warning">Editar</a>
                            <a href="#" class="btn btn-sm btn-danger">Eliminar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabla-tipologias').DataTable({
            language: {
                url: "{{ asset('js/datatables/Spanish.json') }}"
            }
        });
    });
</script>
@endpush