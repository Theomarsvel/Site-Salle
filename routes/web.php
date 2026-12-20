<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Core\Router;

$router = new Router();
$homeController = new HomeController();

$router->get('/', [$homeController, 'index']);

return $router;
