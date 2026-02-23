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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bx bx-error-circle me-2 fs-4"></i>
            <div class="flex-grow-1">
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <h2 class="mb-4">Precios para el piso {{ $piso->numero }} de la obra: <strong>{{ $piso->obra->nombre }}</strong></h2>

    <div class="card mb-5">
        @if ($yaAdjudicado)
            <div class="alert alert-warning">
                Este piso ya fue adjudicado.
            </div>
        @endif
        <div class="card-body">
            <h4 class="card-title mb-4">Adjudicación manual por ítem</h4>

            <form action="{{ route('admin.compras.store', $piso) }}" method="POST">
                @csrf
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipología</th>
                            <th>Cant.</th>
                            <th>Ancho x Alto</th>
                            <th>Proveedor adjudicado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($piso->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->tipologia->descripcion }}</td>
                                <td>{{ $item->cantidad }}</td>
                                <td>{{ $item->ancho }} x {{ $item->alto }} mm</td>
                                <td>
                                    @if ($yaAdjudicado)
                                        @php
                                            $detalle = $adjudicaciones[$item->id] ?? null;
                                        @endphp
                                        @if ($detalle)
                                            <span class="badge bg-light-success text-success">
                                                {{ $detalle->proveedor->nombre }} - ${{ number_format($detalle->precio_final, 2, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-muted">No adjudicado</span>
                                        @endif
                                    @else
                                        <select name="items[{{ $item->id }}]" class="form-select @error("items.{$item->id}") is-invalid @enderror" required>
                                            <option value="">-- Elegir proveedor --</option>
                                            @foreach ($item->cotizaciones->sortBy('precio_unitario') as $cotizacion)
                                                <option value="{{ $cotizacion->proveedor_id }}"
                                                    @if ($seleccionSugerida[$item->id] == $cotizacion->proveedor_id) selected @endif
                                                    style="{{ $seleccionSugerida[$item->id] == $cotizacion->proveedor_id ? 'background-color: #d1e7dd; font-weight: bold;' : '' }}"
                                                >
                                                    {{ $cotizacion->proveedor->nombre }} - ${{ number_format($cotizacion->precio_unitario, 2, ',', '.') }}
                                                    {{ $seleccionSugerida[$item->id] == $cotizacion->proveedor_id ? ' ✔ MÁS ECONÓMICO' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (! $yaAdjudicado)
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success">Confirmar adjudicación manual</button>
                    </div>
                @endif
            </form>
        </div>
    </div>

        {{-- Detalle de ítems --}}
    <hr>
    <div class="mt-4">
        <button class="btn btn-outline-secondary mb-3" type="button" onclick="toggleDetalle()">Mostrar/Ocultar detalle de precio de ítems</button>
        
        <div class="card" id="detalle-items" style="display: none;">
            <div class="card-body">
            <h4>Detalle de precio de ítems del piso</h4>
            <div class="table-responsive">
                <table id="detalleTabla" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipología</th>
                            <th>Cant.</th>
                            <th>Ancho</th>
                            <th>Alto</th>
                            <th>Peso</th>
                            <th>Perímetro</th>
                            <th>Superficie</th>
                            @foreach ($proveedores as $p)
                                <th>{{ $p->nombre }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detallePorItem as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item['tipologia'] }}</td>
                                <td>{{ $item['cantidad'] }}</td>
                                <td>{{ $item['ancho'] }} mm</td>
                                <td>{{ $item['alto'] }} mm</td>
                                <td>{{ $item['peso'] ? $item['peso'].' kg' : '-' }}</td>
                                <td>{{ number_format($item['perimetro'], 2) }} m</td>
                                <td>{{ number_format($item['superficie'], 2) }} m²</td>
                                @foreach ($proveedores as $p)
                                    @php
                                        $precio = $item['precios'][$p->id] ?? null;
                                        $esMasBarato = $item['proveedor_mas_barato'] === $p->nombre;
                                    @endphp
                                    <td class="{{ $esMasBarato ? 'table-success fw-bold' : '' }}">
                                        @if ($precio)
                                            ${{ number_format($precio, 2, ',', '.') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
    <hr>

    {{-- Resumen del proveedor más barato --}}
    {{--
    <div class="alert alert-info mb-5">
        El proveedor más económico para este piso es 
        <strong>{{ array_search($minimo, $totalesPorProveedor) }}</strong> 
        con un total de <strong>${{ number_format($minimo, 2, ',', '.') }}</strong>.
    </div>
    --}}

    {{-- Tabla de totales --}}
    <div class="card mb-5">
        <div class="card-body">
            <h4 class="card-title mb-4">Totales por proveedor</h4>
            <table class="table table-bordered mb-4">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Total (sin IVA)</th>
                        <th>Diferencia con el más barato</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($totalesPorProveedor as $proveedor => $total)
                        <tr class="{{ $total == $minimo ? 'table-success' : '' }}">
                            <td>{{ $proveedor }}</td>
                            <td>${{ number_format($total, 2, ',', '.') }}</td>
                            <td>
                                @if ($total == $minimo)
                                    <strong>Más barato</strong>
                                @else
                                    {{ number_format((($total - $minimo) / $minimo) * 100, 2) }}%
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Gráfico comparativo --}}
            <h5 class="mb-3">Comparación visual de precios</h5>
            <canvas id="chartTotales" height="100"></canvas>
        </div>
    </div>

</div>

@php
    $coloresPorProveedor = collect($totalesPorProveedor)->map(function ($total) use ($minimo) {
        return $total == $minimo ? 'rgba(75, 192, 192, 0.8)' : 'rgba(153, 102, 255, 0.6)';
    })->values();
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartTotales').getContext('2d');

    const data = {
        labels: @json(array_keys($totalesPorProveedor)),
        datasets: [{
            label: 'Total sin IVA ($)',
            data: @json(array_values($totalesPorProveedor)),
            backgroundColor: @json($coloresPorProveedor),
            borderWidth: 1
        }]
    };

    const config = {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Total en $'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    };

    new Chart(ctx, config);

    function toggleDetalle() {
        const div = document.getElementById('detalle-items');
        div.style.display = div.style.display === 'none' ? 'block' : 'none';
    }
</script>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#detalleTabla').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Exportar a Excel',
                className: 'btn btn-outline-success btn-sm'
            },
            {
                extend: 'csvHtml5',
                text: 'Exportar a CSV',
                className: 'btn btn-outline-info btn-sm'
            },
            {
                extend: 'pdfHtml5',
                text: 'Exportar a PDF',
                className: 'btn btn-outline-danger btn-sm',
                orientation: 'landscape',
                pageSize: 'A4'
            }
        ],
        language: {
            url: "{{ asset('js/datatables/Spanish.json') }}"
        }
    });
});
</script>
@endpush