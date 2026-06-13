<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use OpenApi\Attributes as OA;

class CamisetaController extends Controller
{
    #[OA\Get(
        path: "/camisetas",
        operationId: "getCamisetas",
        summary: "Listar el catálogo de camisetas",
        tags: ["Camisetas"]
    )]
    #[OA\Response(response: 200, description: "Listado exitoso", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Camiseta")))]
    public function index(): JsonResponse
    {
        try {
            $camisetas = Camiseta::with('tallas')->get();
            return $this->successResponse($camisetas);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener las camisetas.', 500);
        }
    }

    #[OA\Post(
        path: "/camisetas",
        operationId: "createCamiseta",
        summary: "Registrar una nueva camiseta",
        tags: ["Camisetas"]
    )]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/CamisetaInput"))]
    #[OA\Response(response: 201, description: "Camiseta creada", content: new OA\JsonContent(ref: "#/components/schemas/Camiseta"))]
    #[OA\Response(response: 422, description: "Errores de validación")]
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'titulo'          => 'required|string|max:150',
                'club'            => 'required|string|max:100',
                'pais'            => 'required|string|max:100',
                'tipo'            => 'required|string|max:50',
                'color'           => 'required|string|max:50',
                'precio'          => 'required|numeric|min:0',
                'precio_oferta'   => 'nullable|numeric|min:0',
                'cantidad'        => 'required|integer|min:0',
                'detalles'        => 'nullable|string',
                'codigo_producto' => 'required|string|max:50|unique:camisetas,codigo_producto',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $camiseta = Camiseta::create($validator->validated());
            return $this->successResponse($camiseta, 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear la camiseta.', 500);
        }
    }

    #[OA\Get(
        path: "/camisetas/{id}",
        operationId: "getCamiseta",
        summary: "Obtener camiseta y calcular precio dinámico",
        tags: ["Camisetas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Parameter(name: "cliente_id", in: "query", required: false, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Camiseta obtenida", content: new OA\JsonContent(ref: "#/components/schemas/Camiseta"))]
    #[OA\Response(response: 404, description: "No encontrada")]
    public function show(Request $request, $id): JsonResponse
    {
        try {
            $camiseta = Camiseta::with('tallas')->find($id);

            if (!$camiseta) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $precioFinal = $camiseta->precio;

            if ($request->has('cliente_id')) {
                $cliente = Cliente::find($request->input('cliente_id'));
                if ($cliente && $cliente->categoria === 'Preferencial' && !is_null($camiseta->precio_oferta)) {
                    $precioFinal = $camiseta->precio_oferta;
                }
            }

            $respuesta = $camiseta->toArray();
            $respuesta['precio_final'] = $precioFinal;

            return $this->successResponse($respuesta);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al buscar la camiseta.', 500);
        }
    }

    #[OA\Put(
        path: "/camisetas/{id}",
        operationId: "updateCamiseta",
        summary: "Actualizar información de la camiseta",
        tags: ["Camisetas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/CamisetaInput"))]
    #[OA\Response(response: 200, description: "Camiseta actualizada")]
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), [
                'titulo'          => 'sometimes|string|max:150',
                'club'            => 'sometimes|string|max:100',
                'pais'            => 'sometimes|string|max:100',
                'tipo'            => 'sometimes|string|max:50',
                'color'           => 'sometimes|string|max:50',
                'precio'          => 'sometimes|numeric|min:0',
                'precio_oferta'   => 'nullable|numeric|min:0',
                'cantidad'        => 'sometimes|integer|min:0',
                'detalles'        => 'nullable|string',
                'codigo_producto' => 'sometimes|string|max:50|unique:camisetas,codigo_producto,' . $camiseta->id,
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $camiseta->update($validator->validated());
            return $this->successResponse($camiseta->fresh('tallas'));
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar.', 500);
        }
    }

    #[OA\Delete(
        path: "/camisetas/{id}",
        operationId: "deleteCamiseta",
        summary: "Eliminar una camiseta",
        tags: ["Camisetas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Eliminación exitosa")]
    #[OA\Response(response: 409, description: "Conflicto: Registra ventas")]
    public function destroy($id): JsonResponse
    {
        try {
            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $camiseta->delete();
            return $this->successResponse(['message' => 'Camiseta eliminada correctamente.']);
        } catch (QueryException $e) {
            if ($e->getCode() == "23000") {
                return $this->errorResponse('Operación denegada: No se puede eliminar esta camiseta porque registra ventas.', 409);
            }
            return $this->errorResponse('Error de base de datos.', 500);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar.', 500);
        }
    }

    #[OA\Post(
        path: "/camisetas/{id}/tallas",
        operationId: "asignarTallas",
        summary: "Asignar tallas a una camiseta",
        tags: ["Camisetas"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/AsignarTallasInput"))]
    #[OA\Response(response: 200, description: "Tallas asignadas correctamente")]
    public function asignarTallas(Request $request, $id): JsonResponse
    {
        try {
            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), [
                'tallas'   => 'required|array',
                'tallas.*' => 'exists:tallas,id'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $camiseta->tallas()->sync($request->input('tallas'));
            return $this->successResponse($camiseta->load('tallas'));
        } catch (\Exception $e) {
            return $this->errorResponse('Error al asignar las tallas.', 500);
        }
    }
}
