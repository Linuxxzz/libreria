<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller {
    /**
     * Display a listing of the resource.
     */
    // Consultar los libros registrados
    public function index() {
        $libros = Libro::all();
        return view('libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // Mostrar vista para el registro
    public function create() {
        return view('libros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Guardar el libro registrado
    public function store(Request $request) {
        Libro::create([
            'nombre' => $request->nombre,
            'autor' => $request->autor,
            'editorial' => $request->editorial,
            'precio' => $request->precio
        ]);

        return redirect()->route('libros.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Consulta por ID
    public function edit(Libro $libro) {
        // Retornar la vista con la informacion del libro
        return view('libros.edit', compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     */
    // Actualizar la informacion del libro
    public function update(Request $request, Libro $libro) {
        $request->validate([
            'nombre' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'precio' => 'required|numeric'
        ]);

        $libro->update($request->all());

        return redirect()->route('libros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Eliminar un libro
    public function destroy(Libro $libro) {
        $libro->delete();
        return redirect()->route('libros.index')->with('success', 'Libro eliminado correctamente');
    }
}
