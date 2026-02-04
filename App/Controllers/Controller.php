<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use JetBrains\PhpStorm\NoReturn;

class Controller
{
    #[NoReturn]
    public function handleJsonRequest(callable $callback): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $headers = getallheaders();
        $token = $headers['X-CSRF-TOKEN'] ?? '';

        if (!Csrf::verify($token)) {
            Response::error('Invalid CSRF Token', 403);
        }

        Response::json($callback($input));
    }
}