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
            <label for="fk_idadministrador">Administrador:</label>
            <select class="form-control" id="fk_idadministrador" name="fk_idadministrador" required>
                <option value="">Seleccione un administrador</option>
                @foreach($administradores as $admin)
                    <option value="{{ $admin->pk_idadministrador }}" {{ old('fk_idadministrador') == $admin->pk_idadministrador ? 'selected' : '' }}>
                        {{ $admin->nombre_completo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="fk_idproducto">Producto:</label>
            <select class="form-control" id="fk_idproducto" name="fk_idproducto" required>
                <option value="">Seleccione un producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->pk_idproducto }}" {{ old('fk_idproducto') == $producto->pk_idproducto ? 'selected' : '' }}>
                        {{ $producto->nombreproducto }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tipoMovimiento">Tipo de movimiento:</label>
            <select class="form-control" id="tipoMovimiento" name="tipoMovimiento" required>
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
    </form>
</div>
@endsection
