<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    // Permitimos la asignación masiva de campos
    protected $fillable = ['nombre'];

    /**
     * Relación: Una categoría tiene muchos artículos
     */
    public function articulos(): HasMany
    {
        return $this->hasMany(Articulo::class, 'categoria_id');
    }
}