<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\UserService;
use App\Services\Contracts\UserServiceInterface;

class UserServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind interface to implementation
        // $this->app->bind(UserServiceInterface::class, UserService::class);

        // Or use singleton if you want a shared instance
        $this->app->singleton(UserServiceInterface::class, UserService::class);
    }

    public function boot()
    {
        //
    }
}
