@extends('layouts.app')

@section('title', 'Pedido y Checkout | SkateLife')

@section('content')
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 order-2 order-lg-1">
            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Productos de tu Pedido</span></h5>
            
            <div class="mb-5">
                <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @if(session()->has('cart') && count(session('cart')) > 0)
                            @php
                                $subtotal = 0;
                            @endphp
                            @foreach(session('cart') as $id => $item)
                                @php
                                    $subtotal += $item['precio'] * $item['cantidad'];
                                @endphp
                                <tr>
                                    <td class="align-middle">{{ $item['nombre'] }}</td>
                                    <td class="align-middle">${{ number_format($item['precio'], 0, ',', '.') }}</td>
                                    <td class="align-middle">{{ $item['cantidad'] }}</td>
                                    <td class="align-middle">${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-danger">Tu carrito está vacío. Por favor, añade productos.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Detalles de Envío</span></h5>
            <div class="bg-light p-30 mb-5">
                <form id="checkout-form">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nombre Completo</label>
                            <input class="form-control" type="text" name="nombre_completo" placeholder="Juan Pérez" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email" placeholder="ejemplo@email.com" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Dirección de Envío</label>
                            <input class="form-control" type="text" name="direccion_envio" placeholder="123 Calle Principal" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Ciudad</label>
                            <input class="form-control" type="text" name="ciudad" placeholder="Bogotá" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Código Postal</label>
                            <input class="form-control" type="text" name="codigo_postal" placeholder="110111" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Notas Adicionales (Opcional)</label>
                            <textarea class="form-control" rows="3" name="notas_adicionales" placeholder="Dejar en portería, etc."></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 order-1 order-lg-2 mb-5 mb-lg-0">
            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Resumen de la Orden</span></h5>
            <div class="bg-light p-30 mb-5">
                @php
                    $subtotal = 0;
                    foreach(session('cart', []) as $item) {
                        $subtotal += $item['precio'] * $item['cantidad'];
                    }
                    $envio = 15000;
                    $total = $subtotal + $envio;
                @endphp
                <div class="border-bottom">
                    <h6 class="mb-3">Total del Carrito</h6>
                    <div class="d-flex justify-content-between mb-3">
                        <h6>Subtotal</h6>
                        <h6>${{ number_format($subtotal, 0, ',', '.') }}</h6>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6 class="font-weight-medium">Envío</h6>
                        <h6 class="font-weight-medium">${{ number_format($envio, 0, ',', '.') }}</h6>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="d-flex justify-content-between mt-2">
                        <h5>Total a Pagar</h5>
                        <h5>${{ number_format($total, 0, ',', '.') }}</h5>
                    </div>
                </div>
                <button type="submit" form="checkout-form" class="btn btn-block btn-primary font-weight-bold my-3 py-3" 
                    @if(!session()->has('cart') || count(session('cart')) == 0) disabled @endif>
                    Confirmar Pedido
                </button>
            </div>
        </div>
    </div>
</div>


@endsection
