<?php

namespace App\Http\Controllers;

use App\Models\Cuenta;
use Illuminate\Http\Request;

class CuentaController extends Controller
{
    
    public function index()
    {
        $cuenta = Cuenta::all();
        return view('cuentas.index', compact('cuenta'));
    }

    public function create()
    {
        $cuenta = Cuenta::all(['id', 'nombre']);
        return view('cuentas.create', compact('cuenta'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:400',
            'saldo' => 'required|numeric',
            'moneda' => 'required|string|max:5',
        ]);
        Cuenta::create($request->all());
        return redirect()->route('cuenta.index')
            ->with('success', 'Cuenta creada exitosamente.');
    }

    public function edit(string $id)
    {
        $cuenta = Cuenta::find($id);
        return view('cuentas.edit', compact('cuenta'));
    }

    public function update(Request $request, string $id)
    {
        $cuenta = Cuenta::find($id);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:400',
            'saldo' => 'required|numeric',
            'moneda' => 'required|string|max:5',
        ]);
        $cuenta->update($request->all());
        return redirect()->route('cuenta.index')
            ->with('success', 'Cuenta actualizada exitosamente.');
    }

    public function destroy(string $id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete();
        return redirect()->route('cuenta.index')
            ->with('success', 'Cuenta eliminada exitosamente.');
    }
}
