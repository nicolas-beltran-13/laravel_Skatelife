<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_idusuario');
            $table->foreign('fk_idusuario')->references('pk_idusuario')->on('usuarios')->onDelete('cascade');
            $table->string('tipodeusuario');
            $table->date('cli_fecharegistro');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('clientes');
    }
};