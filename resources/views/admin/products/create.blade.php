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
            <label for="informacion">Información:</label>
            <textarea class="form-control bg-dark text-white" id="informacion" name="informacion" rows="5" style="resize: vertical;" required>{{ old('informacion') }}</textarea>
        </div>

        <div class="form-group">
            <label for="fk_idcategoria">Categoría:</label>
            <select class="form-control bg-dark text-white" id="fk_idcategoria" name="fk_idcategoria" required>
                <option value="">Seleccione una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->pk_idcategoria }}" {{ old('fk_idcategoria') == $categoria->pk_idcategoria ? 'selected' : '' }}>
                        {{ $categoria->NombreCategoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar</button>
    </form>
</div>
@endsection
