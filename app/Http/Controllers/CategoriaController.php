<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    /**
     * Mostrar el formulario para crear una nueva categoría.
     */
    public function create()
    {
        $categorias = DB::table('categorias')->get();
        return view('admin.categorias.create', compact('categorias'));
    }

    /**
     * Almacenar una nueva categoría en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'NombreCategoria' => 'required|string|max:255',
            'talla' => 'required|string|max:4',
            'colores' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
        ]);

        $categoria = new Categoria();
        $categoria->NombreCategoria = $validated['NombreCategoria'];
        $categoria->talla = $validated['talla'];
        $categoria->colores = $validated['colores'];
        $categoria->modelo = $validated['modelo'];
        $categoria->save();

        return redirect()->route('admin.categoria.create')->with('success', 'Categoría registrada con éxito.');
    }
}
