<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FerreteriaSeeder extends Seeder
{
    public function run(): void
    {
        // Catálogos nuevos (solo se agregan si no existen)
        $tiposArticulo = [
            4 => 'Herramientas eléctricas', 5 => 'Pinturas', 6 => 'Plomería',
            7 => 'Electricidad', 8 => 'Construcción', 9 => 'Tornillería',
        ];
        foreach ($tiposArticulo as $id => $d) {
            DB::table('tipo_articulo')->updateOrInsert(['id_tipoarticulo' => $id], ['descripcion_articulo' => $d]);
        }
        DB::table('tipo_articulo')->where('id_tipoarticulo', 1)->update(['descripcion_articulo' => 'Herramientas manuales']);

        DB::table('forma_de_pago')->updateOrInsert(['id_formapago' => 4], ['descripcion_formapago' => 'Yape/Plin']);

        // Proveedores
        $prov = [
            ['20100000011', 2, 'Luis', 'Quispe', 'Aceros Sur', 'Av. Industrial 120', 1, '054111111'],
            ['20100000022', 2, 'Marta', 'Flores', 'Pinturas Tekno', 'Calle Lima 345', 1, '054222222'],
            ['20100000033', 2, 'Raul', 'Mamani', 'Electro Andina', 'Av. Parra 560', 1, '054333333'],
        ];
        foreach ($prov as $p) {
            DB::table('proveedor')->updateOrInsert(['no_documento' => $p[0]], [
                'cod_tipo_documento' => $p[1], 'nombre' => $p[2], 'apellido' => $p[3],
                'nombre_comercial' => $p[4], 'direccion' => $p[5], 'cod_ciudad' => $p[6], 'telefono' => $p[7],
            ]);
        }

        // Artículos: id, descripción, venta, costo, stock, tipo, proveedor
        $arts = [
            [101, 'Martillo carpintero', 25, 15, 40, 1, '20100000011'],
            [102, 'Alicate universal', 18, 11, 35, 1, '20100000011'],
            [103, 'Cinta metrica 5m', 12, 7, 50, 1, '20100000011'],
            [104, 'Taladro percutor 650W', 189, 140, 12, 4, '20100000033'],
            [105, 'Amoladora 4.5 pulgadas', 165, 120, 10, 4, '20100000033'],
            [106, 'Pintura latex blanco 1gal', 55, 38, 30, 5, '20100000022'],
            [107, 'Brocha 3 pulgadas', 9, 5, 60, 5, '20100000022'],
            [108, 'Tubo PVC 1/2 x 5m', 14, 9, 45, 6, '20100000011'],
            [109, 'Cable electrico 2.5mm x 100m', 120, 90, 15, 7, '20100000033'],
            [110, 'Cemento Sol bolsa 42kg', 29, 24, 80, 8, '20100000011'],
            [111, 'Clavos 2 pulg x kilo', 8, 5, 100, 9, '20100000011'],
            [112, 'Tornillos caja x 100', 10, 6, 70, 9, '20100000011'],
        ];
        foreach ($arts as $a) {
            DB::table('articulo')->updateOrInsert(['id_articulo' => $a[0]], [
                'descripcion' => $a[1], 'precio_venta' => $a[2], 'precio_costo' => $a[3],
                'stock' => $a[4], 'cod_tipo_articulo' => $a[5], 'cod_proveedor' => $a[6],
                'fecha_ingreso' => now()->format('Y-m-d'),
            ]);
        }

        // Clientes
        $cli = [
            ['44556677', 1, 'Carlos', 'Huaman', 'Av. Dolores 210', 1, '954111222'],
            ['11223344', 1, 'Rosa', 'Condori', 'Calle Mercaderes 88', 1, '954333444'],
            ['20555666777', 2, 'Constructora', 'Andes SAC', 'Av. Ejercito 900', 1, '054555666'],
        ];
        foreach ($cli as $c) {
            DB::table('cliente')->updateOrInsert(['documento' => $c[0]], [
                'cod_tipo_documento' => $c[1], 'nombres' => $c[2], 'apellidos' => $c[3],
                'direccion' => $c[4], 'cod_ciudad' => $c[5], 'telefono' => $c[6],
            ]);
        }
    }
}
