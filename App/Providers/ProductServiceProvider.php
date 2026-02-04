<?php
namespace App\Providers;

use App\Controllers\ProductController;
use App\Core\Database;
use App\Core\ServiceProvider;
use App\Repositories\ProductRepository;

class ProductServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container->set(ProductRepository::class, function ($container) {
            return new ProductRepository($container->get(Database::class));
        });

        $this->container->set(ProductController::class, function ($container) {
            return new ProductController($container->get(ProductRepository::class));
        });
    }
}
