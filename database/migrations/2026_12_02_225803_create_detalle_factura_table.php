<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_factura', function (Blueprint $table) {
            $table->string('cod_factura', 20);
            $table->integer('cod_articulo');
            $table->integer('cantidad');
            $table->decimal('total', 10, 0)->nullable();

            $table->primary(['cod_factura', 'cod_articulo']);
            $table->foreign('cod_factura')->references('num_factura')->on('factura');
            $table->foreign('cod_articulo')->references('id_articulo')->on('articulo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_factura');
    }
};
