<?php

namespace App\Http\Controllers;

use App\Models\Talla;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class TallaController extends Controller
{
    #[OA\Get(
        path: "/tallas",
        operationId: "getTallas",
        summary: "Listar todas las tallas",
        tags: ["Tallas"]
    )]
    #[OA\Response(response: 200, description: "Listado exitoso", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Talla")))]
    public function index(): JsonResponse
    {
        try {
            return $this->successResponse(Talla::all());
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener las tallas.', 500);
        }
    }

    #[OA\Post(
        path: "/tallas",
        operationId: "createTalla",
        summary: "Crear una nueva talla",
        tags: ["Tallas"]
    )]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/TallaInput"))]
    #[OA\Response(response: 201, description: "Talla creada", content: new OA\JsonContent(ref: "#/components/schemas/Talla"))]
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:10|unique:tallas,nombre'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $talla = Talla::create($validator->validated());
            return $this->successResponse($talla, 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear la talla.', 500);
        }
    }

    #[OA\Get(
        path: "/tallas/{id}",
        operationId: "getTalla",
        summary: "Obtener una talla por ID",
        tags: ["Tallas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Talla encontrada", content: new OA\JsonContent(ref: "#/components/schemas/Talla"))]
    public function show($id): JsonResponse
    {
        try {
            $talla = Talla::find($id);
            if (!$talla) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }
            return $this->successResponse($talla);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al buscar.', 500);
        }
    }

    #[OA\Put(
        path: "/tallas/{id}",
        operationId: "updateTalla",
        summary: "Actualizar una talla",
        tags: ["Tallas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/TallaInput"))]
    #[OA\Response(response: 200, description: "Talla actualizada")]
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $talla = Talla::find($id);
            if (!$talla) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:10|unique:tallas,nombre,' . $talla->id
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $talla->update($validator->validated());
            return $this->successResponse($talla->fresh());
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar.', 500);
        }
    }

    #[OA\Delete(
        path: "/tallas/{id}",
        operationId: "deleteTalla",
        summary: "Eliminar una talla",
        tags: ["Tallas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Talla eliminada")]
    public function destroy($id): JsonResponse
    {
        try {
            $talla = Talla::find($id);
            if (!$talla) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }

            $talla->delete();
            return $this->successResponse(['message' => 'Talla eliminada correctamente.']);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar.', 500);
        }
    }
}
