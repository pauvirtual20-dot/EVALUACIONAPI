<?php

namespace App\Repositories;

use App\Models\Cliente;
use App\Interfaces\ClienteInterface;

class ClienteRepository extends BaseRepository implements ClienteInterface
{
    public function __construct(Cliente $cliente)
    {
        parent::__construct($cliente);
    }

    public function findByDocumento(string $numeroDocumento)
    {
        return $this->model->where("numero_documento", $numeroDocumento)->first();
    }

    public function findByEmail(string $correo)
    {
        return $this->model->where("correo", $correo)->first();
    }

    public function findByName(string $nombre)
    {
        return $this->model
            ->where("nombres", "like", "%" . $nombre . "%")
            ->orWhere("apellidos", "like", "%" . $nombre . "%")
            ->get();
    }
}