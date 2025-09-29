<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'pk_idusuario';
    public $timestamps = true;

    protected $fillable = [
        'numIde',
        'nombre',
        'apellidos',
        'fechaNacimiento',
        'edad',
        'direccion',
        'telefono',
        'correo',
        'contrasena'
    ];

    protected $keyType = 'int';
    public $incrementing = true;
}