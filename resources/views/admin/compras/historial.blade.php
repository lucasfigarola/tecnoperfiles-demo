@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Historial de adjudicaciones</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bx bx-check-circle me-2 fs-4"></i>
            <div class="flex-grow-1">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if ($compras->isEmpty())
        <div class="alert alert-info">Aún no hay adjudicaciones registradas.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered" id="tabla-compras">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Obra</th>
                        <th>Piso</th>
                        <th>Ítems adjudicados</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($compras as $compra)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($compra->fecha)->format('d/m/Y') }}</td>
                            <td>{{ $compra->piso->obra->nombre }}</td>
                            <td>Piso {{ $compra->piso->numero }}</td>
                            <td>
                                <ul class="mb-0">
                                    @foreach ($compra->detalles as $detalle)
                                        <li>
                                            {{ $detalle->proveedor->nombre }}: ${{ number_format($detalle->precio_final, 2, ',', '.') }}
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td><strong>${{ number_format($compra->total, 2, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabla-compras').DataTable({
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
            },
            order: [[0, 'desc']]
        });
    });
</script>
@endpush