<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Articulo;
use App\Models\Cliente;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Creamos categorías fijas primero
        $categorias = ['Alimentos', 'Accesorios', 'Higiene', 'Juguetes'];
        foreach ($categorias as $cat) {
            Categoria::create(['nombre' => $cat]);
        }

        // 2. Generamos 50 artículos de prueba
        Articulo::factory(50)->create();

        // 3. Generamos los clientes de prueba
        Cliente::create([
            'nombre' => 'Juan Pérez',
            'email' => 'juan@gmail.com',
            'telefono' => '3704112233'
        ]);
        
        Cliente::create([
            'nombre' => 'María Gomez',
            'email' => 'maria@gmail.com',
            'telefono' => '3704998877'
        ]);
    }
}