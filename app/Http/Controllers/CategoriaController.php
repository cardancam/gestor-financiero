<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;


class CategoriaController extends Controller
{
    
    public function index()
    {
        $categoria = Categoria::all();
        return view('categorias.index', compact('categoria'));
    }

    public function create()
    {
        $categoria = Categoria::all(['id', 'nombre']);
        return view('categorias.create', compact('categoria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:ingreso,gasto',
            'descripcion' => 'nullable|string|max:400',
        ]);
        Categoria::create($request->all());
        return redirect()->route('categoria.index')
            ->with('success', 'Categoria creada exitosamente.');
    }

    
    public function edit(string $id)
    {
        $categoria = Categoria::find($id);
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, string $id)
    {
            $categoria = Categoria::find($id);
            $request->validate([
                'nombre' => 'required|string|max:255',
                'tipo' => 'required|in:ingreso,gasto',
                'descripcion' => 'nullable|string|max:400',
            ]);
            $categoria->update($request->all());
            return redirect()->route('categoria.index')
                ->with('success', 'Categoria actualizada exitosamente.');
    }

    public function destroy(string $id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();
        return redirect()->route('categoria.index')
            ->with('success', 'Categoria eliminada exitosamente.');
    }
}
