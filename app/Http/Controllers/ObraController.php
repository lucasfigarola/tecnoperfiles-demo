<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use Illuminate\Http\Request;

class ObraController extends Controller
{
    public function index()
    {
        $obras = Obra::withCount('pisos')->get(); // incluye count de pisos
        return view('admin.obras.index', compact('obras'));
    }

    public function create()
    {
        return view('admin.obras.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $obra = Obra::create([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('admin.pisos.create', $obra)
            ->with('success', 'Obra creada. Ahora creá el primer piso.');
    }

    public function show(Obra $obra)
    {
        $obra->load('pisos');
        return view('admin.obras.show', compact('obra'));
    }

    public function verPisos(Obra $obra)
    {
        // Cargar pisos con sus ítems y tipologías relacionadas
        $obra->load('pisos.items.tipologia');

        return view('admin.obras.pisos', compact('obra'));
    }
}
