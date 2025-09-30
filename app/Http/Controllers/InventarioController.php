<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    /**
     * Mostrar el formulario para crear un nuevo movimiento de inventario.
     */
    public function create()
    {
        $administradores = DB::table('administradores as a')
            ->join('usuarios as u', 'a.usuario_id', '=', 'u.pk_idusuario')
            ->select('a.id', DB::raw("CONCAT(u.nombre, ' ', u.apellidos) as nombre_completo"))
            ->get();

        $productos = DB::table('productos')->get();

        return view('admin.inventario.create', compact('administradores', 'productos'));
    }

    /**
     * Almacenar un nuevo movimiento de inventario en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fk_idadministrador' => 'required|exists:administradores,pk_idadministrador',
            'fk_idproducto' => 'required|exists:tbl_producto,pk_idproducto',
            'tipoMovimiento' => 'required|in:Entrada,Salida',
            'fechaMovimiento' => 'required|date',
            'numeroFactura' => 'required|string|max:255',
            'proveedor' => 'required|string|max:255',
        ]);

        $inventario = new Inventario();
        $inventario->fk_idadministrador = $validated['fk_idadministrador'];
        $inventario->fk_idproducto = $validated['fk_idproducto'];
        $inventario->tipoMovimiento = $validated['tipoMovimiento'];
        $inventario->fechaMovimiento = $validated['fechaMovimiento'];
        $inventario->numeroFactura = $validated['numeroFactura'];
        $inventario->proveedor = $validated['proveedor'];
        $inventario->save();

        return redirect()->route('admin.inventario.create')->with('success', 'Movimiento de inventario registrado con éxito.');
    }
}
