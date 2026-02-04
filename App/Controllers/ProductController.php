<?php
namespace App\Controllers;

use App\Repositories\ProductRepository;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepository $productRepository
    ) {
    }

    public function fetchTable(): void
    {
        $products = $this->productRepository->getData();
        require __DIR__ . '/../Views/partials/products/products-table.php';
    }
}
