<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Espacio;

class EspaciosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $espacios = Espacio::orderBy('nombre')->paginate(10);
        return view('espacio.index', compact('espacios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('espacio.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'tipo' => ['required','string','max:255'],
            'capacidad' => ['required','integer','min:1'],
            'ubicacion' => ['required','string','max:255'],
        ]);

        Espacio::create($data);

        return redirect()->route('espacios.index')->with('ok','Espacio creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Espacio $espacio)
    {
        return view('espacio.show', compact('espacio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Espacio $espacio)
    {
        return view('espacio.edit', compact('espacio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Espacio $espacio)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'tipo' => ['required','string','max:255'],
            'capacidad' => ['required','integer','min:1'],
            'ubicacion' => ['required','string','max:255'],
        ]);

        $espacio->update($data);

        return redirect()->route('espacios.index')->with('ok','Espacio actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Espacio $espacio)
    {
        $espacio->delete();
        return redirect()->route('espacios.index')->with('ok','Espacio eliminado.');
    }
}
