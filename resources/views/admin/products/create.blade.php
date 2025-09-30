@extends('layouts.auth')

@section('title', 'Registrar Producto | Admin')

@section('content')
<div class="container">
    <h2>Registrar nuevo producto</h2>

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

    <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="form-group">
            <label for="nombreproducto">Nombre:</label>
            <input type="text" class="form-control bg-dark text-white" id="nombreproducto" name="nombreproducto" value="{{ old('nombreproducto') }}" required>
        </div>

        <div class="form-group">
            <label for="precio">Precio:</label>
            <input type="number" class="form-control bg-dark text-white" id="precio" name="precio" value="{{ old('precio') }}" required>
        </div>

        <div class="form-group">
            <label for="imagen">Imagen (URL o ruta):</label>
            <input type="text" class="form-control bg-dark text-white" id="imagen" name="imagen" value="{{ old('imagen') }}" required>
        </div>

        <div class="form-group">
            <label for="cantidad">Cantidad:</label>
            <input type="number" class="form-control bg-dark text-white" id="cantidad" name="cantidad" value="{{ old('cantidad') }}" required>
        </div>

        <div class="form-group">
            <label for="informacion">Información breve:</label>
            <input type="text" class="form-control bg-dark text-white" id="informacion" name="informacion" value="{{ old('informacion') }}" required>
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoría:</label>
            <select class="form-control bg-dark text-white" id="categoria_id" name="categoria_id" required>
                <option value="">Seleccione una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->NombreCategoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar</button>
        <button type="button" class="btn btn-primary mt-3 ms-2" onclick="window.location='{{ route('admin.dashboard') }}'">Volver</button>
    </form>
</div>
@endsection
