<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    // Temporalmente desactivamos timestamps porque la tabla `productos`
    // en tu base de datos no tiene las columnas `created_at`/`updated_at`.
    // Recomiendo ejecutar la migración para añadir las columnas y luego
    // volver a activar los timestamps (poner a true) si quieres marcas de tiempo.
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
    ];
}
