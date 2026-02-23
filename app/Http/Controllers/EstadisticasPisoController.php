<?php

namespace App\Http\Controllers;

use App\Models\Piso;
use App\Models\Proveedor;
use App\Models\Compra;
use App\Models\CompraDetalle;
use Illuminate\Http\Request;

class EstadisticasPisoController extends Controller
{
    public function show(Piso $piso)
    {
        // Cargar los ítems con sus cotizaciones y proveedores
        $piso->load('items.cotizaciones.proveedor');

        $totalesPorProveedor = [];

        foreach ($piso->items as $item) {
            foreach ($item->cotizaciones as $cotizacion) {
                $proveedor = $cotizacion->proveedor->nombre;
                $subtotal = $cotizacion->precio_unitario;

                if (!isset($totalesPorProveedor[$proveedor])) {
                    $totalesPorProveedor[$proveedor] = 0;
                }

                $totalesPorProveedor[$proveedor] += $subtotal;
            }
        }

        // Calcular el proveedor más barato
        $minimo = !empty($totalesPorProveedor) ? min($totalesPorProveedor) : null;

        $proveedorMasBaratoId = null;

        foreach ($piso->items as $item) {
            foreach ($item->cotizaciones as $cotizacion) {
                $proveedor = $cotizacion->proveedor;
                $subtotal = $cotizacion->precio_unitario;

                // Si el total acumulado del proveedor coincide con el mínimo
                if (isset($totalesPorProveedor[$proveedor->nombre]) && $totalesPorProveedor[$proveedor->nombre] == $minimo) {
                    $proveedorMasBaratoId = $proveedor->id;
                    break 2; // salimos de ambos foreach (ya encontramos el proveedor)
                }
            }
        }

        $proveedores = Proveedor::all();

        // Armar el detalle por ítem con proveedor más barato
        $detallePorItem = $piso->items->map(function ($item) use ($proveedores) {
            $precios = [];
            $precioUnitario = [];
            $min = null;
            $proveedorMasBarato = null;

            foreach ($proveedores as $proveedor) {
                $cotizacion = $item->cotizaciones->firstWhere('proveedor_id', $proveedor->id);
                $precio = $cotizacion ? $cotizacion->precio_unitario : null;
                $precios[$proveedor->id] = $precio;

                // Calcular precio unitario si hay cantidad
                $precioUnitario[$proveedor->id] = ($precio !== null && $item->cantidad > 0)
                    ? $precio / $item->cantidad
                    : null;

                // Encontrar proveedor más barato
                if ($precio !== null && ($min === null || $precio < $min)) {
                    $min = $precio;
                    $proveedorMasBarato = $proveedor->nombre;
                }
            }

            return [
                'tipologia' => $item->tipologia->descripcion,
                'cantidad' => $item->cantidad,
                'ancho' => $item->ancho,
                'alto' => $item->alto,
                'peso' => $item->peso,
                'perimetro' => ($item->ancho + $item->alto) * 2,
                'superficie' => $item->ancho * $item->alto,
                'precios' => $precios,
                'precio_unitario' => $precioUnitario,
                'proveedor_mas_barato' => $proveedorMasBarato,
            ];
        });

        // Obtener el proveedor más barato 
        $seleccionSugerida = [];
        foreach ($piso->items as $item) {
            $mejor = $item->cotizaciones->sortBy('precio_unitario')->first();
            if ($mejor) {
                $seleccionSugerida[$item->id] = $mejor->proveedor_id;
            }
        }

        $yaAdjudicado = Compra::where('piso_id', $piso->id)->exists();

        $adjudicaciones = CompraDetalle::with('proveedor')
            ->whereHas('compra', fn($q) => $q->where('piso_id', $piso->id))
            ->get()
            ->keyBy('item_id'); // para acceder fácil por item_id
        
        return view('admin.pisos.estadisticas', compact('piso', 'totalesPorProveedor', 'minimo', 'proveedorMasBaratoId', 'proveedores', 'detallePorItem', 'seleccionSugerida', 'yaAdjudicado', 'adjudicaciones'));
    }
}
