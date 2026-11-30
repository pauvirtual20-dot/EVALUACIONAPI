<?php

namespace App\Providers;

use App\Interfaces\ClienteInterface;
use App\Interfaces\UsuarioInterface;
use App\Repositories\ClienteRepository;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UsuarioInterface::class, UsuarioRepository::class);
        $this->app->bind(ClienteInterface::class, ClienteRepository::class);
    }

    public function boot(): void
    {
        //
    }
}