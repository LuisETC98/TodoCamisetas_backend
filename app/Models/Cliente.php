<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_comercial',
        'rut_comercial',
        'direccion',
        'categoria',
        'contacto_nombre',
        'contacto_correo',
        'porcentaje_oferta'
    ];

    // Relación: Un cliente tiene muchas ventas
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}
