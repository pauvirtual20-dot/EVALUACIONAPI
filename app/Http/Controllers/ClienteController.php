<?php

namespace App\Http\Controllers;

use App\Services\ClienteService;
use App\Http\Requests\ClienteRequest;

class ClienteController extends Controller
{
    public function __construct(private ClienteService $clienteService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->clienteService->getAll();

        return response()->json([
            'message' => 'Se listaron los clientes correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(ClienteRequest $request)
    {
        $registroCliente = $this->clienteService->create($request->validated());

        return response()->json([
            'message' => 'El cliente se creó correctamente',
            'datosRegistrados' => $registroCliente
        ], 201);
    }

    // Traer un registro por id
    public function show(int $id)
    {
        $registro = $this->clienteService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró el cliente con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el registro correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(ClienteRequest $request, int $id)
    {
        $registroActualizado = $this->clienteService->update($id, $request->validated());

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el cliente con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'Se actualizó el registro correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(int $id)
    {
        $validar = $this->clienteService->delete($id);

        if (!$validar) {
            return response()->json([
                'message' => 'No se encontró el cliente con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'El cliente se eliminó correctamente',
        ], 200);
    }

    // Buscar por número de documento
    public function findByDocumento(string $numeroDocumento)
    {
        $registro = $this->clienteService->findByDocumento($numeroDocumento);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró un cliente con ese número de documento'
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó correctamente por número de documento',
            'data' => $registro
        ], 200);
    }

    // Buscar por correo
    public function findByEmail(string $correo)
    {
        $registro = $this->clienteService->findByEmail($correo);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró un cliente con ese correo'
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó correctamente por correo',
            'data' => $registro
        ], 200);
    }

    // Buscar por nombre o apellido
    public function findByName(string $nombre)
    {
        $registros = $this->clienteService->findByName($nombre);

        return response()->json([
            'message' => 'Se listó correctamente por nombre',
            'data' => $registros
        ], 200);
    }
}