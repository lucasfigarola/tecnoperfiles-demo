<?php

namespace App\Http\Controllers;

use App\Models\Tipologia;
use Illuminate\Http\Request;

class TipologiaController extends Controller
{
    public function index()
    {
        $tipologias = Tipologia::all();
        return view('admin.tipologias.index', compact('tipologias'));
    }

    public function create()
    {
        return view('admin.tipologias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:255',
            'tipo_vidrio' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'peso_m2' => 'required|numeric|min:0|max:1000',
        ]);

        Tipologia::create($request->all());

        return redirect()->route('admin.tipologias.index')->with('success', 'Tipología creada correctamente.');
    }

    public function edit(Tipologia $tipologia)
    {
        return view('admin.tipologias.edit', compact('tipologia'));
    }

    public function update(Request $request, Tipologia $tipologia)
    {
        $request->validate([
            'codigo' => 'required|string|max:255',
            'tipo_vidrio' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'peso_m2' => 'required|numeric|min:0|max:1000',
        ]);

        $tipologia->update($request->only(['codigo', 'tipo_vidrio', 'descripcion', 'peso_m2']));

        return redirect()->route('admin.tipologias.index')->with('success', 'Tipología actualizada correctamente.');
    }
}
