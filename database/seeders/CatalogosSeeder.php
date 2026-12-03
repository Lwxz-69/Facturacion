<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipo_de_documento')->insert([
            ['id_tipo_documento' => 1, 'descripcion' => 'DNI'],
            ['id_tipo_documento' => 2, 'descripcion' => 'RUC'],
            ['id_tipo_documento' => 3, 'descripcion' => 'CE'],
        ]);

        DB::table('ciudad')->insert([
            ['codigo_ciudad' => 1, 'nombre_ciudad' => 'Arequipa'],
            ['codigo_ciudad' => 2, 'nombre_ciudad' => 'Lima'],
            ['codigo_ciudad' => 3, 'nombre_ciudad' => 'Cusco'],
            ['codigo_ciudad' => 4, 'nombre_ciudad' => 'Tacna'],
        ]);

        DB::table('forma_de_pago')->insert([
            ['id_formapago' => 1, 'descripcion_formapago' => 'Efectivo'],
            ['id_formapago' => 2, 'descripcion_formapago' => 'Tarjeta'],
            ['id_formapago' => 3, 'descripcion_formapago' => 'Transferencia'],
        ]);

        DB::table('tipo_articulo')->insert([
            ['id_tipoarticulo' => 1, 'descripcion_articulo' => 'Herramientas'],
            ['id_tipoarticulo' => 2, 'descripcion_articulo' => 'Electrónica'],
            ['id_tipoarticulo' => 3, 'descripcion_articulo' => 'Hogar'],
        ]);
    }
}
