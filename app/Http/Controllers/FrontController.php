<?php

namespace App\Http\Controllers;

use App\Models\Articulo; // 👈 Importamos tu modelo real de Artículos
use Illuminate\Http\Request;

class FrontController extends Controller
{
    /**
     * Muestra el listado con paginación y filtros reales
     */
    public function index(Request $request)
    {
        // Inicializamos la consulta sobre los Artículos sembrados
        $query = Articulo::query();

        // Si el usuario ingresó un término en la barra de búsqueda, filtramos por nombre
        if ($request->has('buscar') && $request->buscar != '') {
            $query->where('nombre', 'LIKE', '%' . $request->buscar . '%');
        }

        // Paginamos de a 5 registros y mantenemos los filtros en los enlaces de las páginas
        $mascotas = $query->latest()->paginate(5)->appends($request->query());

        // Enviamos los datos dinámicos directos a la vista index
        return view('pets.index', compact('mascotas'));
    }

    /**
     * Muestra el formulario para registrar una nueva mascota
     */
    public function create()
    {
        return view('pets.create');
    }
}