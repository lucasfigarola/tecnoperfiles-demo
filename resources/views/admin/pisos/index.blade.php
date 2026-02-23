@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Listado de Pisos</h2>

    <div class="table-responsive">
        <table class="table table-bordered" id="tabla-pisos">
            <thead class="table-light">
                <tr>
                    <th>Obra</th>
                    <th>Número de Piso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pisos as $piso)
                    <tr>
                        <td>{{ $piso->obra->nombre }}</td>
                        <td>{{ $piso->numero }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-info">Ver</a>
                            <a href="#" class="btn btn-sm btn-warning">Editar</a>
                            <a href="{{ route('admin.pisos.estadisticas', $piso->id) }}" class="btn btn-sm btn-secondary">Estadísticas</a>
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
        $('#tabla-pisos').DataTable({
            language: {
                url: "{{ asset('js/datatables/Spanish.json') }}"
            }
        });
    });
</script>
@endpush