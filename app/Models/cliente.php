<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = "clientes";

    protected $fillable = [
        "tipo_de_documento",
        "numero_de_documento",
        "nombres",
        "apellidos",
        "correo",
        "telefono",
        "direccion"
    ];
}