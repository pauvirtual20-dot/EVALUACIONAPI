<?php

namespace App\Services;

use App\Interfaces\ClienteInterface;

class ClienteService
{
    protected ClienteInterface $clienteRepository;

    public function __construct(ClienteInterface $clienteRepository)
    {
        $this->clienteRepository = $clienteRepository;
    }

    public function getAll()
    {
        return $this->clienteRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->clienteRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->clienteRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->clienteRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->clienteRepository->delete($id);
    }

    public function findByDocumento(string $numeroDocumento)
    {
        return $this->clienteRepository->findByDocumento($numeroDocumento);
    }

    public function findByEmail(string $correo)
    {
        return $this->clienteRepository->findByEmail($correo);
    }

    public function findByName(string $nombre)
    {
        return $this->clienteRepository->findByName($nombre);
    }
}