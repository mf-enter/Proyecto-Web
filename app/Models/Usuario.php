<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'usuario',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
    ];

    public function isAdmin(): bool
    {
        return isset($this->rol) && $this->rol === 'admin';
    }
}
