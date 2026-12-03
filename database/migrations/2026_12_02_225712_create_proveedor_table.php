<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedor', function (Blueprint $table) {
            $table->string('no_documento', 20)->primary();
            $table->integer('cod_tipo_documento');
            $table->string('nombre', 20);
            $table->string('apellido', 20);
            $table->string('nombre_comercial', 20);
            $table->string('direccion', 20)->nullable();
            $table->integer('cod_ciudad');
            $table->string('telefono', 15)->nullable();

            $table->foreign('cod_tipo_documento')->references('id_tipo_documento')->on('tipo_de_documento');
            $table->foreign('cod_ciudad')->references('codigo_ciudad')->on('ciudad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedor');
    }
};
