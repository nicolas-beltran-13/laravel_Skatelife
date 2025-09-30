@extends('layouts.auth')

@section('title', 'Registrar Movimiento de Inventario | Admin')

@section('content')
<div class="container mt-5">
    <h2>Registrar movimiento de inventario</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.inventario.store') }}">
        @csrf

        <div class="form-group">
            <label for="administrador_id">Administrador:</label>
            <select class="form-control bg-dark text-white" id="administrador_id" name="administrador_id" required>
                <option value="">Seleccione un administrador</option>
                @foreach($administradores as $admin)
                    <option value="{{ $admin->id }}" {{ old('administrador_id') == $admin->id ? 'selected' : '' }}>
                        {{ $admin->nombre_completo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="producto_id">Producto:</label>
            <select class="form-control bg-dark text-white" id="producto_id" name="producto_id" required>
                <option value="">Seleccione un producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                        {{ $producto->nombreproducto }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tipoMovimiento">Tipo de movimiento:</label>
            <select class="form-control bg-dark text-white" id="tipoMovimiento" name="tipoMovimiento" required>
                <option value="Entrada" {{ old('tipoMovimiento') == 'Entrada' ? 'selected' : '' }}>Entrada</option>
                <option value="Salida" {{ old('tipoMovimiento') == 'Salida' ? 'selected' : '' }}>Salida</option>
            </select>
        </div>

        <div class="form-group">
            <label for="fechaMovimiento">Fecha movimiento:</label>
            <input type="date" class="form-control" id="fechaMovimiento" name="fechaMovimiento" value="{{ old('fechaMovimiento') }}" required>
        </div>

        <div class="form-group">
            <label for="numeroFactura">Número de factura:</label>
            <input type="text" class="form-control" id="numeroFactura" name="numeroFactura" value="{{ old('numeroFactura') }}" required>
        </div>

        <div class="form-group">
            <label for="proveedor">Proveedor:</label>
            <input type="text" class="form-control" id="proveedor" name="proveedor" value="{{ old('proveedor') }}" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar</button>
        <button type="button" class="btn btn-primary mt-3 ms-2" onclick="window.location='{{ route('admin.dashboard') }}'">Volver</button>
    </form>
</div>
@endsection
