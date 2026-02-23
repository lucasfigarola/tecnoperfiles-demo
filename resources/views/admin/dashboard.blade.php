@extends('layouts.admin')

@section('content')
<div class="container">
    {{-- Bienvenida --}}
    <div class="mb-4">
        <h3>¡Bienvenido, {{ Auth::user()->name ?? 'usuario' }}!</h3>
        <p class="text-muted">Usá este panel para gestionar las obras, pisos, tipologías y cotizaciones de forma rápida y sencilla.</p>
    </div>

    {{-- Tarjetas resumen --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <h5 class="card-title">Obras registradas</h5>
                    <p class="fs-3">{{ $obrasCount }}</p>
                    <a href="{{ route('admin.obras.index') }}" class="btn btn-sm btn-outline-primary">Ver obras</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h5 class="card-title">Pisos creados</h5>
                    <p class="fs-3">{{ $pisosCount }}</p>
                    <a href="{{ route('admin.pisos.index') }}" class="btn btn-sm btn-outline-success">Ver pisos</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <h5 class="card-title">Proveedores</h5>
                    <p class="fs-3">{{ $proveedoresCount }}</p>
                    <a href="{{ route('admin.proveedores.index') }}" class="btn btn-sm btn-outline-warning">Ver proveedores</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="mt-5">
        <h5>Accesos rápidos</h5>
        <a href="{{ route('admin.obras.create') }}" class="btn btn-primary me-2 mt-2">+ Nueva Obra</a>
        <a href="{{ route('admin.tipologias.create') }}" class="btn btn-secondary mt-2">+ Nueva Tipología</a>
        <a href="{{ route('admin.proveedores.create') }}" class="btn btn-outline-dark mt-2">+ Nuevo Proveedor</a>
    </div>

    {{-- Métrica dinámica: Gráfico de pisos por obra --}}
    <div class="mt-5">
        <h5 class="mb-3">Distribución de pisos por obra</h5>
        <canvas id="graficoPisosObra" height="100"></canvas>
    </div>
    <div class="mt-5">
      <h5 class="mb-3">Cotizaciones por proveedor</h5>
      <canvas id="graficoCotizacionesProveedor" height="120"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('graficoPisosObra').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($pisosPorObra)),
            datasets: [{
                label: 'Cantidad de pisos',
                data: @json(array_values($pisosPorObra)),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const ctx2 = document.getElementById('graficoCotizacionesProveedor').getContext('2d');

    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: @json(array_keys($itemsPorProveedor)),
            datasets: [{
                label: 'Cantidad de cotizaciones',
                data: @json(array_values($itemsPorProveedor)),
                backgroundColor: 'rgba(255, 159, 64, 0.6)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
