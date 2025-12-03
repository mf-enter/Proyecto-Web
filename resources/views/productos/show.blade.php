@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title">{{ $producto->nombre }}</h3>
        <p><strong>Categoria:</strong> {{ $producto->categoria }}</p>
        <p><strong>Descripcion:</strong> {{ $producto->descripcion }}</p>
        <p><strong>Precio:</strong> {{ number_format($producto->precio, 2) }}</p>
        <p><strong>Stock:</strong> {{ $producto->stock }}</p>
        <a href="{{ route('productos.index') }}" class="btn btn-link">Volver</a>
    </div>
</div>
@endsection
