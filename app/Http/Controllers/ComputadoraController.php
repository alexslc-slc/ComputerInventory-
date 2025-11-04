<?php

namespace App\Http\Controllers;

use App\Models\Computadora;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ComputadoraController extends Controller
{
    /**
     * Mostrar listado de computadoras
     */
    public function index()
    {
        $computadoras = Computadora::with('proveedor')->paginate(10);
        return view('computadoras.index', compact('computadoras'));
    }

    /**
     * Buscar computadoras
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $computadoras = Computadora::with('proveedor')
            ->where('modelo', 'LIKE', "%{$query}%")
            ->orWhere('procesador', 'LIKE', "%{$query}%")
            ->orWhere('ram', 'LIKE', "%{$query}%")
            ->orWhereHas('proveedor', function ($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%");
            })
            ->paginate(10);

        return view('computadoras.index', compact('computadoras', 'query'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $proveedores = Proveedor::all();
        return view('computadoras.create', compact('proveedores'));
    }

    /**
     * Guardar nueva computadora
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:255',
            'procesador' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'proveedor_id' => 'required|exists:proveedores,id',
        ]);

        Computadora::create($validated);

        return redirect()->route('computadoras.index')
            ->with('success', 'Computadora creada exitosamente');
    }

    /**
     * Mostrar una computadora específica
     */
    public function show(Computadora $computadora)
    {
        $computadora->load('proveedor');
        return view('computadoras.show', compact('computadora'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Computadora $computadora)
    {
        $proveedores = Proveedor::all();
        return view('computadoras.edit', compact('computadora', 'proveedores'));
    }

    /**
     * Actualizar computadora
     */
    public function update(Request $request, Computadora $computadora)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:255',
            'procesador' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'proveedor_id' => 'required|exists:proveedores,id',
        ]);

        $computadora->update($validated);

        return redirect()->route('computadoras.index')
            ->with('success', 'Computadora actualizada exitosamente');
    }

    /**
     * Eliminar computadora
     */
    public function destroy(Computadora $computadora)
    {
        $computadora->delete();

        return redirect()->route('computadoras.index')
            ->with('deleted', 'Computadora eliminada exitosamente');
    }
}
