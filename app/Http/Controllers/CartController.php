<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Producto;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('cart', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $cart = Session::get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['cantidad']++;
        } else {
            $cart[$id] = [
                "nombre" => $producto->nombre,
                "precio" => $producto->precio,
                "cantidad" => 1,
                "imagen" => $producto->imagen
            ];
        }

        Session::put('cart', $cart);
        return redirect()->route('cart')->with('success', 'Producto agregado al carrito');
    }

    public function remove(Request $request, $id)
    {
        $cart = Session::get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }
        return redirect()->route('cart')->with('success', 'Producto eliminado del carrito');
    }

    public function update(Request $request, $id)
    {
        $cart = Session::get('cart', []);
        if(isset($cart[$id])) {
            $cantidad = $request->input('cantidad');
            if($cantidad > 0) {
                $cart[$id]['cantidad'] = $cantidad;
            } else {
                unset($cart[$id]);
            }
            Session::put('cart', $cart);
        }
        return redirect()->route('cart')->with('success', 'Carrito actualizado');
    }
}
