<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    // 1. Listar todos los artículos con su categoría asociada (GET)
    public function index()
    {
        // Usamos with('categoria') para traer el nombre de la categoría también
        return response()->json(Articulo::with('categoria')->get(), 200);
    }

    // 2. Guardar un nuevo artículo (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $articulo = Articulo::create($request->all());

        return response()->json($articulo, 201);
    }
}