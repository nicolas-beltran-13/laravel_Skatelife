<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'client.nombre' => 'required|string|max:255',
            'client.email' => 'required|email|max:255',
            'shipping.direccion' => 'required|string|max:255',
            'shipping.ciudad' => 'required|string|max:255',
            'shipping.postal' => 'required|string|max:20',
            'shipping.notas' => 'nullable|string',
            'shipping.costo_envio' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.qty' => 'required|integer',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'client_name' => $data['client']['nombre'],
                'client_email' => $data['client']['email'],
                'shipping_address' => $data['shipping']['direccion'],
                'shipping_city' => $data['shipping']['ciudad'],
                'shipping_postal_code' => $data['shipping']['postal'],
                'additional_notes' => $data['shipping']['notas'] ?? null,
                'shipping_cost' => $data['shipping']['costo_envio'],
                'total_payment' => array_reduce($data['items'], function ($carry, $item) {
                    return $carry + ($item['price'] * $item['qty']);
                }, 0) + $data['shipping']['costo_envio'],
            ]);

            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el pedido: ' . $e->getMessage(),
            ], 500);
        }
    }
}
