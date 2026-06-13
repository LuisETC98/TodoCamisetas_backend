<?php
namespace App\Http\Controllers\Schemas;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "AsignarTallasInput", title: "Asignar Tallas Input", required: ["tallas"])]
class AsignarTallasInputSchema {
    #[OA\Property(property: "tallas", type: "array", items: new OA\Items(type: "integer"), example: [1, 2, 3])]
    public array $tallas;
}
