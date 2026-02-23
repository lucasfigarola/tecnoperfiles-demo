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
        <h2 class="mb-0">Listado de Obras</h2>
        <a href="{{ route('admin.obras.create') }}" class="btn btn-primary">+ Nueva Obra</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered" id="tabla-obras">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Cantidad de pisos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($obras as $obra)
                    <tr>
                        <td>{{ $obra->id }}</td>
                        <td>{{ $obra->nombre }}</td>
                        <td>{{ $obra->pisos_count }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">Editar</a>
                            <a href="{{ route('admin.obras.pisos', $obra->id) }}" class="btn btn-sm btn-info">Ver pisos con precios</a>
                            <a href="{{ route('admin.pisos.create', $obra->id) }}" class="btn btn-sm btn-success">+ Piso</a>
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
        $('#tabla-obras').DataTable({
            language: {
                url: "{{ asset('js/datatables/Spanish.json') }}"
            }
        });
    });
</script>
@endpush