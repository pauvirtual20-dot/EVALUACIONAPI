<?php

namespace App\Interfaces;

interface RolInterface extends BaseInterface
{
    public function findById( int $id_rol);
    public function findByName(string $name);
    public function findByDescription(string $description);
}
