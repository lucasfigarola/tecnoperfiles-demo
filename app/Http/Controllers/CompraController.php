<?php

namespace App\Http\Controllers;

use App\Models\Piso;
use App\Models\Item;
use App\Models\Compra;
use App\Models\Cotizacion;
use App\Models\CompraDetalle;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    public function store(Request $request, Piso $piso)
    {
        if (Compra::where('piso_id', $piso->id)->exists()) {
            return redirect()->route('admin.obras.index', $piso)->with('error', 'Este piso ya fue adjudicado. No se puede volver a adjudicar.');
        }

        $data = $request->input('items'); // array item_id => proveedor_id

        if (!$data || !is_array($data)) {
            return back()->with('error', 'Debes seleccionar un proveedor para cada ítem.');
        }

        $compra = Compra::create([
            'piso_id' => $piso->id,
            'fecha' => now(),
            'total' => 0,
        ]);

        $total = 0;

        foreach ($data as $itemId => $proveedorId) {
            $cotizacion = Cotizacion::where('item_id', $itemId)
                                    ->where('proveedor_id', $proveedorId)
                                    ->first();

            if ($cotizacion) {
                CompraDetalle::create([
                    'compra_id' => $compra->id,
                    'item_id' => $itemId,
                    'proveedor_id' => $proveedorId,
                    'precio_final' => $cotizacion->precio_unitario,
                ]);

                //$item = Item::find($itemId);
                $total += $cotizacion->precio_unitario;
            }
        }

        $compra->update(['total' => $total]);

        return redirect()->route('admin.obras.index', $piso)->with('success', 'Adjudicación realizada correctamente.');
    }

    public function historial()
    {
        $compras = Compra::with('piso.obra', 'detalles.proveedor')->orderByDesc('fecha')->get();

        return view('admin.compras.historial', compact('compras'));
    }
}
