@extends('layouts.app')

@section('title', 'Empleado')

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title">Zona de empleado</h3>
        <p>Has iniciado sesión como empleado. Aquí tienes una vista de solo lectura de los productos.</p>
        <a href="{{ route('productos.index') }}" class="btn btn-primary">Ver productos</a>
    </div>
</div>
@endsection
