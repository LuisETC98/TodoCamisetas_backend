<?php
namespace App\Http\Controllers\Schemas;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "TallaInput", title: "Talla Input", required: ["nombre"])]
class TallaInputSchema {
    #[OA\Property(property: "nombre", type: "string", example: "XL")]
    public string $nombre;
}
