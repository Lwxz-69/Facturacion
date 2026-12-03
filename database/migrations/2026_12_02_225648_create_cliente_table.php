<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente', function (Blueprint $table) {
            $table->string('documento', 15)->primary();
            $table->integer('cod_tipo_documento');
            $table->string('nombres', 30);
            $table->string('apellidos', 30);
            $table->string('direccion', 20)->nullable();
            $table->integer('cod_ciudad');
            $table->string('telefono', 20)->nullable();

            $table->foreign('cod_tipo_documento')->references('id_tipo_documento')->on('tipo_de_documento');
            $table->foreign('cod_ciudad')->references('codigo_ciudad')->on('ciudad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente');
    }
};
