<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehiculos = Vehiculo::all();
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehiculos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|max:10|unique:vehiculos',
            'marca' => 'required|max:50',
            'modelo' => 'required|max:50',
            'fabricacion' => 'required|digits:4|integer',

            'nombre_cliente' => 'required|max:100',
            'apellidos_cliente' => 'required|max:100',
            'documento' => 'required|digits:8|numeric',

            'correo' => 'required|email|max:100',
            'telefono' => 'required|digits:9|numeric',
        ]);

        Vehiculo::create($request->all());

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo creado correctamente');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $request->validate([
            'placa' => 'required|max:10|unique:vehiculos,placa,' . $id,
            'marca' => 'required|max:50',
            'modelo' => 'required|max:50',
            'fabricacion' => 'required|digits:4|integer',

            'nombre_cliente' => 'required|max:100',
            'apellidos_cliente' => 'required|max:100',
            'documento' => 'required|digits:8|numeric',

            'correo' => 'required|email|max:100',
            'telefono' => 'required|digits:9|numeric',
        ]);

        $vehiculo->update($request->all());

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->delete();

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo eliminado correctamente');
    }
}
