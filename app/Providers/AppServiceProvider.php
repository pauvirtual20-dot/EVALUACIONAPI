<?php

namespace App\Providers;

use App\Interfaces\UsuarioInterface;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\ServiceProvider;

//Interfaces
use App\Interfaces\ClienteInterface;

//Repositories
use App\Repositories\ClienteRepository;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UsuarioInterface::class, UsuarioRepository::class);
    }

    public function boot(): void
    {
        //
    }
}