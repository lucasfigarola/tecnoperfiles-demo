<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Piso;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $obrasCount = Obra::count();
        $pisosCount = Piso::count();
        $proveedoresCount = Proveedor::count();
        $itemsPorProveedor = Proveedor::withCount('cotizaciones')->get()->pluck('cotizaciones_count', 'nombre');
        $itemsPorProveedor = $itemsPorProveedor->toArray();
        
        //$pisosPorObra = Obra::withCount('pisos')->get()->pluck('pisos_count', 'nombre');
        $pisosPorObra = Piso::with('obra')
            ->get()
            ->groupBy('obra.nombre')
            ->map(fn($items) => $items->count())
            ->toArray();

        return view('admin.dashboard', compact(
            'obrasCount',
            'pisosCount',
            'proveedoresCount',
            'pisosPorObra',
            'itemsPorProveedor'
        ));
    }
}
