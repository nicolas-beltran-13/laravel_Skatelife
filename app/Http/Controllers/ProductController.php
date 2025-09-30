<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Muestra la ficha detallada de un producto.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Simulación de productos (puedes eliminar esto si usas base de datos)
        $products = [
            // ... existing simulated products ...
        ];

        if (!isset($products[$id])) {
            abort(404);
        }

        $product = $products[$id];

        return view('product.detail', compact('product'));
    }

    /**
     * Mostrar el formulario para crear un nuevo producto.
     */
    public function create()
    {
        $categorias = DB::table('categorias')->get();
        return view('admin.products.create', compact('categorias'));
    }

    /**
     * Almacenar un nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombreproducto' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'imagen' => 'required|string|max:255',
            'cantidad' => 'required|integer',
            'informacion' => 'required|string',
            'fk_idcategoria' => 'required|exists:tbl_categoria,pk_idcategoria',
        ]);

        $producto = new Producto();
        $producto->nombreproducto = $validated['nombreproducto'];
        $producto->precio = $validated['precio'];
        $producto->imagen = $validated['imagen'];
        $producto->cantidad = $validated['cantidad'];
        $producto->informacion = $validated['informacion'];
        $producto->fk_idcategoria = $validated['fk_idcategoria'];
        $producto->save();

        return redirect()->route('admin.products.create')->with('success', 'Producto registrado con éxito.');
    }
}
