<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura', function (Blueprint $table) {
            $table->string('num_factura', 20)->primary();
            $table->string('cod_cliente', 15);
            $table->string('nombre_empleado', 30);
            $table->string('fecha_facturacion', 15);
            $table->integer('cod_formapago');
            $table->decimal('total_factura', 10, 0)->nullable();
            $table->decimal('iva', 10, 0)->nullable();

            $table->foreign('cod_cliente')->references('documento')->on('cliente');
            $table->foreign('cod_formapago')->references('id_formapago')->on('forma_de_pago');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factura');
    }
};
