<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use App\Models\Cuenta;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaccionController extends Controller
{
   
    public function index()
    {
        $transaccion = Transaccion::all();
        return view('transacciones.index', compact('transaccion'));
    }

    
    public function create()
    {
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        return view('transacciones.create', compact('cuentas', 'categorias'));
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'cuenta_id'    => 'required|exists:cuentas,id',
            'categoria_id' => 'required|exists:categorias,id',
            'monto'        => 'required|numeric|min:0.01',
            'descripcion'  => 'nullable|string|max:1000',
            'fecha'        => 'nullable|date',
        ]);

        $categoria = Categoria::findOrFail($data['categoria_id']);
        $tipo = $categoria->tipo; // 'ingreso' o 'gasto'

        try {
            DB::transaction(function () use ($data, $categoria, $tipo) {
                $cuenta = Cuenta::where('id', $data['cuenta_id'])->lockForUpdate()->firstOrFail();
                $monto = round($data['monto'], 2);

                if ($tipo === 'ingreso') {
                    $cuenta->saldo += $monto;
                } elseif ($tipo === 'gasto') {
                    if ($cuenta->saldo < $monto) {
                        // fuerza rollback lanzando excepción
                        throw new \RuntimeException('Saldo insuficiente para esta transacción.');
                    }
                    $cuenta->saldo -= $monto;
                } else {
                    throw new \RuntimeException('Tipo de categoría inválido.');
                }

                $cuenta->save();

                Transaccion::create([
                    'cuenta_id'    => $data['cuenta_id'],
                    'categoria_id' => $data['categoria_id'],
                    'tipo'         => $tipo,
                    'monto'        => $monto,
                    'descripcion'  => $data['descripcion'] ?? null,
                    'fecha'        => $data['fecha'] ?? Carbon::now()->toDateString(),
                ]);
            });
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('transaccion.index')->with('success', 'Transacción creada y saldo actualizado.');
    }
}
