@extends('layouts.app')

@section('title', 'Carrito de Compras - SkateLife')

@section('content')
<div class="container mt-5">
    <h2>Carrito de Compras</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(count($cart) > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $id => $item)
            <tr>
                <td>
                    <img src="{{ asset('img/' . $item['imagen']) }}" alt="{{ $item['nombre'] }}" width="50" height="50">
                    {{ $item['nombre'] }}
                </td>
                <td>${{ number_format($item['precio'], 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('cart.update', $id) }}" method="POST" class="form-inline">
                        @csrf
                        <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="form-control form-control-sm" style="width: 70px;">
                        <button type="submit" class="btn btn-primary btn-sm ml-2">Actualizar</button>
                    </form>
                </td>
                <td>${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <h4>Total: ${{ number_format($total, 0, ',', '.') }}</h4>
    <a href="{{ route('checkout') }}" class="btn btn-success">Proceder al Pago</a>
    @else
    <p>Tu carrito está vacío.</p>
    @endif
</div>
@endsection
