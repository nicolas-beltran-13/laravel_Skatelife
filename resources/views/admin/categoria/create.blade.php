@extends('layouts.auth')

@section('title', 'Registrar Categoría | Admin')

@section('content')
<div class="container mt-5">
    <h2>Registrar Categoría</h2>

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

    <form method="POST" action="{{ route('admin.categoria.store') }}">
        @csrf

        <div class="form-group">
            <label for="NombreCategoria">Nombre Categoría:</label>
            <input type="text" class="form-control" id="NombreCategoria" name="NombreCategoria" value="{{ old('NombreCategoria') }}" required>
        </div>

        <div class="form-group">
            <label for="talla">Talla:</label>
            <input type="text" class="form-control" id="talla" name="talla" value="{{ old('talla') }}" maxlength="4" required>
        </div>

        <div class="form-group">
            <label for="colores">Colores:</label>
            <input type="text" class="form-control" id="colores" name="colores" value="{{ old('colores') }}" required>
        </div>

        <div class="form-group">
            <label for="modelo">Modelo:</label>
            <input type="text" class="form-control" id="modelo" name="modelo" value="{{ old('modelo') }}" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar</button>
    </form>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Volver al Panel de Administrador</a>
</div>
@endsection
