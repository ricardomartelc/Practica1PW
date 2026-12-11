<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ClientesSeeder::class,
            ProductoresSeeder::class,
            ProductosSeeder::class,
            VendedoresSeeder::class,
            TiendaVendedoresSeeder::class, // Práctica 5: productos que vende cada puesto (con precio y stock)
            SensoresSeeder::class,
            PedidosSeeder::class,
            DetallesSeeder::class,
            MensajesSeeder::class, // Práctica 6: mensajes de los muros
        ]);
    }
}