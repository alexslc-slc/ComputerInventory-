<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;
use App\Models\Computadora;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Crear proveedores de ejemplo
        $proveedor1 = Proveedor::create([
            'nombre' => 'Tech Solutions SAC',
            'contacto' => '+51 987654321',
        ]);

        $proveedor2 = Proveedor::create([
            'nombre' => 'Distribuidora Digital',
            'contacto' => 'ventas@digidigital.com',
        ]);

        $proveedor3 = Proveedor::create([
            'nombre' => 'CompuMundo',
            'contacto' => '+51 912345678',
        ]);

        // Crear computadoras de ejemplo
        Computadora::create([
            'modelo' => 'Dell Inspiron 15',
            'procesador' => 'Intel Core i5-1135G7',
            'ram' => '8GB DDR4',
            'precio' => 1899.99,
            'proveedor_id' => $proveedor1->id,
        ]);

        Computadora::create([
            'modelo' => 'HP Pavilion 14',
            'procesador' => 'AMD Ryzen 5 5500U',
            'ram' => '16GB DDR4',
            'precio' => 2199.99,
            'proveedor_id' => $proveedor1->id,
        ]);

        Computadora::create([
            'modelo' => 'Lenovo ThinkPad E15',
            'procesador' => 'Intel Core i7-1165G7',
            'ram' => '16GB DDR4',
            'precio' => 2899.99,
            'proveedor_id' => $proveedor2->id,
        ]);

        Computadora::create([
            'modelo' => 'ASUS VivoBook 15',
            'procesador' => 'Intel Core i3-1115G4',
            'ram' => '8GB DDR4',
            'precio' => 1599.99,
            'proveedor_id' => $proveedor2->id,
        ]);

        Computadora::create([
            'modelo' => 'Acer Aspire 5',
            'procesador' => 'AMD Ryzen 7 5700U',
            'ram' => '16GB DDR4',
            'precio' => 2499.99,
            'proveedor_id' => $proveedor3->id,
        ]);

        Computadora::create([
            'modelo' => 'MSI Modern 14',
            'procesador' => 'Intel Core i5-1235U',
            'ram' => '8GB DDR4',
            'precio' => 2099.99,
            'proveedor_id' => $proveedor3->id,
        ]);
    }
}