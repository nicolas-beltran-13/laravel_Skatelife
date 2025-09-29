<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'pk_idusuario';

    protected $fillable = [
        'numIde',
        'nombre',
        'apellidos',
        'fechaNacimiento',
        'edad',
        'direccion',
        'telefono',
        'correo',
        'contrasena',
        'is_admin',
    ];

    protected $hidden = [
        'contrasena',
    ];
}
