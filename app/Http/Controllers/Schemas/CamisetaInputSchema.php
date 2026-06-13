<?php
namespace App\Http\Controllers\Schemas;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "CamisetaInput", title: "Camiseta Input", required: ["titulo", "club", "pais", "tipo", "color", "precio", "cantidad", "codigo_producto"])]
class CamisetaInputSchema {
    #[OA\Property(property: "titulo", type: "string", example: "Camiseta Local 2025 Chilena")]
    public string $titulo;
    #[OA\Property(property: "club", type: "string", example: "Selección Chilena")]
    public string $club;
    #[OA\Property(property: "pais", type: "string", example: "Chile")]
    public string $pais;
    #[OA\Property(property: "tipo", type: "string", example: "Local")]
    public string $tipo;
    #[OA\Property(property: "color", type: "string", example: "Rojo")]
    public string $color;
    #[OA\Property(property: "precio", type: "number", format: "float", example: 45000)]
    public float $precio;
    #[OA\Property(property: "precio_oferta", type: "number", format: "float", nullable: true, example: 35000)]
    public ?float $precio_oferta;
    #[OA\Property(property: "cantidad", type: "integer", example: 100)]
    public int $cantidad;
    #[OA\Property(property: "detalles", type: "string", nullable: true, example: "Edición aniversario 2025")]
    public ?string $detalles;
    #[OA\Property(property: "codigo_producto", type: "string", example: "SCL2025L")]
    public string $codigo_producto;
}
