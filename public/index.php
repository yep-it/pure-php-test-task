<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Container;
use App\Core\ExceptionHandler;
use App\Core\Router;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

ExceptionHandler::register();

$container = new Container();

$providers = require __DIR__ . '/../config/providers.php';

foreach ($providers as $providerClass) {
    (new $providerClass($container))->register();
}

$router = new Router();
require_once __DIR__ . '/../config/routes.php';

$router->resolve($container);
