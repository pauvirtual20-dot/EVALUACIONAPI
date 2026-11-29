<?php

namespace App\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;

class UsuarioRepository extends BaseRepository implements UsuarioInterface
{
    public function __construct(Usuario $usuario)
    {
        parent::__construct($usuario);
    }

    public function findByCorreo(string $correo)
    {
        $registro = $this->model->where('correo', 'LIKE', "%{$correo}%")->get();

        if ($registro->isEmpty()) {
            return null;
        }

        return $registro;
    }

    public function findByNombre(string $nombre)
    {
        $registro = $this->model->where('nombre', 'LIKE', "%{$nombre}%")->get();

        if ($registro->isEmpty()) {
            return null;
        }

        return $registro;
    }

    public function findByActivo(bool $activo)
    {
        $registro = $this->model->where('activo', $activo)->get();

        if ($registro->isEmpty()) {
            return null;
        }

        return $registro;
    }
}