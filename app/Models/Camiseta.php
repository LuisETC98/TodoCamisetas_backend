<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camiseta extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'precio_oferta',
        'cantidad',
        'detalles',
        'codigo_producto'
    ];

    // Relación Muchos a Muchos: Una camiseta tiene varias tallas
    public function tallas(): BelongsToMany
    {
        return $this->belongsToMany(Talla::class, 'camiseta_talla');
    }

    // Relación: Una camiseta puede estar en muchas ventas
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}
