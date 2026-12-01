<?php

namespace App\Http\Controllers;

use App\Models\Rol;

use App\Http\Requests\RolRequest;

class RolController extends Controller
{
    // Listar todos los roles
    public function index()
    {
        $roles = Rol::all();

        return response()->json([
            'status' => true,
            'message' => 'Lista de roles obtenida correctamente.',
            'data' => $roles
        ], 200);
    }

    // Registrar un nuevo rol
    public function store(RolRequest $request)
    {
        $rol = Rol::create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Rol registrado correctamente.',
            'data' => $rol
        ], 201);
    }

    // Mostrar un rol específico
    public function show($id)
    {
        $rol = Rol::find($id);

        if (!$rol) {
            return response()->json([
                'status' => false,
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Rol encontrado correctamente.',
            'data' => $rol
        ], 200);
    }

    // Actualizar un rol
    public function update(RolRequest $request, $id)
    {
        $rol = Rol::find($id);

        if (!$rol) {
            return response()->json([
                'status' => false,
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        $rol->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Rol actualizado correctamente.',
            'data' => $rol
        ], 200);
    }

    // Eliminar un rol
    public function destroy($id)
    {
        $rol = Rol::find($id);

        if (!$rol) {
            return response()->json([
                'status' => false,
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        $rol->delete();

        return response()->json([
            'status' => true,
            'message' => 'Rol eliminado correctamente.'
        ], 200);
    }
     // Buscar rol por ID
    public function findById(int $id_rol)
    {
        $rol = Rol::find($id_rol);

        if (!$rol) {
            return response()->json([
                'status' => false,
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Rol encontrado correctamente.',
            'data' => $rol
        ], 200);
    }

    // Buscar rol por nombre
    public function findByName(string $name)
    {
        $rol = Rol::where('name', 'LIKE', '%' . $name . '%')->get();

        if ($rol->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No se encontraron roles con ese nombre.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Roles encontrados correctamente.',
            'data' => $rol
        ], 200);
    }

    // Buscar rol por descripción
    public function findByDescription(string $description)
    {
        $rol = Rol::where('description', 'LIKE', '%' . $description . '%')->get();

        if ($rol->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No se encontraron roles con esa descripción.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Roles encontrados correctamente.',
            'data' => $rol
        ], 200);
    }
}
