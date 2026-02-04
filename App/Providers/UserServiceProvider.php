<?php

namespace App\Providers;

use App\Core\ServiceProvider;
use App\Core\Database;
use App\Repositories\UserRepository;
use App\Services\UserValidationService;
use App\Controllers\UserController;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container->set(UserRepository::class, function ($c) {
            return new UserRepository($c->get(Database::class));
        });

        $this->container->set(UserValidationService::class, function () {
            return new UserValidationService();
        });

        $this->container->set(UserController::class, function ($c) {
            return new UserController(
                $c->get(UserRepository::class),
                $c->get(UserValidationService::class)
            );
        });
    }
}
