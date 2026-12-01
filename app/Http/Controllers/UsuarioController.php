<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function __construct(private UsuarioService $usuarioService)
    {
    }

    public function index()
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'message' => 'Se listaron los usuarios correctamente',
            'data' => $registros
        ], 200);
    }

    public function store(Request $request)
    {
        $usuario = $this->usuarioService->create($request->all());

        return response()->json([
            'message' => 'El usuario se creó correctamente',
            'data' => $usuario
        ], 201);
    }

    public function show(int $id)
    {
        $usuario = $this->usuarioService->getById($id);

        if (!$usuario) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el registro correctamente',
            'data' => $usuario
        ], 200);
    }

    public function update(Request $request, int $id)
    {
        $usuario = $this->usuarioService->update($id, $request->all());

        if (!$usuario) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'Se actualizó el registro correctamente',
            'data' => $usuario
        ], 200);
    }

    public function destroy(int $id)
    {
        $eliminado = $this->usuarioService->delete($id);

        if (!$eliminado) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'El usuario se eliminó correctamente'
        ], 200);
    }

    public function findByEmail(string $correo)
    {
        $usuario = $this->usuarioService->getByEmail($correo);

        if (!$usuario) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese correo'
            ], 404);
        }

        return response()->json([
            'message' => 'Se consultó el usuario correctamente',
            'data' => $usuario
        ], 200);
    }

    public function findByName(string $nombre)
    {
        $usuarios = $this->usuarioService->getByName($nombre);

        return response()->json([
            'message' => 'Se consultaron los usuarios correctamente',
            'data' => $usuarios
        ], 200);
    }

    public function findByRol(int $rol_id)
    {
        $usuarios = $this->usuarioService->getByRolId($rol_id);

        return response()->json([
            'message' => 'Se consultaron los usuarios por rol correctamente',
            'data' => $usuarios
        ], 200);
    }
}