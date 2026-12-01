<?php

namespace App\Services;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;

class UsuarioService
{
    protected UsuarioInterface $usuarioRepository;

    public function __construct(UsuarioInterface $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }

    public function getAll()
    {
        return $this->usuarioRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->usuarioRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->usuarioRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->usuarioRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->usuarioRepository->delete($id);
    }

    public function findByCorreo(string $correo)
    {
        return $this->usuarioRepository->findByCorreo($correo);
    }

    public function getByEmail(string $correo)
    {
        return Usuario::where('correo', $correo)->first();
    }

    public function getByName(string $nombre)
    {
        return Usuario::where('nombre', 'like', "%{$nombre}%")->get();
    }

    public function getByRolId(int $rol_id)
    {
        return Usuario::where('rol_id', $rol_id)->get();
    }

    public function findByNombre(string $nombre)
    {
        return $this->usuarioRepository->findByNombre($nombre);
    }

    public function findByActivo(bool $activo)
    {
        return $this->usuarioRepository->findByActivo($activo);
    }
}