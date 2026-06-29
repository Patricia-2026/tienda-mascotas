<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // 1. Listar todas las categorías (GET)
    public function index()
    {
        return response()->json(Categoria::all(), 200);
    }

    // 2. Guardar una nueva categoría (POST)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $categoria = Categoria::create($request->all());

        return response()->json($categoria, 201);
    }
}