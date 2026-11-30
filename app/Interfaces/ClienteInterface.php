<?php

namespace App\Interfaces;

interface ClienteInterface extends BaseInterface
{
    public function findByDocumento(string $numeroDocumento);
    public function findByEmail(string $correo);
    public function findByName(string $nombre);
}
