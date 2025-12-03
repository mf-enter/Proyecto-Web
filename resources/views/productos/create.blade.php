@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title">Crear Producto</h3>
        <form method="POST" action="{{ route('productos.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required />
            </div>
            <!-- No usar 'categoria' porque la tabla tiene 'descripcion' -->
            <div class="mb-3">
                <label class="form-label">Descripcion</label>
                <input type="text" name="descripcion" value="{{ old('descripcion') }}" class="form-control" />
            </div>
            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" value="{{ old('stock',0) }}" class="form-control" required />
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-link">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
