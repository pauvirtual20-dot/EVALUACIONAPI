<?php

namespace App\Http\Controllers;

use App\Services\UsuariosService;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function __construct(private UsuarioService $usuarioService)
    {
    }

    public function index()
    {
        return response()->json($this->usuarioService->getAll(), 200);
    }

    public function store(Request $request)
    {
        $usuario = $this->usuarioService->create($request->all());

        return response()->json($usuario, 201);
    }

    public function show(string $id)
    {
        return response()->json($this->usuarioService->getById((int) $id), 200);
    }

    public function update(Request $request, string $id)
    {
        $usuario = $this->usuarioService->update((int) $id, $request->all());

        return response()->json($usuario, 200);
    }

    public function destroy(string $id)
    {
        $this->usuarioService->delete((int) $id);

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}