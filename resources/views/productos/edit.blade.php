@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title">Editar Producto</h3>
        <form method="POST" action="{{ route('productos.update', $producto) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="form-control" required />
            </div>
            <!-- No usar 'categoria' porque la tabla tiene 'descripcion' -->
            <div class="mb-3">
                <label class="form-label">Descripcion</label>
                <input type="text" name="descripcion" value="{{ old('descripcion', $producto->descripcion) }}" class="form-control" />
            </div>
            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" class="form-control" required />
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-link">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
