@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Editar piso de la obra: <strong>{{ $piso->obra->nombre }}</strong></h2>

    <form action="{{ route('admin.pisos.update', $piso) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="numero" class="form-label">Número del piso</label>
            <input type="number" name="numero" id="numero" class="form-control" required value="{{ old('numero', $piso->numero) }}">
        </div>

        <hr>

        <h4>Items existentes</h4>
        <div id="itemsContainer">
            @foreach ($piso->items as $index => $item)
                <div class="item-block border border-3 shadow-sm rounded p-3 mb-4">
                    <div class="mb-3">
                        <label>Tipología</label>
                        <select name="items[{{ $index }}][tipologia_id]" class="form-control">
                            @foreach($tipologias as $t)
                                <option value="{{ $t->id }}" {{ $item->tipologia_id == $t->id ? 'selected' : '' }}>
                                    {{ $t->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label>Cantidad</label>
                            <input type="number" name="items[{{ $index }}][cantidad]" class="form-control" required value="{{ $item->cantidad }}">
                        </div>
                        <div class="col-md-3">
                            <label>Ancho (mm)</label>
                            <input type="number" name="items[{{ $index }}][ancho]" class="form-control" required value="{{ $item->ancho }}">
                        </div>
                        <div class="col-md-3">
                            <label>Alto (mm)</label>
                            <input type="number" name="items[{{ $index }}][alto]" class="form-control" required value="{{ $item->alto }}">
                        </div>
                        <div class="col-md-3">
                            <label>Peso (kg)</label>
                            <input type="number" name="items[{{ $index }}][peso]" step="0.01" class="form-control" value="{{ $item->peso }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label><strong>Precios por proveedor</strong></label>
                        <div class="row">
                            @foreach ($proveedores as $proveedor)
                                @php
                                    $cotizacion = $item->cotizaciones->firstWhere('proveedor_id', $proveedor->id);
                                @endphp
                                <div class="col-md-3">
                                    <label>{{ $proveedor->nombre }}</label>
                                    <input type="number"
                                           name="items[{{ $index }}][precios][{{ $proveedor->id }}]"
                                           step="0.01"
                                           class="form-control"
                                           value="{{ $cotizacion->precio_unitario ?? '' }}">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarItem(this)">
                            Quitar ítem
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-secondary mb-3" onclick="agregarItem()">+ Agregar item</button>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Actualizar piso</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let itemIndex = {{ $piso->items->count() }};
    const container = document.getElementById('itemsContainer');
    const proveedores = @json($proveedores);
    const tipologias = @json($tipologias);

    function agregarItem() {
        const div = document.createElement('div');
        div.className = 'item-block border border-3 shadow-sm rounded p-3 mb-4';

        let html = `
            <div class="mb-3">
                <label>Tipología</label>
                <select name="items[${itemIndex}][tipologia_id]" class="form-control">
                    ${tipologias.map(t => `
                        <option value="${t.id}">${t.descripcion}</option>
                    `).join('')}
                </select>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <label>Cantidad</label>
                    <input type="number" name="items[${itemIndex}][cantidad]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Ancho (mm)</label>
                    <input type="number" name="items[${itemIndex}][ancho]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Alto (mm)</label>
                    <input type="number" name="items[${itemIndex}][alto]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Peso (kg)</label>
                    <input type="number" name="items[${itemIndex}][peso]" step="0.01" class="form-control">
                </div>
            </div>

            <div class="mt-3">
                <label><strong>Precios por proveedor</strong></label>
                <div class="row">
                    ${proveedores.map(p => `
                        <div class="col-md-3">
                            <label>${p.nombre}</label>
                            <input type="number" name="items[${itemIndex}][precios][${p.id}]" step="0.01" class="form-control">
                        </div>
                    `).join('')}
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarItem(this)">
                    Quitar ítem
                </button>
            </div>
        `;

        div.innerHTML = html;
        container.appendChild(div);
        itemIndex++;
    }

    function eliminarItem(btn) {
        const block = btn.closest('.item-block');
        if (block) {
            block.remove();
        }
    }
</script>
@endpush