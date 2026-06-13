<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "TodoCamisetas API B2B",
    description: "API RESTful para la gestión de inventario mayorista y relación con clientes minoristas de TodoCamisetas."
)]
#[OA\Server(
    url: "http://localhost:8080/api",
    description: "Servidor local Docker"
)]
#[OA\Tag(name: "Clientes", description: "Gestión de clientes minoristas B2B")]
#[OA\Tag(name: "Camisetas", description: "Catálogo de camisetas y cálculo dinámico de precios")]
#[OA\Tag(name: "Tallas", description: "Gestión de dimensiones de las prendas")]
abstract class Controller
{
    use ApiResponse;
}
