<?php
namespace App\Http\Controllers\Schemas;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "Talla", title: "Talla", required: ["nombre"])]
class TallaSchema {
    #[OA\Property(property: "id", type: "integer", example: 1)]
    public int $id;
    #[OA\Property(property: "nombre", type: "string", example: "XL")]
    public string $nombre;
}
