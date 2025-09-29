<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->bigIncrements('pk_idusuario');
            $table->integer('numIde', 10);
            $table->string('nombre');
            $table->string('apellidos');
            $table->date('fechaNacimiento');
            $table->integer('edad');
            $table->string('direccion', 25);
            $table->string('telefono', 11);
            $table->string('correo');
            $table->string('contrasena', 40);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuarios');
    }
};
