<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

//Interfaces
use App\Interfaces\ClienteInterface;

//Repositories
use App\Repositories\ClienteRepository;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClienteInterface::class, ClienteRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
