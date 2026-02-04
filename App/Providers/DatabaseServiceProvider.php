<?php

namespace App\Providers;

use App\Core\ServiceProvider;
use App\Core\Database;

class DatabaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $database = new Database();
        $this->container->set(Database::class, fn() => $database);
    }
}
