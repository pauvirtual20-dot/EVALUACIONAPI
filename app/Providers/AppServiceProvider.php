<?php

namespace App\Providers;

use App\Interfaces\ClienteInterface;
use App\Interfaces\UsuarioInterface;
use App\Repositories\ClienteRepository;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\RolInterface;
use App\Repositories\RolRepository;

class AppServiceProvider extends ServiceProvider


{
    public function register(): void
    {
        $this->app->bind(UsuarioInterface::class, UsuarioRepository::class);
        $this->app->bind(ClienteInterface::class, ClienteRepository::class);
        $this->app->bind(RolInterface::class,RolRepository::class);
    }

    public function boot(): void
    {
        //
    }
}