<?php

namespace Database\Factories;

use App\Models\Articulo;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticuloFactory extends Factory
{
    protected $model = Articulo::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Alimento Premium Perros 3kg', 
                'Collar Anti-pulgas', 
                'Shampoo para Mascotas', 
                'Rascador de Gatos', 
                'Piedras Sanitarias 4kg', 
                'Juguete Pelota de Goma'
            ]),
            'descripcion' => fake()->sentence(5), // Genera una descripción de 5 palabras
            'precio' => fake()->randomFloat(2, 500, 15000), // Precios entre 500 y 15000
            'categoria_id' => Categoria::pluck('id')->random(), // Toma un ID de categoría existente de forma aleatoria
        ];
    }
}