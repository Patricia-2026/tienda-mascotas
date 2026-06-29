<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Articulo extends Model
{
    use HasFactory; 

    // Campos habilitados para asignación masiva
    protected $fillable = ['nombre', 'descripcion', 'precio', 'categoria_id'];

    /**
     * Relación: Un artículo pertenece a una categoría
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}