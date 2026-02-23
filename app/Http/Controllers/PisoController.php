<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Piso;
use App\Models\Item;
use App\Models\Tipologia;
use App\Models\Proveedor;
use App\Models\Cotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PisoController extends Controller
{
    public function index()
    {
        $pisos = Piso::with('obra')->get();
        return view('admin.pisos.index', compact('pisos'));
    }

    public function create(Obra $obra)
    {
        $tipologias = Tipologia::all();
        $proveedores = Proveedor::all();

        return view('admin.pisos.create', compact('obra', 'tipologias', 'proveedores'));
    }

    public function store(Request $request, Obra $obra)
    {
        $request->validate([
            'numero' => 'required|integer|min:0',
            'items' => 'required|array',
            'items.*.tipologia_id' => 'required|exists:tipologias,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.ancho' => 'required|numeric|min:0',
            'items.*.alto' => 'required|numeric|min:0',
            'items.*.peso' => 'nullable|numeric|min:0',
            'items.*.precios' => 'required|array',
        ]);

        $piso = DB::transaction(function () use ($request, $obra) {
            $piso = Piso::create([
                'obra_id' => $obra->id,
                'numero' => $request->numero,
            ]);

            foreach ($request->items as $itemData) {
                $item = Item::create([
                    'piso_id' => $piso->id,
                    'tipologia_id' => $itemData['tipologia_id'],
                    'cantidad' => $itemData['cantidad'],
                    'ancho' => $itemData['ancho'],
                    'alto' => $itemData['alto'],
                    'peso' => $itemData['peso'] ?? null,
                ]);

                foreach ($itemData['precios'] as $proveedor_id => $precio) {
                    if ($precio !== null && $precio !== '') {
                        Cotizacion::create([
                            'item_id' => $item->id,
                            'proveedor_id' => $proveedor_id,
                            'precio_unitario' => $precio,
                        ]);
                    }
                }
            }

            return $piso;
        });

        return redirect()->route('admin.pisos.estadisticas', $piso)
            ->with('success', 'Piso creado correctamente');
    }

    public function edit(Piso $piso)
    {
        $yaAdjudicado = $piso->compra()->exists();
        if ($yaAdjudicado) {
            return redirect()->route('admin.pisos.estadisticas', $piso)
                ->with('error', 'Este piso ya fue adjudicado y no puede ser editado.');
        }

        $piso->load('items.cotizaciones');
        $tipologias = Tipologia::all();
        $proveedores = Proveedor::all();

        return view('admin.pisos.edit', compact('piso', 'tipologias', 'proveedores'));
    }

    public function update(Request $request, Piso $piso)
    {
        if ($piso->compra()->exists()) {
            return redirect()->route('admin.pisos.estadisticas', $piso)
                ->with('error', 'Este piso ya fue adjudicado y no puede ser modificado.');
        }

        $request->validate([
            'numero' => 'required|integer|min:0',
            'items' => 'required|array',
            'items.*.tipologia_id' => 'required|exists:tipologias,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.ancho' => 'required|numeric|min:0',
            'items.*.alto' => 'required|numeric|min:0',
            'items.*.peso' => 'nullable|numeric|min:0',
            'items.*.precios' => 'required|array',
        ]);

        DB::transaction(function () use ($request, $piso) {
            $piso->update(['numero' => $request->numero]);

            foreach ($piso->items as $oldItem) {
                $oldItem->cotizaciones()->delete();
                $oldItem->delete();
            }

            foreach ($request->items as $itemData) {
                $item = Item::create([
                    'piso_id' => $piso->id,
                    'tipologia_id' => $itemData['tipologia_id'],
                    'cantidad' => $itemData['cantidad'],
                    'ancho' => $itemData['ancho'],
                    'alto' => $itemData['alto'],
                    'peso' => $itemData['peso'] ?? null,
                ]);

                foreach ($itemData['precios'] as $proveedor_id => $precio) {
                    if ($precio !== null && $precio !== '') {
                        Cotizacion::create([
                            'item_id' => $item->id,
                            'proveedor_id' => $proveedor_id,
                            'precio_unitario' => $precio,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.pisos.estadisticas', $piso)->with('success', 'Piso actualizado correctamente.');
    }
}
