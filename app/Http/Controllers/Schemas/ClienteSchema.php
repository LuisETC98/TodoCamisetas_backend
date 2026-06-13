<?php
namespace App\Http\Controllers\Schemas;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "Cliente", title: "Cliente", required: ["nombre_comercial", "rut_comercial", "direccion", "categoria", "contacto_nombre", "contacto_correo"])]
class ClienteSchema {
    #[OA\Property(property: "id", type: "integer", example: 1)]
    public int $id;
    #[OA\Property(property: "nombre_comercial", type: "string", example: "Tienda 90minutos")]
    public string $nombre_comercial;
    #[OA\Property(property: "rut_comercial", type: "string", example: "76.432.123-5")]
    public string $rut_comercial;
    #[OA\Property(property: "direccion", type: "string", example: "Providencia, Santiago")]
    public string $direccion;
    #[OA\Property(property: "categoria", type: "string", enum: ["Regular", "Preferencial"], example: "Preferencial")]
    public string $categoria;
    #[OA\Property(property: "contacto_nombre", type: "string", example: "Matías López")]
    public string $contacto_nombre;
    #[OA\Property(property: "contacto_correo", type: "string", format: "email", example: "compras@90minutos.cl")]
    public string $contacto_correo;
    #[OA\Property(property: "porcentaje_oferta", type: "number", format: "float", example: 15.00)]
    public float $porcentaje_oferta;
    #[OA\Property(property: "created_at", type: "string", format: "date-time")]
    public string $created_at;
    #[OA\Property(property: "updated_at", type: "string", format: "date-time")]
    public string $updated_at;
}
