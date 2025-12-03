@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Productos</h2>
    @if(auth()->user() && auth()->user()->isAdmin())
        <a href="{{ route('productos.create') }}" class="btn btn-primary">Crear Producto</a>
    @endif
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id_producto }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td>{{ number_format($producto->precio, 2) }}</td>
                        <td>{{ $producto->stock }}</td>
                <td>
                    <a href="{{ route('productos.show', $producto) }}" class="btn btn-sm btn-info">Ver</a>
                    @if(auth()->user() && auth()->user()->isAdmin())
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $productos->links() }}
@endsection
