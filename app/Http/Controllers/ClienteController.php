<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Rules\RutChileno;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: "/clientes",
        operationId: "getClientes",
        summary: "Listar todos los clientes B2B",
        tags: ["Clientes"]
    )]
    #[OA\Response(response: 200, description: "Listado exitoso", content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Cliente")))]
    public function index(): JsonResponse
    {
        try {
            $clientes = Cliente::all();
            return $this->successResponse($clientes);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los clientes: ' . $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/clientes",
        operationId: "createCliente",
        summary: "Registrar un nuevo cliente B2B",
        tags: ["Clientes"]
    )]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/ClienteInput"))]
    #[OA\Response(response: 201, description: "Cliente creado exitosamente", content: new OA\JsonContent(ref: "#/components/schemas/Cliente"))]
    #[OA\Response(response: 422, description: "Errores de validación")]
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre_comercial'  => 'required|string|max:150',
                'rut_comercial'     => ['required', 'string', 'max:20', 'unique:clientes,rut_comercial', new RutChileno],
                'direccion'         => 'required|string|max:255',
                'categoria'         => 'required|in:Regular,Preferencial',
                'contacto_nombre'   => 'required|string|max:150',
                'contacto_correo'   => 'required|email|max:150',
                'porcentaje_oferta' => 'numeric|min:0|max:100'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $cliente = Cliente::create($validator->validated());
            return $this->successResponse($cliente, 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error interno al crear el cliente.', 500);
        }
    }

    #[OA\Get(
        path: "/clientes/{id}",
        operationId: "getCliente",
        summary: "Obtener un cliente por ID",
        tags: ["Clientes"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Cliente encontrado", content: new OA\JsonContent(ref: "#/components/schemas/Cliente"))]
    #[OA\Response(response: 404, description: "No encontrado")]
    public function show($id): JsonResponse
    {
        try {
            $cliente = Cliente::find($id);
            if (!$cliente) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }
            return $this->successResponse($cliente);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al buscar el cliente.', 500);
        }
    }

    #[OA\Put(
        path: "/clientes/{id}",
        operationId: "updateCliente",
        summary: "Actualizar información de un cliente",
        tags: ["Clientes"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: "#/components/schemas/ClienteInput"))]
    #[OA\Response(response: 200, description: "Cliente actualizado exitosamente")]
    #[OA\Response(response: 404, description: "No encontrado")]
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $cliente = Cliente::find($id);
            if (!$cliente) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            $validator = Validator::make($request->all(), [
                'nombre_comercial'  => 'sometimes|string|max:150',
                'rut_comercial'     => ['sometimes', 'string', 'max:20', 'unique:clientes,rut_comercial,' . $cliente->id, new RutChileno],
                'direccion'         => 'sometimes|string|max:255',
                'categoria'         => 'sometimes|in:Regular,Preferencial',
                'contacto_nombre'   => 'sometimes|string|max:150',
                'contacto_correo'   => 'sometimes|email|max:150',
                'porcentaje_oferta' => 'sometimes|numeric|min:0|max:100'
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Errores de validación', 422, $validator->errors()->toArray());
            }

            $cliente->update($validator->validated());
            return $this->successResponse($cliente->fresh());
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar.', 500);
        }
    }

    #[OA\Delete(
        path: "/clientes/{id}",
        operationId: "deleteCliente",
        summary: "Eliminar un cliente",
        tags: ["Clientes"]
    )]
    #[OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))]
    #[OA\Response(response: 200, description: "Cliente eliminado correctamente")]
    #[OA\Response(response: 409, description: "Conflicto de integridad referencial")]
    public function destroy($id): JsonResponse
    {
        try {
            $cliente = Cliente::find($id);
            if (!$cliente) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            $cliente->delete();
            return $this->successResponse(['message' => 'Cliente eliminado correctamente.']);
        } catch (QueryException $e) {
            if ($e->getCode() == "23000") {
                return $this->errorResponse('Operación denegada: No se puede eliminar este cliente porque tiene ventas.', 409);
            }
            return $this->errorResponse('Error de base de datos.', 500);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar.', 500);
        }
    }
}
