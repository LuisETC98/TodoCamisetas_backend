<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'camiseta_id',
        'cantidad_comprada',
        'total'
    ];

    // Relación: Una venta pertenece a un cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación: Una venta pertenece a una camiseta
    public function camiseta(): BelongsTo
    {
        return $this->belongsTo(Camiseta::class);
    }
}
