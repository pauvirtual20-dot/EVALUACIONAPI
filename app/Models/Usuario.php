<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'usuarios';

    protected $fillable = [
        'id_rol',
        'rol_id',
        'nombre',
        'correo',
        'password',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getAuthIdentifierName()
    {
        return $this->getKeyName();
    }

    public function role(): BelongsTo
    {
        $foreignKey = array_key_exists('id_rol', $this->attributes) ? 'id_rol' : 'rol_id';

        return $this->belongsTo(Rol::class, $foreignKey, 'id_rol');
    }

    public function getRoleName(): ?string
    {
        return $this->role?->name ?? $this->role?->nombre_rol;
    }

    public function getPermissions(): array
    {
        return $this->role?->permissions() ?? [];
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->getPermissions(), true);
    }

    public function hasRole(string $role): bool
    {
        return $this->getRoleName() === $role;
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->getRoleName(),
        ];
    }
}